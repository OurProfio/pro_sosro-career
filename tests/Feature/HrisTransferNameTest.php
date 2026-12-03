<?php

use App\Models\Admin;
use App\Models\Applicant;
use App\Models\ApplicantFamily;
use App\Models\ApplicantWorkExprience;
use App\Models\Application;
use App\Models\Hris\ThrmAppPersonalData;
use App\Models\Job;
use App\Models\User;
use App\Services\HrisTransferService;
use Database\Seeders\ThrmAyleenSeeder;
use Database\Seeders\ThrmMaritalStatusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('splits names into first, middle, and last according to standard conventions', function () {
    $service = new HrisTransferService;

    // 1 word
    expect($service->splitName('Suharto'))->toBe([
        'first' => 'Suharto',
        'middle' => null,
        'last' => null,
    ]);

    // 2 words
    expect($service->splitName('Budi Santoso'))->toBe([
        'first' => 'Budi',
        'middle' => null,
        'last' => 'Santoso',
    ]);

    // 3 words
    expect($service->splitName('Budi Eko Santoso'))->toBe([
        'first' => 'Budi',
        'middle' => 'Eko',
        'last' => 'Santoso',
    ]);

    // 4 words
    expect($service->splitName('Muhammad Rizky Pratama Putra'))->toBe([
        'first' => 'Muhammad',
        'middle' => 'Rizky Pratama',
        'last' => 'Putra',
    ]);

    // 5 words
    expect($service->splitName('Raden Mas Arya Sena Kusuma'))->toBe([
        'first' => 'Raden',
        'middle' => 'Mas Arya Sena',
        'last' => 'Kusuma',
    ]);

    // Multiple spaces
    expect($service->splitName('   Raden    Mas   Arya   Sena   Kusuma   '))->toBe([
        'first' => 'Raden',
        'middle' => 'Mas Arya Sena',
        'last' => 'Kusuma',
    ]);
});

it('stores first, middle, and last name in thrm_app_personal_data when applicant is transferred', function () {
    $applicant = Applicant::factory()->create([
        'name' => 'Raden Mas Arya Sena Kusuma',
        'gender' => 'L',
    ]);

    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'status' => 'accepted',
    ]);

    $service = new HrisTransferService;
    $personalData = $service->transferAcceptedApplicant($application);

    expect($personalData)->toBeInstanceOf(ThrmAppPersonalData::class)
        ->and($personalData->FIRST_NAME)->toBe('RADEN')
        ->and($personalData->MIDDLE_NAME)->toBe('MAS ARYA SENA')
        ->and($personalData->LAST_NAME)->toBe('KUSUMA');

    $this->assertDatabaseHas('thrm_app_personal_data', [
        'FIRST_NAME' => 'RADEN',
        'MIDDLE_NAME' => 'MAS ARYA SENA',
        'LAST_NAME' => 'KUSUMA',
    ]);
});

