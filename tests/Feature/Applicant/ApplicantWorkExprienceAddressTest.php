<?php

use App\Models\Applicant;
use App\Models\ApplicantEducation;
use App\Models\ApplicantFamily;
use App\Models\Application;
use App\Models\User;
use App\Services\HrisTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'user']);
    $this->applicant = Applicant::factory()->create(['user_id' => $this->user->id]);
});

it('stores the company address in uppercase', function () {
    $this->actingAs($this->user)
        ->post(route('biodata.workExperience.store'), [
            'experiences' => [[
                'company_name' => 'pt maju',
                'company_address' => 'jl. merdeka no. 1, jakarta',
            ]],
        ])
        ->assertSessionHasNoErrors();

    expect($this->applicant->workExperiences()->first()->company_address)
        ->toBe('JL. MERDEKA NO. 1, JAKARTA');
});

it('rejects a company address longer than 255 characters', function () {
    $this->actingAs($this->user)
        ->post(route('biodata.workExperience.store'), [
            'experiences' => [[
                'company_name' => 'PT MAJU',
                'company_address' => str_repeat('A', 256),
            ]],
        ])
        ->assertSessionHasErrors('experiences.0.company_address');

    expect($this->applicant->workExperiences()->count())->toBe(0);
});

it('always enforces Gross for Sosro work experience even without gross_netto or when Netto is submitted', function () {
    $this->actingAs($this->user)
        ->post(route('biodata.workExperience.store'), [
            'has_worked_in_sosro' => '1',
            'experiences' => [
                0 => [
                    'company_name' => 'PT Sinar Sosro Gunung Slamat',
                    'position' => 'Staff Operasional',
                    'start_date' => '2022-01-01',
                    'end_date' => '2023-01-01',
                ],
                1 => [
                    'company_name' => 'PT Rekso Nasional Food',
                    'position' => 'Supervisor',
                    'gross_netto' => 'Netto',
                    'start_date' => '2021-01-01',
                    'end_date' => '2022-01-01',
                ],
                2 => [
                    'company_name' => 'PT Contoh Lain',
                    'position' => 'Staff',
                    'gross_netto' => 'Netto',
                    'start_date' => '2020-01-01',
                    'end_date' => '2021-01-01',
                ],
            ],
        ])
        ->assertSessionHasNoErrors();

    $sosroExp = $this->applicant->workExperiences()->where('company_name', 'PT SINAR SOSRO GUNUNG SLAMAT')->firstOrFail();
    $reksoExp = $this->applicant->workExperiences()->where('company_name', 'PT REKSO NASIONAL FOOD')->firstOrFail();
    $otherExp = $this->applicant->workExperiences()->where('company_name', 'PT CONTOH LAIN')->firstOrFail();

    expect($sosroExp->gross_netto)->toBe('Gross')
        ->and($reksoExp->gross_netto)->toBe('Gross')
        ->and($otherExp->gross_netto)->toBe('Netto');

    $application = Application::factory()->create([
        'applicant_id' => $this->applicant->id,
        'status' => 'accepted',
    ]);

    $personalData = (new HrisTransferService)->transferAcceptedApplicant($application);

    $this->assertDatabaseHas('thrm_app_job_exp', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'COMPANY_NAME' => 'PT SINAR SOSRO GUNUNG SLAMAT',
        'GROSS_NETTO' => 'Gross',
    ]);

    $this->assertDatabaseHas('thrm_app_job_exp', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'COMPANY_NAME' => 'PT CONTOH LAIN',
        'GROSS_NETTO' => 'Netto',
    ]);
});

it('renders hidden Gross input instead of a Gross/Netto selector in the Sosro work experience section', function () {
    ApplicantFamily::create([
        'applicant_id' => $this->applicant->id,
        'relationship' => 'father',
        'family_type' => 'biological',
        'name' => 'Ahmad',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1965-05-10',
        'education' => 'S1',
        'phone_number' => '081234567890',
        'work' => 'Wiraswasta',
        'status' => 'alive',
    ]);

    ApplicantEducation::create([
        'applicant_id' => $this->applicant->id,
        'degree_level' => 'S1',
        'institution_name' => 'Universitas Indonesia',
        'faculty' => 'Teknik',
        'major' => 'Teknik Industri',
        'state' => 'DKI JAKARTA',
        'gpa' => 3.50,
        'entry_year' => 2018,
        'graduation_year' => 2022,
    ]);

    $response = $this->actingAs($this->user)
        ->get(route('biodata.workExperience.create'))
        ->assertOk()
        ->assertSee('id="previous_sosro_gross_netto"', false)
        ->assertSee('name="experiences[0][gross_netto]" value="Gross"', false);

    $html = $response->getContent();
    $start = strpos($html, 'id="sosroWorkDetailCard"');
    $end = strpos($html, 'id="experienceContainer"');
    $sosroSection = substr($html, $start, $end - $start);

    expect($sosroSection)->not->toContain('Jenis Gaji (Gross / Netto)');
});

it('validates company_phone and reference_phone to be 10-15 digits when provided and accepts valid/empty values', function () {
    $this->actingAs($this->user)
        ->post(route('biodata.workExperience.store'), [
            'experiences' => [[
                'company_name' => 'PT Maju',
                'company_phone' => '08123',
                'reference_phone' => '081234567890123456',
            ]],
        ])
        ->assertSessionHasErrors([
            'experiences.0.company_phone' => 'Nomor telepon perusahaan harus terdiri dari 10 sampai 15 digit angka.',
            'experiences.0.reference_phone' => 'Nomor telepon referensi harus terdiri dari 10 sampai 15 digit angka.',
        ]);

    $this->actingAs($this->user)
        ->post(route('biodata.workExperience.store'), [
            'experiences' => [[
                'company_name' => 'PT Maju',
                'company_phone' => '021-8899-7766',
                'reference_phone' => '081234567890',
            ]],
        ])
        ->assertSessionHasNoErrors();

    $stored = $this->applicant->workExperiences()->firstOrFail();
    expect($stored->company_phone)->toBe('02188997766')
        ->and($stored->reference_phone)->toBe('081234567890');
});

it('renders Step 1/2 HCI real-time validation helpers and removes duplicate company_address in Step 4 view', function () {
    ApplicantFamily::create([
        'applicant_id' => $this->applicant->id,
        'relationship' => 'father',
        'family_type' => 'biological',
        'name' => 'Ahmad',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1965-05-10',
        'education' => 'S1',
        'phone_number' => '081234567890',
        'work' => 'Wiraswasta',
        'status' => 'alive',
    ]);

    ApplicantEducation::create([
        'applicant_id' => $this->applicant->id,
        'degree_level' => 'S1',
        'institution_name' => 'Universitas Indonesia',
        'faculty' => 'Teknik',
        'major' => 'Teknik Industri',
        'state' => 'DKI JAKARTA',
        'gpa' => 3.50,
        'entry_year' => 2018,
        'graduation_year' => 2022,
    ]);

    $response = $this->actingAs($this->user)
        ->get(route('biodata.workExperience.create'))
        ->assertOk()
        ->assertSee('work-phone-input', false)
        ->assertSee('setFieldStatus', false)
        ->assertSee('validateWorkPhone', false)
        ->assertSee('hciIconOk', false)
        ->assertSee('hciIconErr', false);

    $html = $response->getContent();
    expect(substr_count($html, 'id="previous_sosro_company_address"'))->toBe(1);
});
