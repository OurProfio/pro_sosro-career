<?php

use App\Models\Applicant;
use App\Models\Application;
use App\Models\Division;
use App\Models\User;
use App\Services\HrisTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('renders indonesian provinces and Lainnya / Luar Negeri select options for emergency contact state on create and edit forms', function () {
    $user = User::factory()->create(['role' => 'user']);
    $applicant = Applicant::factory()->create([
        'user_id' => $user->id,
        'emergency_contact_state' => 'SINGAPURA',
    ]);

    $this->actingAs($user)
        ->get(route('biodata.create'))
        ->assertOk()
        ->assertSee('<select id="emergency_contact_state" name="emergency_contact_state"', false)
        ->assertSee('value="DKI JAKARTA"', false)
        ->assertSee('value="JAWA BARAT"', false)
        ->assertSee('value="PAPUA PEGUNUNGAN"', false)
        ->assertSee('value="LAINNYA / LUAR NEGERI"', false)
        ->assertSee('Lainnya / Luar Negeri')
        ->assertDontSee('<option value="LUAR NEGERI"', false);

    $this->actingAs($user)
        ->get(route('biodata.edit', $applicant))
        ->assertOk()
        ->assertSee('<select id="emergency_contact_state" name="emergency_contact_state"', false)
        ->assertSee('value="DKI JAKARTA"', false)
        ->assertSee('value="LAINNYA / LUAR NEGERI"', false)
        ->assertSee('<option value="SINGAPURA" selected>SINGAPURA</option>', false);
});

it('saves Lainnya / Luar Negeri emergency contact state directly and transfers it to HRIS', function () {
    $user = User::factory()->create(['role' => 'user']);
    $applicant = Applicant::factory()->create([
        'user_id' => $user->id,
        'gender' => 'l',
    ]);

    DB::table('treligion')->insertOrIgnore([
        'RELIGION_ID' => 'Islam',
        'RELIGION_NAME_ID' => 'Islam',
        'RELIGION_NAME_EN' => 'Moslem',
    ]);

    DB::table('thrm_family_connection')->insertOrIgnore([
        'RELATIONSHIP_ID' => 6,
        'RELATIONSHIP_CODE' => 'SIBLING',
        'FAMILY_RELATIONSHIP_ID' => 'Saudara Kandung',
        'FAMILY_RELATIONSHIP_EN' => 'Sibling',
    ]);

    $division = Division::firstOrCreate(['name' => 'Human Resources']);

    $response = $this->actingAs($user)->put(route('biodata.update', $applicant), [
        'nik' => '3171012345670099',
        'name' => 'Andi Wijaya',
        'address_ktp' => 'Jl. Merdeka No. 1',
        'address_domisili' => 'Jl. Merdeka No. 1',
        'gender' => 'l',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1998-05-10',
        'height' => 172,
        'weight' => 65,
        'blood_type' => 'O',
        'phone_number' => '081234567891',
        'religion' => 'Islam',
        'is_smoker' => 'n',
        'has_tattoo' => 'n',
        'marital_status' => 'single',
        'emergency_contact_name' => 'Siti Aminah',
        'emergency_contact_relationship' => '6',
        'emergency_contact_phone' => '081234567890',
        'emergency_contact_address' => 'Orchard Road No. 10',
        'emergency_contact_state' => 'LAINNYA / LUAR NEGERI',
        'emergency_contact_city' => 'LUAR NEGERI',
        'salary_expectation' => '8000000',
        'ready_to_relocate' => 1,
        'ready_to_travel' => 1,
        'job_source' => 'LinkedIn',
        'division_preferences' => [$division->id],
    ]);

    $response->assertSessionHasNoErrors();

    $applicant->refresh();
    expect($applicant->emergency_contact_state)->toBe('LAINNYA / LUAR NEGERI');

    $application = Application::factory()->create([
        'applicant_id' => $applicant->id,
        'status' => 'accepted',
    ]);

    $personalData = (new HrisTransferService)->transferAcceptedApplicant($application);

    expect($personalData->EMERGENCY_CONTACT_STATE)->toBe('LAINNYA / LUAR NEGERI');
});