it('maps gender, alive status, work experience gross/netto, start salary, and request code to hris tables', function () {
    $applicant = Applicant::factory()->create([
        'name' => 'Siti Aminah',
        'gender' => 'P',
        'marital_status' => 'single',
    ]);

    ApplicantFamily::create([
        'applicant_id' => $applicant->id,
        'relationship' => 'father',
        'family_type' => 'biological',
        'name' => 'Ahmad',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1965-05-10',
        'education' => 'S1',
        'phone_number' => '081234567890',
        'work' => 'Wiraswasta',
        'gender' => 'l',
        'status' => 'deceased',
        'address' => 'Jl. Merdeka No. 1',
    ]);

    ApplicantFamily::create([
        'applicant_id' => $applicant->id,
        'relationship' => 'mother',
        'family_type' => 'biological',
        'name' => 'Rahmawati',
        'place_of_birth' => 'Bandung',
        'date_of_birth' => '1968-08-20',
        'education' => 'SMA',
        'phone_number' => '081234567891',
        'work' => 'Ibu Rumah Tangga',
        'gender' => 'p',
        'status' => 'alive',
        'address' => 'Jl. Merdeka No. 1',
    ]);

    DB::table('t_line_of_business')->insert([
        'LOB_ID' => 28,
        'LOB_NAME' => 'FMCG',
    ]);

    ApplicantWorkExprience::create([
        'applicant_id' => $applicant->id,
        'company_name' => 'PT Contoh Jaya',
        'position' => 'Staff Finance',
        'lob_id' => 28,
        'job_desc' => 'Mengelola laporan keuangan dan rekonsiliasi bulanan',
        'salary' => 7500000,
        'gross_netto' => 'Netto',
        'start_date' => '2022-01-01',
        'end_date' => '2024-01-01',
    ]);

    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'status' => 'accepted',
    ]);

    DB::table('thrm_position')->insert([
        'POSITION_ID' => 42036,
        'POSITION_NAME_EN' => 'RECRUITMENT STAFF',
    ]);

    DB::table('thrm_list_grade')->insert([
        'GRADE_ID' => 5,
        'GRADE_CODE' => 'ASTMEN',
        'GRADE_LABEL' => 'Assistant Manager',
    ]);

    $personalData = (new HrisTransferService)->transferAcceptedApplicant($application, [
        'request_code' => 'RCR20261117235',
        'position_id' => 42036,
        'grade_id' => 5,
    ]);

    expect($personalData->APPLICANT_ID)->toBe('APL'.now()->format('ym').'0000001')
        ->and($personalData->GENDER)->toBe(0)
        ->and($personalData->MARITAL_STATUS)->toBe(0)
        ->and($personalData->STATUSAPP)->toBe('A')
        ->and($personalData->COUNTRY1)->toBe('ID')
        ->and($personalData->COUNTRY2)->toBe('ID')
        ->and($personalData->NATIONALITY_ID)->toBe('ID')
        ->and($personalData->COMPANY_ID)->toBe(73)
        ->and($personalData->IS_INTERNAL)->toBe('N')
        ->and($personalData->CURRENCY_ID)->toBe('IDR')
        ->and($personalData->CREATEDBY)->toBe('SYSTEM')
        ->and($personalData->UPDATEDBY)->toBe('SYSTEM')
        ->and($personalData->CREATEDDATE)->not->toBeNull()
        ->and($personalData->UPDATEDDATE)->not->toBeNull()
        ->and($personalData->APPLIED_DATE)->not->toBeNull()
        ->and($personalData->MEDIUM_ID)->toBe(63)
        ->and($personalData->MEDIUM_CODE)->toBe('IWT')
        ->and($personalData->REQUEST_CODE)->toBe('RCR20261117235');

    $this->assertDatabaseHas('thrm_app_history', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'REQUEST_CODE' => 'RCR20261117235',
        'MEDIUM_ID' => 63,
        'MEDIUM_CODE' => 'IWT',
        'APPLIED_POSITION' => 42036,
        'APPLIED_GRADE' => null,
        'EXPECTED_POSITION' => 42036.00,
        'APPLIED_JOBTITLE' => 'ASTMEN',
        'EXPECTED_JOBTITLE' => 'ASTMEN',
        'CURRENT_SALARY' => 7500000.00,
        'CURRENCY_ID' => 'IDR',
        'PAYMENTTYPECODE' => 'MONTHLY',
        'COMPANY_ID' => 73,
        'CREATEDBY' => 'SYSTEM',
        'UPDATEDBY' => 'SYSTEM',
        'APPSTS' => 3,
        'COMPLETETEST' => 1,
    ]);

    $this->assertDatabaseHas('thrm_app_family', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'APPFAMILY_NAME' => 'AHMAD',
        'APPFAMILY_RELATIONSHIP_ID' => 1,
        'APPFAMILY_RELATIONSHIP2' => '',
        'APPFAMILY_LASTEDUCATION' => '7',
        'APPFAMILY_DEPENDENTSTS' => 0,
        'APPFAMILY_MARITAL_STATUS' => '1',
        'APPFAMILY_GENDER' => '1',
        'ALIVE_STATUS' => 0,
    ]);

    $this->assertDatabaseHas('thrm_app_family', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'APPFAMILY_NAME' => 'RAHMAWATI',
        'APPFAMILY_RELATIONSHIP_ID' => 2,
        'APPFAMILY_RELATIONSHIP2' => '',
        'APPFAMILY_LASTEDUCATION' => '4',
        'APPFAMILY_DEPENDENTSTS' => 0,
        'APPFAMILY_MARITAL_STATUS' => '1',
        'APPFAMILY_GENDER' => '0',
        'ALIVE_STATUS' => 1,
    ]);

    $this->assertDatabaseHas('thrm_app_job_exp', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'COMPANY_NAME' => 'PT CONTOH JAYA',
        'JOB_DESC' => 'MENGELOLA LAPORAN KEUANGAN DAN REKONSILIASI BULANAN',
        'START_SALARY' => 7500000,
        'LAST_SALARY' => 7500000,
        'TYPE_SALARY' => '6',
        'START_TYPE_SALARY' => '6',
        'GROSS_NETTO' => 'Netto',
        'LOB_ID' => 28,
        'LOB' => 'FMCG',
        'CURRENCY_ID' => 'IDR',
        'START_CURRENCY_ID' => 'IDR',
    ]);
});

