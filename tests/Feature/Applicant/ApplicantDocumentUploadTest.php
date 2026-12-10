<?php

use App\Mail\DocumentCollectionMail;
use App\Models\Admin;
use App\Models\Applicant;
use App\Models\ApplicantDocument;
use App\Models\Application;
use App\Models\Job;
use App\Models\Office;
use App\Models\Stage;
use App\Models\User;
use Database\Seeders\StageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('locks document upload page and rejects upload when applicant has not reached lengkapi dokumen stage', function () {
    Storage::fake('local');
    $this->seed(StageSeeder::class);

    $applicant = Applicant::factory()->create();
    $office = Office::factory()->create();
    $admin = Admin::factory()->create(['office_id' => $office->id]);
    $job = Job::factory()->create(['office_id' => $office->id, 'admin_id' => $admin->id, 'category' => 'profesional']);
    $screeningStage = Stage::where('type', 'profesional')->where('step', 1)->firstOrFail();

    Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
        'stages_id' => $screeningStage->id,
        'status' => 'progress',
    ]);

    $this->actingAs($applicant->user)
        ->get(route('documents.index'))
        ->assertOk()
        ->assertSee('Tahap Pengumpulan Dokumen Belum Dibuka')
        ->assertDontSee('Simpan Dokumen & Rekening');

    $this->actingAs($applicant->user)
        ->post(route('documents.store'), [
            'bank_account' => '1234567890',
            'documents' => [
                'ktp' => UploadedFile::fake()->create('ktp.pdf', 200, 'application/pdf'),
            ],
        ])
        ->assertForbidden();
});

it('displays all 13 document slots with special notes and allows uploading, replacing, viewing, and deleting documents at lengkapi dokumen stage', function () {
    Storage::fake('local');
    $this->seed(StageSeeder::class);

    $applicant = Applicant::factory()->create(['name' => 'Budi Santoso']);
    $office = Office::factory()->create();
    $admin = Admin::factory()->create(['office_id' => $office->id]);
    $job = Job::factory()->create(['office_id' => $office->id, 'admin_id' => $admin->id, 'category' => 'profesional']);
    $docStage = Stage::where('type', 'profesional')->where('name', 'lengkapi dokumen')->firstOrFail();

    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
        'stages_id' => $docStage->id,
        'status' => 'progress',
    ]);

    $this->actingAs($applicant->user)
        ->get(route('documents.index'))
        ->assertOk()
        ->assertSee('KTP')
        ->assertSee('SIM')
        ->assertSee('NPWP')
        ->assertSee('BPJS Kesehatan')
        ->assertSee('BPJS Ketenagakerjaan (BPJS TK)')
        ->assertSee('Buku Nikah')
        ->assertSee('Buku Tabungan BCA')
        ->assertSee('screenshot aplikasi mobile banking BCA')
        ->assertSee('Ijazah')
        ->assertSee('Transkrip Nilai')
        ->assertSee('Paklaring (Surat Pengalaman Kerja)')
        ->assertSee('Kartu Keluarga (KK)')
        ->assertSee('Akta Kelahiran')
        ->assertSee('Pas Foto')
        ->assertSee('pakaian batik dengan latar belakang polos');

    $mail = new DocumentCollectionMail($application, now()->addDays(2)->toDateTimeString());
    expect($mail->render())->toContain(route('documents.index'));

    $ktpFile = UploadedFile::fake()->create('ktp-budi.pdf', 300, 'application/pdf');
    $bcaFile = UploadedFile::fake()->image('ss-mbanking-bca.jpg');
    $pasFoto = UploadedFile::fake()->image('pas-foto-batik.png');
    $bpjsKes = UploadedFile::fake()->create('bpjs-kes.pdf', 150, 'application/pdf');

    $this->actingAs($applicant->user)
        ->post(route('documents.store'), [
            'bank_account' => '8810-2345-67',
            'account_name' => 'BUDI SANTOSO',
            'documents' => [
                'ktp' => $ktpFile,
                'buku_tabungan_bca' => $bcaFile,
                'pas_foto' => $pasFoto,
                'bpjs_kesehatan' => $bpjsKes,
            ],
        ])
        ->assertRedirect(route('documents.index'));

    $applicant->refresh();
    expect($applicant->bank_code)->toBe('BCA')
        ->and($applicant->bank_account)->toBe('8810234567')
        ->and($applicant->account_name)->toBe('BUDI SANTOSO')
        ->and($applicant->documents)->toHaveCount(4);

    $ktpDoc = $applicant->documents()->where('document_type', 'ktp')->firstOrFail();
    $oldKtpPath = $ktpDoc->file_path;
    Storage::disk('local')->assertExists($oldKtpPath);

    // Replace existing KTP document and verify old file is cleaned up
    $newKtpFile = UploadedFile::fake()->create('ktp-budi-baru.pdf', 250, 'application/pdf');
    $this->actingAs($applicant->user)
        ->post(route('documents.store'), [
            'documents' => [
                'ktp' => $newKtpFile,
            ],
        ])
        ->assertRedirect(route('documents.index'));

    $ktpDoc->refresh();
    expect($ktpDoc->original_name)->toBe('ktp-budi-baru.pdf')
        ->and($ktpDoc->file_path)->not->toBe($oldKtpPath);
    Storage::disk('local')->assertMissing($oldKtpPath);
    Storage::disk('local')->assertExists($ktpDoc->file_path);

    // Owner can view their own uploaded file
    $this->actingAs($applicant->user)
        ->get(route('documents.show', $ktpDoc))
        ->assertOk();

    // Another applicant cannot view or delete this applicant's file
    $otherApplicant = Applicant::factory()->create();
    $this->actingAs($otherApplicant->user)
        ->get(route('documents.show', $ktpDoc))
        ->assertForbidden();

    // Owner can delete optional document
    $bpjsDoc = $applicant->documents()->where('document_type', 'bpjs_kesehatan')->firstOrFail();
    $bpjsPath = $bpjsDoc->file_path;
    $this->actingAs($applicant->user)
        ->delete(route('documents.destroy', $bpjsDoc))
        ->assertRedirect(route('documents.index'));

    Storage::disk('local')->assertMissing($bpjsPath);
    expect(ApplicantDocument::find($bpjsDoc->id))->toBeNull();
});

