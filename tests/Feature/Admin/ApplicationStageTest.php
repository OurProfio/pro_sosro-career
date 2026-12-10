<?php

use App\Mail\AcceptedHOMail;
use App\Mail\AcceptedKpwMail;
use App\Mail\InterviewOfflineMail;
use App\Mail\InterviewOnlineMail;
use App\Mail\MedicalCheckUpMail;
use App\Mail\RejectedMail;
use App\Models\Admin;
use App\Models\Applicant;
use App\Models\ApplicantEducation;
use App\Models\Application;
use App\Models\Job;
use App\Models\Office;
use App\Models\Stage;
use App\Models\User;
use Database\Seeders\ThrmListSchoolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();

    DB::table('t_line_of_business')->insert([
        'LOB_ID' => 28,
        'LOB_NAME' => 'FMCG',
    ]);

    DB::table('thrm_position')->insert([
        'POSITION_ID' => 42036,
        'POSITION_NAME_EN' => 'RECRUITMENT STAFF',
    ]);

    $this->admin = User::factory()->admin()->create();
    $this->application = Application::factory()->create();
    $this->administrationStage = Stage::factory()->create(['name' => 'administration', 'step' => 1]);
    $this->interviewStage = Stage::factory()->create(['name' => 'interview 1', 'step' => 2]);
});

it('moves the application to a stage without email', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->administrationStage->id,
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($this->application->fresh())
        ->stages_id->toBe($this->administrationStage->id)
        ->status->toBe('progress');

    Mail::assertNothingSent();
});

it('sends the online interview email', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->interviewStage->id,
            'interview_type' => 'online',
            'interview_date' => now()->addDay()->toDateString(),
            'interview_time' => '09:00',
            'interview_link' => 'https://meet.google.com/abc-defg-hij',
        ])
        ->assertSessionHasNoErrors();

    expect($this->application->fresh()->stages_id)->toBe($this->interviewStage->id);

    Mail::assertSent(InterviewOnlineMail::class, fn (InterviewOnlineMail $mail) => $mail->hasTo($this->application->applicant->email)
        && $mail->link === 'https://meet.google.com/abc-defg-hij');
});

it('sends the interview email for the second interview stage', function () {
    $secondInterviewStage = Stage::factory()->create(['name' => 'interview 2', 'step' => 3]);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $secondInterviewStage->id,
            'interview_type' => 'online',
            'interview_date' => now()->addDay()->toDateString(),
            'interview_time' => '10:00',
            'interview_link' => 'https://meet.google.com/xyz',
        ])
        ->assertSessionHasNoErrors();

    expect($this->application->fresh()->stages_id)->toBe($secondInterviewStage->id);

    Mail::assertSent(InterviewOnlineMail::class, fn (InterviewOnlineMail $mail) => $mail->hasSubject('Undangan Interview 2 PT Sinar Sosro Gunung Slamat'));
});

it('sends the offline interview email', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->interviewStage->id,
            'interview_type' => 'offline',
            'interview_date' => now()->addDay()->toDateString(),
            'interview_time' => '13:30',
            'interview_address' => 'Graha Rekso Lt.8',
        ])
        ->assertSessionHasNoErrors();

    Mail::assertSent(InterviewOfflineMail::class, fn (InterviewOfflineMail $mail) => $mail->address === 'Graha Rekso Lt.8');
});

it('renders the interview email with the applicant data', function () {
    $mail = new InterviewOnlineMail($this->application, '2026-10-20', '09:00', 'https://meet.google.com/abc');

    $mail->assertSeeInHtml($this->application->applicant->name)
        ->assertSeeInHtml('09:00 WIB')
        ->assertSeeInHtml('https://meet.google.com/abc')
        ->assertDontSeeInHtml('[Nama Kandidat]');
});

it('requires schedule details for the interview stage', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->interviewStage->id,
            'interview_type' => 'online',
        ])
        ->assertSessionHasErrors(['interview_date', 'interview_time', 'interview_link']);

    expect($this->application->fresh()->stages_id)->toBeNull();
    Mail::assertNothingSent();
});

it('rejects a stage from another job category', function () {
    $otherStage = Stage::factory()->create(['name' => 'psikotes', 'type' => 'profesional', 'step' => 2]);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $otherStage->id,
        ])
        ->assertSessionHasErrors('stages_id');
});

it('rejects the application and sends the rejection email', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $this->application), [
            'status' => 'rejected',
        ])
        ->assertSessionHasNoErrors();

    expect($this->application->fresh()->status)->toBe('rejected');
    Mail::assertSent(RejectedMail::class);
});

