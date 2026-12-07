<?php

use App\Mail\DocumentCollectionMail;
use App\Models\Admin;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\Hris\ThrmAppPersonalData;
use App\Models\Job;
use App\Models\Office;
use App\Models\Stage;
use App\Models\User;
use App\Services\HrisTransferService;
use Database\Seeders\StageSeeder;
use Database\Seeders\ThrmListGradeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('seeds lengkapi dokumen stage for all job categories and sends DocumentCollectionMail', function () {
    Mail::fake();
    $this->seed(StageSeeder::class);

    foreach (['magang', 'profesional', 'management_trainee', 'internship'] as $category) {
        expect(Stage::where('type', $category)->where('name', 'lengkapi dokumen')->exists())->toBeTrue();
    }

    $office = Office::factory()->create(['name' => 'Kantor Pusat', 'type' => 'HO']);
    $adminUser = User::factory()->admin()->create();
    $admin = Admin::factory()->create(['user_id' => $adminUser->id, 'office_id' => $office->id, 'role' => 'superadmin']);
    $job = Job::factory()->create(['office_id' => $office->id, 'admin_id' => $admin->id, 'category' => 'profesional', 'title' => 'Staff Finance']);
    $applicant = Applicant::factory()->create(['name' => 'Siti Rahma']);
    $application = Application::factory()->create(['applicant_id' => $applicant->id, 'job_id' => $job->id, 'status' => 'progress']);
    $docStage = Stage::where('type', 'profesional')->where('name', 'lengkapi dokumen')->firstOrFail();

    $deadline = now()->addDays(2)->format('Y-m-d\TH:i');

    $this->actingAs($adminUser)
        ->patch(route('application.updateStage', $application), [
            'stages_id' => $docStage->id,
            'document_deadline' => $deadline,
        ])
        ->assertRedirect();

    expect($application->fresh()->stages_id)->toBe($docStage->id);

    Mail::assertSent(DocumentCollectionMail::class, function (DocumentCollectionMail $mail) use ($applicant, $deadline) {
        return $mail->hasTo($applicant->user->email)
            && $mail->deadline === $deadline
            && str_contains($mail->envelope()->subject, 'Pengumpulan Berkas Calon Karyawan – Staff Finance');
    });
});

it('keeps bank_code null until bank_account is filled, then enforces BCA and transfers bank and grade fields to THRMAPPPERSONALDATA', function () {
    $this->seed(ThrmListGradeSeeder::class);

    $office = Office::factory()->create(['name' => 'Kantor Pusat', 'type' => 'HO']);
    $adminUser = User::factory()->admin()->create();
    $admin = Admin::factory()->create(['user_id' => $adminUser->id, 'office_id' => $office->id, 'role' => 'superadmin']);
    $job = Job::factory()->create(['office_id' => $office->id, 'admin_id' => $admin->id]);

    $freshApplicant = Applicant::factory()->create([
        'name' => 'BUDI BARU',
        'bank_code' => null,
        'bank_account' => null,
        'account_name' => null,
    ]);

    expect($freshApplicant->fresh()->bank_code)->toBeNull();

    $applicant = Applicant::factory()->create([
        'name' => 'ANDI WIJAYA',
        'nik' => '3171011234567890',
        'bank_code' => 'MANDIRI',
        'bank_account' => '1234567890',
        'account_name' => null,
    ]);

    expect($applicant->fresh()->bank_code)->toBe('BCA')
        ->and($applicant->fresh()->account_name)->toBe('ANDI WIJAYA');

    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
    ]);

    $personalData = app(HrisTransferService::class)->transferAcceptedApplicant($application, [
        'request_code' => 'RCR20261127001',
        'grade_id' => 5,
    ]);

    expect($personalData)->toBeInstanceOf(ThrmAppPersonalData::class)
        ->and($personalData->BANK_CODE)->toBe('BCA')
        ->and($personalData->BANK_ACCOUNT)->toBe('1234567890')
        ->and($personalData->ACCOUNT_NAME)->toBe('ANDI WIJAYA')
        ->and($personalData->NPWP)->toBe('3171011234567890')
        ->and($personalData->APPLIED_GRADE)->toBe('ASTMEN')
        ->and($personalData->EXPECTED_GRADE)->toBe('ASTMEN')
        ->and($personalData->APPLIED_JOBTITLE)->toBe('5')
        ->and($personalData->EXPECTED_JOBTITLE)->toBe('5');
});
