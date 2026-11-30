<?php

use App\Models\Applicant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['role' => 'user']);
    Applicant::factory()->create(['user_id' => $this->user->id, 'marital_status' => 'single']);
});

it('shows readable indonesian messages for missing parent fields', function () {
    $payload = [
        'families' => [
            'father' => ['relationship' => 'father', 'family_type' => 'biological'],
            'mother' => ['relationship' => 'mother', 'family_type' => 'biological'],
        ],
    ];

    $response = $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload);

    $response->assertRedirect(route('biodata.family.create'));
    $response->assertSessionHasErrors([
        'families.father.education' => 'pendidikan terakhir ayah wajib diisi.',
        'families.mother.name' => 'nama lengkap ibu wajib diisi.',
    ]);
});

it('labels sibling errors with their position and uses character limit wording', function () {
    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'alive', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '1960-01-01',
                'education' => 'SMA/SMK', 'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'place_of_birth' => 'Bandung', 'date_of_birth' => '1965-01-01',
                'education' => 'SMA/SMK', 'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'siblings' => [
                ['name' => str_repeat('a', 300), 'relationship' => 'sibling', 'family_type' => 'biological'],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.siblings.0.name' => 'nama lengkap saudara kandung ke-1 tidak boleh lebih dari 255 karakter.',
            'families.siblings.0.education' => 'pendidikan terakhir saudara kandung ke-1 wajib diisi.',
        ]);
});

it('rejects adult family members younger than 17 years old', function () {
    $this->user->applicant->update(['marital_status' => 'married']);
    $tooYoung = now()->subYears(16)->format('Y-m-d');

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'alive', 'place_of_birth' => 'Jakarta', 'date_of_birth' => $tooYoung,
                'education' => 'SMA/SMK', 'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'place_of_birth' => 'Bandung', 'date_of_birth' => now()->format('Y-m-d'),
                'education' => 'SMA/SMK', 'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'place_of_birth' => 'Surabaya', 'date_of_birth' => now()->addDay()->format('Y-m-d'),
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567890',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'father_in_law' => [
                'date_of_birth' => $tooYoung,
            ],
            'mother_in_law' => [
                'date_of_birth' => now()->format('Y-m-d'),
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.father.date_of_birth' => 'tanggal lahir ayah minimal harus 17 tahun sebelum hari ini.',
            'families.mother.date_of_birth' => 'tanggal lahir ibu minimal harus 17 tahun sebelum hari ini.',
            'families.spouse.date_of_birth' => 'tanggal lahir pasangan minimal harus 17 tahun sebelum hari ini.',
            'families.father_in_law.date_of_birth' => 'tanggal lahir ayah mertua minimal harus 17 tahun sebelum hari ini.',
            'families.mother_in_law.date_of_birth' => 'tanggal lahir ibu mertua minimal harus 17 tahun sebelum hari ini.',
        ]);
});