it('seeds Ayleen sample data across all 5 related thrm_app tables idempotently', function () {
    $this->seed(ThrmAyleenSeeder::class);
    $this->seed(ThrmAyleenSeeder::class);

    $ayleen = ThrmAppPersonalData::with(['families', 'educations', 'jobExperiences', 'histories'])
        ->find(ThrmAyleenSeeder::APPLICANT_ID);

    expect($ayleen)->not->toBeNull()
        ->and($ayleen->FIRST_NAME)->toBe('AYLEEN')
        ->and($ayleen->families)->toHaveCount(2)
        ->and($ayleen->educations)->toHaveCount(1)
        ->and($ayleen->jobExperiences)->toHaveCount(1)
        ->and($ayleen->histories)->toHaveCount(1)
        ->and($ayleen->histories->first()->personalData->APPLICANT_ID)->toBe('APL20261112526');
});

it('never writes null for gender or marital status in personal data and family when transferring to HRIS', function () {
    $this->seed(ThrmMaritalStatusSeeder::class);

    $this->assertDatabaseHas('thrm_marital_status', ['TYPE_CODE' => 0, 'NAME_EN' => 'Single', 'NAME_ID' => 'Lajang']);
    $this->assertDatabaseHas('thrm_marital_status', ['TYPE_CODE' => 1, 'NAME_EN' => 'Married', 'NAME_ID' => 'Menikah']);
    $this->assertDatabaseHas('thrm_marital_status', ['TYPE_CODE' => 2, 'NAME_EN' => 'Widow', 'NAME_ID' => 'Duda']);
    $this->assertDatabaseHas('thrm_marital_status', ['TYPE_CODE' => 3, 'NAME_EN' => 'Widower', 'NAME_ID' => 'Janda']);
    $this->assertDatabaseHas('thrm_marital_status', ['TYPE_CODE' => 4, 'NAME_EN' => 'Divorce', 'NAME_ID' => 'Bercerai']);

    $user = User::factory()->create();
    $applicant = Applicant::factory()->create([
        'user_id' => $user->id,
        'name' => 'Budi Santoso',
        'gender' => 'l',
        'marital_status' => 'widow',
    ]);

    ApplicantFamily::create([
        'applicant_id' => $applicant->id,
        'relationship' => 'father',
        'name' => 'Hendra',
        'gender' => null,
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1965-01-01',
        'education' => 'S1',
        'phone_number' => '081234567890',
        'work' => 'Wiraswasta',
        'address' => 'Jakarta',
        'family_type' => 'biological',
        'marital_status' => 'widow',
        'status' => 'alive',
    ]);

    ApplicantFamily::create([
        'applicant_id' => $applicant->id,
        'relationship' => 'mother',
        'name' => 'Siti',
        'gender' => null,
        'place_of_birth' => 'Bandung',
        'date_of_birth' => '1968-01-01',
        'education' => 'SMA',
        'phone_number' => '081234567891',
        'work' => 'Ibu Rumah Tangga',
        'address' => 'Bandung',
        'family_type' => 'biological',
        'marital_status' => 'widower',
        'status' => 'alive',
    ]);

    ApplicantFamily::create([
        'applicant_id' => $applicant->id,
        'relationship' => 'sibling',
        'name' => 'Rina',
        'gender' => null,
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '2001-05-10',
        'education' => 'SMA',
        'phone_number' => '081234567892',
        'work' => 'Mahasiswa',
        'address' => 'Jakarta',
        'family_type' => 'biological',
        'marital_status' => null,
        'status' => 'alive',
    ]);

    $job = Job::factory()->create();
    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'job_id' => $job->id,
    ]);

    $personalData = (new HrisTransferService)->transferAcceptedApplicant($application);

    expect($personalData->GENDER)->toBe(1)
        ->and($personalData->MARITAL_STATUS)->toBe(2);

    $this->assertDatabaseHas('thrm_app_family', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'APPFAMILY_NAME' => 'HENDRA',
        'APPFAMILY_GENDER' => '1',
        'APPFAMILY_MARITAL_STATUS' => '2',
    ]);

    $this->assertDatabaseHas('thrm_app_family', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'APPFAMILY_NAME' => 'SITI',
        'APPFAMILY_GENDER' => '0',
        'APPFAMILY_MARITAL_STATUS' => '3',
    ]);

    $this->assertDatabaseHas('thrm_app_family', [
        'APPLICANT_ID' => $personalData->APPLICANT_ID,
        'APPFAMILY_NAME' => 'RINA',
        'APPFAMILY_GENDER' => '0',
        'APPFAMILY_MARITAL_STATUS' => '0',
    ]);
});