it('sends the head office acceptance email for HO jobs', function () {
    $job = Job::factory()->for(Office::factory()->headOffice())->create();
    $application = Application::factory()->for($job)->create();

    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $application), [
            'status' => 'accepted',
            'request_code' => 'RCR20261117235',
            'position_id' => 42036,
            'start_date' => now()->addWeek()->toDateString(),
            'work_address' => 'Graha Rekso Lt.8',
        ])
        ->assertSessionHasNoErrors();

    expect($application->fresh()->status)->toBe('accepted');
    $this->assertDatabaseHas('thrm_app_personal_data', [
        'EMAIL' => $application->applicant->email,
        'STATUSAPP' => 'A',
        'REQUEST_CODE' => 'RCR20261117235',
    ]);
    $this->assertDatabaseHas('thrm_app_history', [
        'REQUEST_CODE' => 'RCR20261117235',
        'APPLIED_POSITION' => 42036,
        'EXPECTED_POSITION' => 42036,
        'APPLIED_JOBTITLE' => 'RECRUITMENT STAFF',
        'EXPECTED_JOBTITLE' => 'RECRUITMENT STAFF',
        'APPSTS' => 3,
        'COMPLETETEST' => 1,
        'APPLICANT_FLAG' => null,
    ]);
    Mail::assertSent(AcceptedHOMail::class);
    Mail::assertNotSent(AcceptedKpwMail::class);
});

it('shows a warning notification with the custom school name when accepting an applicant with Other school', function () {
    DB::table('thrm_list_school')->insert([
        'EDU_ID' => ThrmListSchoolSeeder::OTHER_EDU_ID,
        'EDU_CODE' => 'I2611100354',
        'EDU_NAME' => 'Other',
    ]);
    DB::table('thrm_list_grade')->insert([
        'GRADE_ID' => 1,
        'GRADE_CODE' => 'G1',
        'GRADE_LABEL' => 'Grade 1',
    ]);

    $job = Job::factory()->for(Office::factory()->headOffice())->create();
    $application = Application::factory()->for($job)->create();
    $superAdmin = Admin::factory()->create([
        'role' => 'superadmin',
        'office_id' => $job->office_id,
    ])->user;

    ApplicantEducation::create([
        'applicant_id' => $application->applicant_id,
        'degree_level' => 'S1',
        'school_id' => ThrmListSchoolSeeder::OTHER_EDU_ID,
        'institution_name' => 'Universitas Harapan Nusantara',
        'major' => 'Teknik Informatika',
        'state' => 'DKI Jakarta',
        'gpa' => 3.75,
        'entry_year' => 2019,
        'graduation_year' => 2023,
    ]);

    $this->actingAs($superAdmin)
        ->patch(route('application.updateStatus', $application), [
            'status' => 'accepted',
            'request_code' => 'RCR20261117299',
            'position_id' => 42036,
            'grade_id' => 1,
            'start_date' => now()->addWeek()->toDateString(),
            'work_address' => 'Graha Rekso Lt.8',
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('info')
        ->assertSessionHas(
            'warning',
            'Pelamar memilih sekolah "Other" (disinkronkan sebagai "Other" ke HRIS). Asal sekolah: Universitas Harapan Nusantara.'
        );
});

it('does not show a warning notification when accepting an applicant with a standard school', function () {
    DB::table('thrm_list_school')->insert([
        'EDU_ID' => 1001,
        'EDU_CODE' => 'UI001',
        'EDU_NAME' => 'Universitas Indonesia',
    ]);
    DB::table('thrm_list_grade')->insert([
        'GRADE_ID' => 1,
        'GRADE_CODE' => 'G1',
        'GRADE_LABEL' => 'Grade 1',
    ]);

    $job = Job::factory()->for(Office::factory()->headOffice())->create();
    $application = Application::factory()->for($job)->create();
    $superAdmin = Admin::factory()->create([
        'role' => 'superadmin',
        'office_id' => $job->office_id,
    ])->user;

    ApplicantEducation::create([
        'applicant_id' => $application->applicant_id,
        'degree_level' => 'S1',
        'school_id' => 1001,
        'institution_name' => 'Universitas Indonesia',
        'major' => 'Manajemen',
        'state' => 'DKI Jakarta',
        'gpa' => 3.75,
        'entry_year' => 2019,
        'graduation_year' => 2023,
    ]);

    $this->actingAs($superAdmin)
        ->patch(route('application.updateStatus', $application), [
            'status' => 'accepted',
            'request_code' => 'RCR20261117298',
            'position_id' => 42036,
            'grade_id' => 1,
            'start_date' => now()->addWeek()->toDateString(),
            'work_address' => 'Graha Rekso Lt.8',
        ])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('info')
        ->assertSessionMissing('warning');
});

it('sends the KPW acceptance email for KPW jobs', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $this->application), [
            'status' => 'accepted',
            'request_code' => 'RCR20261117236',
            'position_id' => 42036,
            'start_date' => now()->addWeek()->toDateString(),
            'work_address' => 'KPW Jawa Barat',
        ])
        ->assertSessionHasNoErrors();

    Mail::assertSent(AcceptedKpwMail::class);
    Mail::assertNotSent(AcceptedHOMail::class);
});

