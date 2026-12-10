<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\StoreApplicantDocumentsRequest;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantDocumentController extends Controller
{
    /**
     * Menampilkan halaman unggah kelengkapan berkas calon karyawan.
     */
    public function index(): View|RedirectResponse
    {
        $applicant = auth()->user()->applicant;

        if (! $applicant) {
            return redirect()->route('biodata.create')
                ->with('warning', 'Silakan lengkapi biodata Anda terlebih dahulu.');
        }

        $applicant->load(['documents', 'applications.job.office', 'applications.stage']);

        $activeApplication = $applicant->documentCollectionApplication();
        $canUpload = $applicant->canAccessDocumentUpload();
        $canModify = $applicant->canModifyDocuments();
        $definitions = ApplicantDocument::definitions();
        $uploadedDocuments = $applicant->documents->keyBy('document_type');

        $requiredTypes = ApplicantDocument::requiredTypes();
        $uploadedRequiredCount = collect($requiredTypes)
            ->filter(fn (string $type): bool => $uploadedDocuments->has($type))
            ->count();

        return view('auth.applicant.documents.index', [
            'applicant' => $applicant,
            'activeApplication' => $activeApplication,
            'canUpload' => $canUpload,
            'canModify' => $canModify,
            'definitions' => $definitions,
            'uploadedDocuments' => $uploadedDocuments,
            'requiredCount' => count($requiredTypes),
            'uploadedRequiredCount' => $uploadedRequiredCount,
        ]);
    }

    /**
     * Menyimpan atau memperbarui dokumen kelengkapan dan data rekening BCA pelamar.
     */
    public function store(StoreApplicantDocumentsRequest $request): RedirectResponse
    {
        /** @var Applicant $applicant */
        $applicant = $request->user()->applicant;

        $validated = $request->validated();
        /** @var array<string, UploadedFile> $files */
        $files = $request->file('documents', []);

        $hasBankUpdate = $request->has('bank_account') || $request->has('account_name');

        if (empty($files) && ! $hasBankUpdate) {
            return redirect()->route('documents.index')
                ->with('warning', 'Pilih minimal satu berkas atau perbarui informasi rekening BCA sebelum menyimpan.');
        }

        $uploadedCount = 0;

        DB::transaction(function () use ($applicant, $validated, $files, $hasBankUpdate, $request, &$uploadedCount): void {
            if ($hasBankUpdate) {
                $bankAccount = $request->has('bank_account')
                    ? ($validated['bank_account'] ?? null)
                    : $applicant->bank_account;

                $bankUpdates = [
                    'bank_code' => filled($bankAccount) ? Applicant::BANK_CODE : null,
                ];

                if ($request->has('bank_account')) {
                    $bankUpdates['bank_account'] = $bankAccount;
                }

                if ($request->has('account_name')) {
                    $bankUpdates['account_name'] = filled($validated['account_name'] ?? null)
                        ? trim((string) $validated['account_name'])
                        : $applicant->name;
                }

                $applicant->update($bankUpdates);
            }

            foreach ($files as $type => $uploadedFile) {
                if (! $uploadedFile instanceof UploadedFile || ! array_key_exists($type, ApplicantDocument::DEFINITIONS)) {
                    continue;
                }

                $existing = $applicant->documents()->where('document_type', $type)->first();
                if ($existing && Storage::disk('local')->exists($existing->file_path)) {
                    Storage::disk('local')->delete($existing->file_path);
                }

                $detectedMimeType = $uploadedFile->getMimeType() ?: 'application/octet-stream';
                $extension = strtolower($uploadedFile->extension() ?: $uploadedFile->getClientOriginalExtension() ?: 'bin');
                $filename = $type.'_'.Str::uuid().'.'.$extension;
                $path = $uploadedFile->storeAs("applicant-documents/{$applicant->id}", $filename, 'local');

                ApplicantDocument::updateOrCreate(
                    [
                        'applicant_id' => $applicant->id,
                        'document_type' => $type,
                    ],
                    [
                        'file_path' => $path,
                        'original_name' => $uploadedFile->getClientOriginalName(),
                        'mime_type' => $detectedMimeType,
                        'file_size' => (int) $uploadedFile->getSize(),
                    ]
                );

                $uploadedCount++;
            }
        });

        $message = $uploadedCount > 0
            ? "Berhasil menyimpan {$uploadedCount} berkas dokumen dan data rekening BCA."
            : 'Informasi rekening BCA berhasil diperbarui.';

        return redirect()->route('documents.index')->with('success', $message);
    }

    /**
     * Menampilkan atau mengunduh berkas milik pelamar yang sedang login.
     */
    public function show(ApplicantDocument $document): StreamedResponse
    {
        $applicant = auth()->user()->applicant;

        abort_unless($applicant && $document->applicant_id === $applicant->id, 403);
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        $mimeType = Storage::disk('local')->mimeType($document->file_path) ?: 'application/octet-stream';
        $headers = [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (! ApplicantDocument::isInlinePreviewSafe($mimeType)) {
            return Storage::disk('local')->download($document->file_path, $document->original_name, $headers);
        }

        return Storage::disk('local')->response($document->file_path, $document->original_name, $headers);
    }

    /**
     * Menghapus dokumen yang telah diunggah oleh pelamar.
     */
    public function destroy(ApplicantDocument $document): RedirectResponse
    {
        $applicant = auth()->user()->applicant;

        abort_unless($applicant && $document->applicant_id === $applicant->id, 403);
        abort_unless($applicant->canModifyDocuments(), 403);

        $label = ApplicantDocument::definition($document->document_type)['label'] ?? $document->document_type;

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index')
            ->with('info', "Berkas {$label} berhasil dihapus.");
    }
}