it('fills CONFIRMBY with admin name and CONFIRMDATE with current timestamp on transfer', function () {
    $this->travelTo(now()->setDate(2026, 12, 3)->setTime(10, 45, 0));

    $adminUser = User::factory()->create([
        'role' => 'admin',
    ]);
    Admin::factory()->create([
        'user_id' => $adminUser->id,
        'name' => 'Rina HRD Admin',
    ]);
    $this->actingAs($adminUser);

    $applicant = Applicant::factory()->create([
        'name' => 'Andi Wijaya',
        'gender' => 'l',
    ]);
    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'status' => 'accepted',
    ]);

    $personalData = (new HrisTransferService)->transferAcceptedApplicant($application);

    expect($personalData->CONFIRMBY)->toBe('Rina HRD Admin')
        ->and($personalData->USER_INPUT)->toBe('Rina HRD Admin')
        ->and((string) $personalData->CONFIRMDATE)->toBe('2026-12-03 10:45:00');
});

it('generates APPLICANT_ID with APL + yymm + 7-digit running number that increments across months and resets every year', function () {
    $service = new HrisTransferService;

    // November 2026 -> first applicant of 2026
    $this->travelTo(now()->setDate(2026, 11, 15)->setTime(9, 0, 0));
    $first = $service->transferAcceptedApplicant(
        Application::factory()->create(['applicant_id' => Applicant::factory()->create()->id])
    );

    // December 2026 -> continues running number in the same year
    $this->travelTo(now()->setDate(2026, 12, 3)->setTime(10, 0, 0));
    $second = $service->transferAcceptedApplicant(
        Application::factory()->create(['applicant_id' => Applicant::factory()->create()->id])
    );
    $third = $service->transferAcceptedApplicant(
        Application::factory()->create(['applicant_id' => Applicant::factory()->create()->id])
    );

    // January 2027 -> resets running number back to 0000001
    $this->travelTo(now()->setDate(2027, 1, 5)->setTime(8, 30, 0));
    $firstNextYear = $service->transferAcceptedApplicant(
        Application::factory()->create(['applicant_id' => Applicant::factory()->create()->id])
    );

    expect($first->APPLICANT_ID)->toBe('APL26110000001')
        ->and($second->APPLICANT_ID)->toBe('APL26120000002')
        ->and($third->APPLICANT_ID)->toBe('APL26120000003')
        ->and($firstNextYear->APPLICANT_ID)->toBe('APL27010000001');
});