it('requires a request code, position, start date and address when accepting', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $this->application), [
            'status' => 'accepted',
        ])
        ->assertSessionHasErrors(['request_code', 'position_id', 'start_date', 'work_address']);

    Mail::assertNothingSent();
});

it('redirects applicants to applicant dashboard when attempting to update applications', function () {
    $this->actingAs(User::factory()->create())
        ->patch(route('application.updateStatus', $this->application), [
            'status' => 'rejected',
        ])
        ->assertRedirect(route('applicant.dashboard'));

    expect($this->application->fresh()->status)->toBe('pending');
});

it('releases quota when an application is rejected so applicant can apply to another job', function () {
    $applicantUser = User::factory()->create();
    $applicant = Applicant::factory()->create(['user_id' => $applicantUser->id]);

    $jobs = Job::factory()->count(4)->create([
        'status' => 'aktif',
        'opening_date' => now()->subDay()->toDateString(),
        'closing_date' => now()->addMonth()->toDateString(),
    ]);

    // Create 3 active applications
    $app1 = Application::create(['applicant_id' => $applicant->id, 'job_id' => $jobs[0]->id, 'status' => 'pending']);
    $app2 = Application::create(['applicant_id' => $applicant->id, 'job_id' => $jobs[1]->id, 'status' => 'pending']);
    $app3 = Application::create(['applicant_id' => $applicant->id, 'job_id' => $jobs[2]->id, 'status' => 'pending']);

    // Attempting to apply to 4th job should fail due to quota
    $this->actingAs($applicantUser)
        ->post(route('applications.store'), ['job_id' => $jobs[3]->id])
        ->assertSessionHas('error', 'Anda sudah mencapai batas maksimal 3 lamaran aktif yang sedang berjalan.');

    // Admin rejects application 1
    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $app1), [
            'status' => 'rejected',
        ])
        ->assertSessionHasNoErrors();

    expect($app1->fresh()->status)->toBe('rejected');
    expect(Application::where('applicant_id', $applicant->id)->count())->toBe(3); // Tetap tersimpan sebagai history

    // Applicant should now be able to apply to the 4th job
    $this->actingAs($applicantUser)
        ->post(route('applications.store'), ['job_id' => $jobs[3]->id])
        ->assertRedirect(route('applications.index'))
        ->assertSessionHas('success', 'Berhasil melamar pekerjaan.');

    // Total history is now 4, but only 3 are active
    expect(Application::where('applicant_id', $applicant->id)->count())->toBe(4);
    expect(Application::where('applicant_id', $applicant->id)->where('status', '!=', 'rejected')->count())->toBe(3);
});

it('stores the HR notes written while moving the stage', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->administrationStage->id,
            'notes' => 'Lulus interview, komunikasi baik',
        ])
        ->assertSessionHasNoErrors();

    expect($this->application->fresh()->notes)->toBe('Lulus interview, komunikasi baik');
});

it('keeps the HR notes when the stage form does not send them', function () {
    $this->application->update(['notes' => 'Catatan lama']);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->administrationStage->id,
        ])
        ->assertSessionHasNoErrors();

    expect($this->application->fresh()->notes)->toBe('Catatan lama');
});

it('rejects HR notes longer than 2000 characters', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->administrationStage->id,
            'notes' => str_repeat('a', 2001),
        ])
        ->assertSessionHasErrors('notes');

    expect($this->application->fresh()->stages_id)->toBeNull();
});

it('shows the validation error instead of the edit job modal when accepting without details', function () {
    $job = Job::factory()->create();
    $application = Application::factory()->for($job)->create();

    $this->actingAs($this->admin)
        ->from(route('job.show', $job))
        ->followingRedirects()
        ->patch(route('application.updateStatus', $application), ['status' => 'accepted'])
        ->assertSee('openEditModal: false', false)
        ->assertSee('role="alert"', false);

    expect($application->fresh()->status)->not->toBe('accepted');
});