it('validates pas_foto must be an image and allows authorized admin to view candidate documents', function () {
    Storage::fake('local');
    $this->seed(StageSeeder::class);

    $officeA = Office::factory()->create(['name' => 'Kantor Cabang Jakarta']);
    $officeB = Office::factory()->create(['name' => 'Kantor Cabang Surabaya']);

    $adminUserA = User::factory()->admin()->create();
    $adminA = Admin::factory()->create(['user_id' => $adminUserA->id, 'office_id' => $officeA->id, 'role' => 'admin']);

    $adminUserB = User::factory()->admin()->create();
    Admin::factory()->create(['user_id' => $adminUserB->id, 'office_id' => $officeB->id, 'role' => 'admin']);

    $job = Job::factory()->create(['office_id' => $officeA->id, 'admin_id' => $adminA->id, 'category' => 'profesional']);
    $docStage = Stage::where('type', 'profesional')->where('name', 'lengkapi dokumen')->firstOrFail();

    $applicant = Applicant::factory()->create();
    Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
        'stages_id' => $docStage->id,
        'status' => 'progress',
    ]);

    // pas_foto only accepts jpg/jpeg/png, not pdf
    $this->actingAs($applicant->user)
        ->from(route('documents.index'))
        ->post(route('documents.store'), [
            'documents' => [
                'pas_foto' => UploadedFile::fake()->create('bukan-foto.pdf', 100, 'application/pdf'),
            ],
        ])
        ->assertRedirect(route('documents.index'))
        ->assertSessionHasErrors(['documents.pas_foto']);

    // Upload valid ktp
    $this->actingAs($applicant->user)
        ->post(route('documents.store'), [
            'documents' => [
                'ktp' => UploadedFile::fake()->create('ktp.pdf', 120, 'application/pdf'),
            ],
        ])
        ->assertRedirect(route('documents.index'));

    $doc = $applicant->documents()->where('document_type', 'ktp')->firstOrFail();

    // Branch A admin can view and force-download the document
    $this->actingAs($adminUserA)
        ->get(route('admin.applicant.documents.show', [$applicant, $doc]))
        ->assertOk();

    $this->actingAs($adminUserA)
        ->get(route('admin.applicant.documents.show', [$applicant, $doc, 'download' => 1]))
        ->assertOk()
        ->assertDownload('ktp.pdf');

    // Branch B admin is forbidden from viewing or downloading
    $this->actingAs($adminUserB)
        ->get(route('admin.applicant.documents.show', [$applicant, $doc]))
        ->assertForbidden();

    $this->actingAs($adminUserB)
        ->get(route('admin.applicant.documents.show', [$applicant, $doc, 'download' => 1]))
        ->assertForbidden();
});

it('serves documents with nosniff header and forces download for unsafe non-inline MIME types', function () {
    Storage::fake('local');
    $this->seed(StageSeeder::class);

    $office = Office::factory()->create();
    $admin = Admin::factory()->create(['office_id' => $office->id, 'role' => 'admin']);
    $job = Job::factory()->create(['office_id' => $office->id, 'admin_id' => $admin->id, 'category' => 'profesional']);
    $docStage = Stage::where('type', 'profesional')->where('name', 'lengkapi dokumen')->firstOrFail();

    $applicant = Applicant::factory()->create();
    Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
        'stages_id' => $docStage->id,
        'status' => 'progress',
    ]);

    // Real image -> inline preview allowed, always with X-Content-Type-Options: nosniff
    $this->actingAs($applicant->user)
        ->post(route('documents.store'), [
            'documents' => [
                'pas_foto' => UploadedFile::fake()->image('foto.png'),
            ],
        ])
        ->assertRedirect(route('documents.index'));

    $imageDoc = $applicant->documents()->where('document_type', 'pas_foto')->firstOrFail();
    expect($imageDoc->mime_type)->toBe('image/png');

    $this->actingAs($applicant->user)
        ->get(route('documents.show', $imageDoc))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Content-Type', 'image/png');

    // Non-inline file (e.g. HTML) stored on disk must be forced to download with nosniff
    Storage::disk('local')->put("applicant-documents/{$applicant->id}/spoof.html", '<html><body>test</body></html>');
    $unsafeDoc = ApplicantDocument::create([
        'applicant_id' => $applicant->id,
        'document_type' => 'ktp',
        'file_path' => "applicant-documents/{$applicant->id}/spoof.html",
        'original_name' => 'ktp.html',
        'mime_type' => 'application/pdf',
        'file_size' => 30,
    ]);

    $this->actingAs($applicant->user)
        ->get(route('documents.show', $unsafeDoc))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertDownload('ktp.html');

    $this->actingAs($admin->user)
        ->get(route('admin.applicant.documents.show', [$applicant, $unsafeDoc]))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertDownload('ktp.html');
});