it('rejects today or future birth dates for siblings and children while allowing minors', function () {
    $this->user->applicant->update(['marital_status' => 'married']);

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'alive', 'place_of_birth' => 'Jakarta', 'date_of_birth' => now()->subYears(50)->format('Y-m-d'),
                'education' => 'SMA/SMK', 'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'place_of_birth' => 'Bandung', 'date_of_birth' => now()->subYears(48)->format('Y-m-d'),
                'education' => 'SMA/SMK', 'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'place_of_birth' => 'Surabaya', 'date_of_birth' => now()->subYears(25)->format('Y-m-d'),
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567890',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'siblings' => [
                [
                    'name' => 'Adik', 'place_of_birth' => 'Jakarta', 'date_of_birth' => now()->format('Y-m-d'),
                    'education' => 'SD', 'work' => 'Pelajar', 'phone_number' => null,
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
                [
                    'name' => 'Adik Kecil', 'place_of_birth' => 'Jakarta', 'date_of_birth' => now()->subYears(10)->format('Y-m-d'),
                    'education' => 'SD', 'work' => 'Pelajar', 'phone_number' => null,
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
            ],
            'children' => [
                [
                    'name' => 'Anak Masa Depan', 'place_of_birth' => 'Jakarta', 'date_of_birth' => now()->addDay()->format('Y-m-d'),
                    'education' => 'Belum Sekolah', 'work' => 'Belum Bekerja', 'phone_number' => null,
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
                [
                    'name' => 'Anak Balita', 'place_of_birth' => 'Jakarta', 'date_of_birth' => now()->subYears(3)->format('Y-m-d'),
                    'education' => 'Belum Sekolah', 'work' => 'Belum Bekerja', 'phone_number' => null,
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.siblings.0.date_of_birth' => 'tanggal lahir saudara kandung ke-1 harus sebelum hari ini.',
            'families.children.0.date_of_birth' => 'tanggal lahir anak ke-1 harus sebelum hari ini.',
        ])
        ->assertSessionDoesntHaveErrors([
            'families.siblings.1.date_of_birth',
            'families.children.1.date_of_birth',
        ]);
});

it('enforces 10 to 15 digit phone validation on all family members just like personal data', function () {
    $this->user->applicant->update(['marital_status' => 'married']);

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'alive', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '1965-01-01',
                'education' => 'SMA', 'phone_number' => '08123',
                'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'place_of_birth' => 'Bandung', 'date_of_birth' => '1968-01-01',
                'education' => 'SMA', 'phone_number' => '08123456789012345',
                'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'place_of_birth' => 'Surabaya', 'date_of_birth' => '1995-01-01',
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'father_in_law' => [
                'phone_number' => '081234',
            ],
            'mother_in_law' => [
                'phone_number' => '081234567890',
            ],
            'siblings' => [
                [
                    'name' => 'Rina', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '2002-05-10',
                    'education' => 'SMA', 'work' => 'Mahasiswa', 'phone_number' => '08123',
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
            ],
            'children' => [
                [
                    'name' => 'Bima', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '2020-05-10',
                    'education' => 'TK', 'work' => 'Pelajar', 'phone_number' => '081',
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.father.phone_number',
            'families.mother.phone_number',
            'families.spouse.phone_number',
            'families.father_in_law.phone_number',
            'families.siblings.0.phone_number',
            'families.children.0.phone_number',
        ])
        ->assertSessionDoesntHaveErrors([
            'families.mother_in_law.phone_number',
        ]);
});

it('requires separate marital_status and alive/deceased status for every family member including siblings', function () {
    $this->user->applicant->update(['marital_status' => 'married']);

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'divorced', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '1965-01-01',
                'education' => 'SMA', 'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'place_of_birth' => 'Bandung', 'date_of_birth' => '1968-01-01',
                'education' => 'SMA', 'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'place_of_birth' => 'Surabaya', 'date_of_birth' => '1995-01-01',
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567890',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'siblings' => [
                [
                    'name' => 'Rina', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '2002-05-10',
                    'education' => 'SMA', 'work' => 'Mahasiswa',
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
            ],
            'children' => [
                [
                    'name' => 'Bima', 'place_of_birth' => 'Jakarta', 'date_of_birth' => '2020-05-10',
                    'education' => 'TK', 'work' => 'Pelajar',
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.father.status' => 'Pilihan kondisi ayah tidak valid.',
            'families.father.marital_status' => 'status pernikahan ayah wajib diisi.',
            'families.mother.status' => 'kondisi ibu wajib diisi.',
            'families.mother.marital_status' => 'status pernikahan ibu wajib diisi.',
            'families.spouse.status' => 'kondisi pasangan wajib diisi.',
            'families.spouse.marital_status' => 'status pernikahan pasangan wajib diisi.',
            'families.siblings.0.status' => 'kondisi saudara kandung ke-1 wajib diisi.',
            'families.siblings.0.marital_status' => 'status pernikahan saudara kandung ke-1 wajib diisi.',
            'families.children.0.status' => 'kondisi anak ke-1 wajib diisi.',
            'families.children.0.marital_status' => 'status pernikahan anak ke-1 wajib diisi.',
        ]);
});

it('saves marital_status and condition for every family member including siblings and parents-in-law', function () {
    $this->user->applicant->update(['marital_status' => 'married']);

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'deceased', 'marital_status' => 'widowed',
                'place_of_birth' => 'Jakarta', 'date_of_birth' => '1965-01-01',
                'education' => 'SMA', 'work' => 'Pensiunan', 'phone_number' => '081234567890',
                'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'marital_status' => 'widowed',
                'place_of_birth' => 'Bandung', 'date_of_birth' => '1968-01-01',
                'education' => 'SMA', 'work' => 'Ibu Rumah Tangga', 'phone_number' => '081234567891',
                'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'status' => 'alive', 'marital_status' => 'married',
                'place_of_birth' => 'Surabaya', 'date_of_birth' => '1995-01-01',
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567892',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'father_in_law' => [
                'name' => 'Hendra', 'status' => 'alive', 'marital_status' => 'divorced',
                'place_of_birth' => 'Solo', 'date_of_birth' => '1962-03-04',
                'education' => 'S1', 'work' => 'Wiraswasta', 'phone_number' => '081234567893',
                'relationship' => 'father_in_law', 'family_type' => 'nuclear', 'gender' => 'l',
            ],
            'mother_in_law' => [
                'name' => 'Dewi', 'status' => 'deceased', 'marital_status' => 'divorced',
                'place_of_birth' => 'Yogyakarta', 'date_of_birth' => '1964-06-07',
                'education' => 'SMA', 'work' => 'Ibu Rumah Tangga', 'phone_number' => '081234567894',
                'relationship' => 'mother_in_law', 'family_type' => 'nuclear', 'gender' => 'p',
            ],
            'siblings' => [
                [
                    'name' => 'Rina', 'gender' => 'p', 'status' => 'alive', 'marital_status' => 'single',
                    'place_of_birth' => 'Jakarta', 'date_of_birth' => '2002-05-10',
                    'education' => 'SMA', 'work' => 'Mahasiswa', 'phone_number' => '081234567895',
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
                [
                    'name' => 'Doni', 'gender' => 'l', 'status' => 'deceased', 'marital_status' => 'divorced',
                    'place_of_birth' => 'Jakarta', 'date_of_birth' => '1992-08-12',
                    'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567896',
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
            ],
            'children' => [
                [
                    'name' => 'Bima', 'gender' => 'l', 'status' => 'alive', 'marital_status' => 'single',
                    'place_of_birth' => 'Jakarta', 'date_of_birth' => '2020-05-10',
                    'education' => 'TK', 'work' => 'Pelajar', 'phone_number' => null,
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertRedirect(route('biodata.education.create'));

    $applicantId = $this->user->applicant->id;

    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'father', 'status' => 'deceased', 'marital_status' => 'widowed',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'mother', 'status' => 'alive', 'marital_status' => 'widowed',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'spouse', 'status' => 'alive', 'marital_status' => 'married',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'father_in_law', 'status' => 'alive', 'marital_status' => 'divorced',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'mother_in_law', 'status' => 'deceased', 'marital_status' => 'divorced',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'sibling', 'name' => 'RINA', 'status' => 'alive', 'marital_status' => 'single',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'sibling', 'name' => 'DONI', 'status' => 'deceased', 'marital_status' => 'divorced',
    ]);
    $this->assertDatabaseHas('applicant_families', [
        'applicant_id' => $applicantId, 'relationship' => 'child', 'name' => 'BIMA', 'status' => 'alive', 'marital_status' => 'single',
    ]);
});

it('rejects single marital_status for parents and parents-in-law while allowing it for others', function () {
    $this->user->applicant->update(['marital_status' => 'married']);

    $payload = [
        'families' => [
            'father' => [
                'name' => 'Budi', 'status' => 'alive', 'marital_status' => 'single',
                'place_of_birth' => 'Jakarta', 'date_of_birth' => '1965-01-01',
                'education' => 'SMA', 'relationship' => 'father', 'family_type' => 'biological',
            ],
            'mother' => [
                'name' => 'Siti', 'status' => 'alive', 'marital_status' => 'single',
                'place_of_birth' => 'Bandung', 'date_of_birth' => '1968-01-01',
                'education' => 'SMA', 'relationship' => 'mother', 'family_type' => 'biological',
            ],
            'spouse' => [
                'name' => 'Ani', 'status' => 'alive', 'marital_status' => 'single',
                'place_of_birth' => 'Surabaya', 'date_of_birth' => '1995-01-01',
                'education' => 'S1', 'work' => 'Karyawan', 'phone_number' => '081234567892',
                'relationship' => 'spouse', 'family_type' => 'nuclear',
            ],
            'father_in_law' => [
                'marital_status' => 'single',
            ],
            'mother_in_law' => [
                'marital_status' => 'single',
            ],
            'siblings' => [
                [
                    'name' => 'Rina', 'status' => 'alive', 'marital_status' => 'single',
                    'place_of_birth' => 'Jakarta', 'date_of_birth' => '2002-05-10',
                    'education' => 'SMA', 'work' => 'Mahasiswa',
                    'relationship' => 'sibling', 'family_type' => 'biological',
                ],
            ],
            'children' => [
                [
                    'name' => 'Bima', 'status' => 'alive', 'marital_status' => 'single',
                    'place_of_birth' => 'Jakarta', 'date_of_birth' => '2020-05-10',
                    'education' => 'TK', 'work' => 'Pelajar',
                    'relationship' => 'child', 'family_type' => 'nuclear',
                ],
            ],
        ],
    ];

    $this->actingAs($this->user)
        ->from(route('biodata.family.create'))
        ->post(route('biodata.family.store'), $payload)
        ->assertSessionHasErrors([
            'families.father.marital_status' => 'Pilihan status pernikahan ayah tidak valid.',
            'families.mother.marital_status' => 'Pilihan status pernikahan ibu tidak valid.',
            'families.father_in_law.marital_status' => 'Pilihan status pernikahan ayah mertua tidak valid.',
            'families.mother_in_law.marital_status' => 'Pilihan status pernikahan ibu mertua tidak valid.',
        ])
        ->assertSessionDoesntHaveErrors([
            'families.spouse.marital_status',
            'families.siblings.0.marital_status',
            'families.children.0.marital_status',
        ]);
});