it('forbids a branch admin from changing an application of another office', function () {
    $branchAdmin = Admin::factory()->create(['office_id' => Office::factory()->create()->id])->user;

    $this->actingAs($branchAdmin)
        ->patch(route('application.updateStage', $this->application), ['stages_id' => $this->administrationStage->id])
        ->assertForbidden();

    $this->actingAs($branchAdmin)
        ->patch(route('application.updateStatus', $this->application), ['status' => 'rejected'])
        ->assertForbidden();

    expect($this->application->fresh())->stages_id->toBeNull()->status->not->toBe('rejected');
});

it('does not change an application that already reached a final status', function (string $status) {
    $this->application->update(['status' => $status]);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), ['stages_id' => $this->administrationStage->id])
        ->assertSessionHasErrors('application');

    $this->actingAs($this->admin)
        ->patch(route('application.updateStatus', $this->application), [
            'status' => 'accepted',
            'request_code' => 'RCR20261117235',
            'position_id' => 42036,
            'start_date' => now()->addWeek()->toDateString(),
            'work_address' => 'Graha Rekso Lt.8',
        ])
        ->assertSessionHasErrors('application');

    expect($this->application->fresh()->status)->toBe($status);
    $this->assertDatabaseCount('thrm_app_personal_data', 0);
    Mail::assertNothingSent();
})->with(['accepted', 'rejected', 'cancelled']);

it('validates the mcu schedule', function () {
    $mcuStage = Stage::factory()->create(['name' => 'mcu', 'step' => 3]);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $mcuStage->id,
            'mcu_date' => now()->subDay()->toDateString(),
            'mcu_time' => 'pagi hari',
        ])
        ->assertSessionHasErrors(['mcu_date', 'mcu_time']);
});

it('limits the length of stage links and addresses', function () {
    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $this->interviewStage->id,
            'interview_type' => 'online',
            'interview_date' => now()->addDay()->toDateString(),
            'interview_time' => '09:00',
            'interview_link' => 'https://meet.google.com/'.str_repeat('a', 2100),
        ])
        ->assertSessionHasErrors('interview_link');
});

it('validates psikotes time format', function () {
    $psikotesStage = Stage::factory()->create(['name' => 'psikotes', 'step' => 2]);

    $this->actingAs($this->admin)
        ->patch(route('application.updateStage', $this->application), [
            'stages_id' => $psikotesStage->id,
            'psikotes_date' => now()->addDay()->toDateString(),
            'psikotes_time' => '08:00 - 17:00 WIB',
        ])
        ->assertSessionHasErrors('psikotes_time');
});

it('renders the mcu email schedule details once without duplicates', function () {
    $mail = new MedicalCheckUpMail(
        application: $this->application,
        date: '2026-10-20',
        time: '09:00',
        location: 'RS Siloam',
        address: 'Jl. Jenderal Sudirman No. 1',
    );

    $html = $mail->render();

    expect(substr_count($html, '09:00 WIB'))->toBe(1)
        ->and(substr_count($html, 'RS Siloam'))->toBe(1)
        ->and(substr_count($html, 'Jl. Jenderal Sudirman No. 1'))->toBe(1)
        ->and($html)->not->toContain('Tanggal :');
});

it('allows fresh_graduate jobs to use profesional stages cleanly', function () {
    $office = Office::factory()->create(['name' => 'Kantor Pusat', 'type' => 'HO']);
    $adminUser = User::factory()->admin()->create();
    $admin = Admin::factory()->create([
        'user_id' => $adminUser->id,
        'office_id' => $office->id,
        'role' => 'superadmin',
    ]);

    $freshGradJob = Job::factory()->create([
        'admin_id' => $admin->id,
        'office_id' => $office->id,
        'category' => 'fresh_graduate',
    ]);

    expect($freshGradJob->stageType())->toBe('profesional');

    $adminStage = Stage::factory()->create(['type' => 'profesional', 'name' => 'administration', 'step' => 1]);
    $interviewStage = Stage::factory()->create(['type' => 'profesional', 'name' => 'interview', 'step' => 3]);

    $application = Application::factory()->create([
        'job_id' => $freshGradJob->id,
        'stages_id' => $adminStage->id,
        'status' => 'progress',
    ]);

    $this->actingAs($adminUser)
        ->patch(route('application.updateStage', $application), [
            'stages_id' => $interviewStage->id,
            'interview_type' => 'online',
            'interview_date' => now()->addDay()->toDateString(),
            'interview_time' => '10:00',
            'interview_link' => 'https://meet.google.com/fresh-grad',
        ])
        ->assertSessionHasNoErrors();

    expect($application->fresh()->stages_id)->toBe($interviewStage->id);
});
