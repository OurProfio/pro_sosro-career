<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\Division;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = auth()->user()->admin;
        $isSuperAdmin = $admin?->role === 'superadmin';
        $officeId = $admin?->office_id;

        $applicants = Applicant::query()
            // Hanya pelamar yang biodatanya sudah lengkap terisi
            ->where(function ($query) {
                $query->where('is_completed', true)
                    ->orWhere(function ($subQuery) {
                        $subQuery->has('families')
                            ->has('educations')
                            ->has('workExperiences');
                    });
            })
            // Hanya pelamar yang sudah pernah melamar minimal 1 lowongan
            ->whereHas('applications', function ($appQuery) use ($isSuperAdmin, $officeId) {
                $appQuery->when(! $isSuperAdmin, function ($query) use ($officeId) {
                    if ($officeId) {
                        $query->whereHas('job', fn ($jobQuery) => $jobQuery->where('office_id', $officeId));
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                });
            })
            ->with([
                'educations',
                'workExperiences',
                'applications' => function ($appQuery) use ($isSuperAdmin, $officeId) {
                    $appQuery->when(! $isSuperAdmin, function ($query) use ($officeId) {
                        if ($officeId) {
                            $query->whereHas('job', fn ($jobQuery) => $jobQuery->where('office_id', $officeId));
                        } else {
                            $query->whereRaw('1 = 0');
                        }
                    })->with(['stage', 'job']);
                },
                'interest',
            ])
            ->latest()
            ->get();

        $divisions = Division::all();

        return view('auth.admin.applicant.index', compact('applicants', 'divisions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Applicant $applicant)
    {
        $admin = auth()->user()->admin;
        $isSuperAdmin = $admin?->role === 'superadmin';
        $officeId = $admin?->office_id;

        // Hanya pelamar yang sudah pernah melamar lowongan
        abort_if($applicant->applications()->doesntExist(), 404);

        if (! $isSuperAdmin) {
            abort_if(! $officeId, 403);

            $hasBranchApplication = $applicant->applications()
                ->whereHas('job', fn ($q) => $q->where('office_id', $officeId))
                ->exists();
            abort_unless($hasBranchApplication, 403);
        }

        $applicant = $applicant->load([
            'user',
            'workExperiences',
            'educations',
            'families',
            'trainings',
            'documents',
            'expectation',
            'interest',
            'applications' => function ($appQuery) use ($isSuperAdmin, $officeId) {
                $appQuery->when(! $isSuperAdmin && $officeId, function ($query) use ($officeId) {
                    $query->whereHas('job', fn ($jobQuery) => $jobQuery->where('office_id', $officeId));
                })->with(['job', 'stage']);
            },
        ]);

        $interestIds = collect($applicant->interest?->interests ?? [])
            ->filter(fn ($interest) => is_scalar($interest) && is_numeric($interest))
            ->map(fn ($interest) => (int) $interest)
            ->values();
        $interestNames = Division::query()
            ->whereIn('id', $interestIds)
            ->pluck('name', 'id');

        $latestApplication = $applicant->applications->sortByDesc('created_at')->first();
        $stages = $latestApplication?->job?->category
            ? Stage::where('type', $latestApplication->job->stageType())->orderBy('step')->get()
            : collect();

        return view('auth.admin.applicant.show', compact('applicant', 'interestNames', 'latestApplication', 'stages'));
    }

    /**
     * Tampilkan formulir biodata (HC-ODR.FRM.001.00) pelamar untuk dicetak.
     */
    public function print(Applicant $applicant)
    {
        $admin = auth()->user()->admin;
        $isSuperAdmin = $admin?->role === 'superadmin';
        $officeId = $admin?->office_id;

        abort_if($applicant->applications()->doesntExist(), 404);

        if (! $isSuperAdmin) {
            abort_if(! $officeId, 403);

            $hasBranchApplication = $applicant->applications()
                ->whereHas('job', fn ($q) => $q->where('office_id', $officeId))
                ->exists();
            abort_unless($hasBranchApplication, 403);
        }

        return view('auth.applicant.biodata.print', $applicant->biodataPrintData());
    }

    /**
     * Menampilkan atau mengunduh berkas kelengkapan kandidat oleh Admin / Super Admin.
     */
    public function downloadDocument(Request $request, Applicant $applicant, ApplicantDocument $document): StreamedResponse
    {
        $admin = auth()->user()->admin;
        $isSuperAdmin = $admin?->role === 'superadmin';
        $officeId = $admin?->office_id;

        abort_if($document->applicant_id !== $applicant->id, 404);
        abort_if($applicant->applications()->doesntExist(), 404);

        if (! $isSuperAdmin) {
            abort_if(! $officeId, 403);

            $hasBranchApplication = $applicant->applications()
                ->whereHas('job', fn ($q) => $q->where('office_id', $officeId))
                ->exists();
            abort_unless($hasBranchApplication, 403);
        }

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        $mimeType = Storage::disk('local')->mimeType($document->file_path) ?: 'application/octet-stream';
        $headers = [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($request->boolean('download') || ! ApplicantDocument::isInlinePreviewSafe($mimeType)) {
            return Storage::disk('local')->download($document->file_path, $document->original_name, $headers);
        }

        return Storage::disk('local')->response($document->file_path, $document->original_name, $headers);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Applicant $applicant)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Applicant $applicant)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Applicant $applicant)
    {
        //
    }
}
