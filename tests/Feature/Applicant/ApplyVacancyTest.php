<?php

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->job = Job::factory()->create([
        'status' => 'aktif',
        'closing_date' => now()->addDays(14)->toDateString(),
        'title' => 'Software Engineer Backend',
    ]);
});

it('displays unauthenticated apply handler on vacancy when guest is not logged in', function () {
    $this->get(route('guest.index'))
        ->assertOk()
        ->assertSee('handleBelumLogin')
        ->assertSee('Software Engineer Backend');

    // Mengunjungi login dengan parameter required menampilkan notifikasi login
    $this->get(route('guest.login', ['required' => 1]))
        ->assertOk()
        ->assertSee('Silakan masuk (login) terlebih dahulu');
});

it('prompts user to complete biodata when logged in but biodata is not filled yet', function () {
    $userWithoutApplicant = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($userWithoutApplicant)
        ->get(route('guest.index'))
        ->assertOk()
        ->assertSee('handleBelumBiodata')
        ->assertDontSee('konfirmasiLamar(this)');

    // Mengunjungi biodata.create dengan required menampilkan notifikasi lengkapi biodata
    $this->actingAs($userWithoutApplicant)
        ->get(route('biodata.create', ['required' => 1]))
        ->assertOk()
        ->assertSee('Silakan lengkapi formulir biodata Anda terlebih dahulu');

    // Jika mencoba submit form lamaran secara langsung, diarahkan ke biodata.create dengan notifikasi warning
    $this->actingAs($userWithoutApplicant)
        ->post(route('applications.store'), ['job_id' => $this->job->id])
        ->assertRedirect(route('biodata.create'))
        ->assertSessionHas('warning', 'Silakan lengkapi biodata Anda terlebih dahulu sebelum melamar pekerjaan.');
});

it('prompts confirmation modal and allows application when user is logged in with complete biodata', function () {
    $userWithApplicant = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);

    $applicant = Applicant::factory()->create([
        'user_id' => $userWithApplicant->id,
    ]);

    $this->actingAs($userWithApplicant)
        ->get(route('guest.index'))
        ->assertOk()
        ->assertSee('konfirmasiLamar(this)')
        ->assertDontSee('onclick="handleBelumLogin')
        ->assertDontSee('onclick="handleBelumBiodata');

    $this->actingAs($userWithApplicant)
        ->post(route('applications.store'), ['job_id' => $this->job->id])
        ->assertRedirect(route('applications.index'))
        ->assertSessionHas('success', 'Berhasil melamar pekerjaan.');

    expect(Application::where('applicant_id', $applicant->id)->where('job_id', $this->job->id)->exists())->toBeTrue();
});

it('enforces the maximum of 3 active applications and prevents duplicate applications', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'email_verified_at' => now(),
    ]);
    $applicant = Applicant::factory()->create([
        'user_id' => $user->id,
        'is_completed' => true,
    ]);
    $applicant->families()->create([
        'relationship' => 'father',
        'name' => 'Ayah Pelamar',
        'gender' => 'l',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1970-01-01',
        'education' => 'SMA',
        'phone_number' => '081234567890',
        'work' => 'Karyawan',
        'family_type' => 'biological',
        'status' => 'alive',
    ]);
    $applicant->educations()->create([
        'institution_name' => 'Universitas Indonesia',
        'degree_level' => 'S1',
        'major' => 'Teknik Informatika',
        'state' => 'Depok',
        'gpa' => 3.50,
        'entry_year' => 2018,
        'graduation_year' => 2022,
    ]);

    $jobs = Job::factory()->count(4)->create([
        'status' => 'aktif',
        'closing_date' => now()->addDays(14)->toDateString(),
    ]);

    // Apply to 3 jobs successfully
    foreach ($jobs->take(3) as $job) {
        $this->actingAs($user)
            ->post(route('applications.store'), ['job_id' => $job->id])
            ->assertRedirect(route('applications.index'))
            ->assertSessionHas('success');
    }

    // Duplicate on an already-applied job is rejected
    $this->actingAs($user)
        ->post(route('applications.store'), ['job_id' => $jobs[0]->id])
        ->assertRedirect()
        ->assertSessionHas('error', 'Anda sudah melamar posisi pekerjaan ini.');

    // 4th active application is rejected
    $this->actingAs($user)
        ->post(route('applications.store'), ['job_id' => $jobs[3]->id])
        ->assertRedirect()
        ->assertSessionHas('error', 'Anda sudah mencapai batas maksimal 3 lamaran aktif yang sedang berjalan.');

    expect(Application::where('applicant_id', $applicant->id)->count())->toBe(3);
});
