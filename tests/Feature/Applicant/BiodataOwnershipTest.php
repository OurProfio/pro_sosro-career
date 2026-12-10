<?php

use App\Models\Applicant;
use App\Models\ApplicantFamily;
use App\Models\Division;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'user']);
    $this->applicant = Applicant::factory()->create(['user_id' => $this->user->id]);

    $this->victimUser = User::factory()->create(['role' => 'user']);
    $this->victim = Applicant::factory()->create([
        'user_id' => $this->victimUser->id,
        'email' => $this->victimUser->email,
        'marital_status' => 'married',
    ]);
    ApplicantFamily::create([
        'applicant_id' => $this->victim->id,
        'family_type' => 'nuclear',
        'relationship' => 'spouse',
        'name' => 'Pasangan Korban',
        'gender' => 'p',
        'place_of_birth' => 'Jakarta',
        'date_of_birth' => '1995-01-01',
        'education' => 'S1',
        'phone_number' => '0',
        'work' => 'Karyawan',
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
    $this->division = Division::firstOrCreate(['name' => 'Human Resources']);
});

function validBiodataPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Penyerang',
        'email' => 'penyerang@example.com',
        'nik' => '3171012345670099',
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
        'emergency_contact_address' => 'Jl. Kontak 10',
        'emergency_contact_state' => 'DKI JAKARTA',
        'emergency_contact_city' => 'JAKARTA',
        'salary_expectation' => '8000000',
        'ready_to_relocate' => 1,
        'ready_to_travel' => 1,
        'job_source' => 'LinkedIn',
    ], $overrides);
}

it('forbids editing another applicant biodata and renders no data', function () {
    $this->actingAs($this->user)
        ->get(route('biodata.edit', $this->victim))
        ->assertForbidden()
        ->assertDontSee($this->victim->nik)
        ->assertDontSee($this->victim->name);
});

it('forbids updating another applicant biodata and changes nothing', function () {
    $originalApplicant = $this->victim->fresh()->getAttributes();
    $originalEmail = $this->victimUser->email;

    $this->actingAs($this->user)
        ->put(route('biodata.update', $this->victim), validBiodataPayload([
            'division_preferences' => [$this->division->id],
        ]))
        ->assertForbidden();

    expect($this->victim->fresh()->getAttributes())->toBe($originalApplicant)
        ->and($this->victimUser->fresh()->email)->toBe($originalEmail)
        ->and($this->victim->families()->count())->toBe(1);
});

it('still lets an applicant edit and update their own biodata while keeping account email locked', function () {
    $originalEmail = $this->user->email;

    $this->actingAs($this->user)
        ->get(route('biodata.edit', $this->applicant))
        ->assertOk();

    $this->actingAs($this->user)
        ->put(route('biodata.update', $this->applicant), validBiodataPayload([
            'email' => $this->victimUser->email,
            'division_preferences' => [$this->division->id],
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($this->applicant->fresh()->name)->toBe('PENYERANG')
        ->and($this->applicant->fresh()->email)->toBe($originalEmail)
        ->and($this->user->fresh()->email)->toBe($originalEmail);
});

it('locks biodata email to the authenticated account on store even if another user email is submitted', function () {
    $newUser = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'admin']);

    $this->actingAs($newUser)
        ->post(route('biodata.store'), validBiodataPayload([
            'email' => $otherUser->email,
            'nik' => '3171012345670088',
            'division_preferences' => [$this->division->id],
            'photo' => UploadedFile::fake()->image('pas-foto.jpg'),
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('biodata.family.create'));

    expect($newUser->fresh()->email)->toBe($newUser->email)
        ->and($newUser->fresh()->applicant?->email)->toBe($newUser->email);
});

it('prevents creating a duplicate applicant profile when user already has biodata', function () {
    $this->actingAs($this->user)
        ->post(route('biodata.store'), validBiodataPayload([
            'nik' => '3171012345670077',
            'division_preferences' => [$this->division->id],
            'photo' => UploadedFile::fake()->image('pas-foto.jpg'),
        ]))
        ->assertRedirect(route('biodata.index'))
        ->assertSessionHas('warning');

    expect(Applicant::where('user_id', $this->user->id)->count())->toBe(1);
});
