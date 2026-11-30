<?php

use App\Models\Admin;
use App\Models\Division;
use App\Models\Job;
use App\Models\Office;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders all 15 region, 4 category, and division filter options on beranda and lowongan pages', function () {
    Division::create(['name' => 'Finance & Accounting']);
    Division::create(['name' => 'Supply Chain']);

    foreach ([route('guest.index'), route('guest.lowongan')] as $url) {
        $response = $this->get($url);

        $response->assertOk()
            ->assertSee('Semua Wilayah')
            ->assertSee('Semua Kategori')
            ->assertSee('Semua Bidang')
            ->assertSee('Finance &amp; Accounting', false)
            ->assertSee('Supply Chain');

        foreach (Job::REGIONS as $region) {
            $response->assertSee($region);
        }

        foreach (Job::CATEGORIES as $label) {
            $response->assertSee($label);
        }
    }
});

it('filters jobs accurately by region including city and office mappings without cross-region collision', function () {
    $officeMedan = Office::factory()->create(['name' => 'KPW Sumut NAD - Sumbar Kepri KP Medan', 'type' => 'KP']);
    $officeDeli = Office::factory()->create(['name' => 'Pabrik Deli Serdang', 'type' => 'Pabrik']);
    $officePadang = Office::factory()->create(['name' => 'KPW Sumut NAD - Sumbar Kepri KP Padang', 'type' => 'KP']);
    $officeJakarta = Office::factory()->create(['name' => 'Kantor Pusat', 'type' => 'HO']);
    $officeCibitung = Office::factory()->create(['name' => 'Pabrik Cibitung', 'type' => 'Pabrik']);

    $admin = Admin::factory()->create(['office_id' => $officeJakarta->id, 'role' => 'superadmin']);

    $baseJob = [
        'admin_id' => $admin->id,
        'category' => 'profesional',
        'occupation' => 'Sales & Distribution',
        'type' => 'Full-Time',
        'opening_date' => today(),
        'closing_date' => now()->addMonth(),
        'status' => 'aktif',
    ];

    Job::factory()->create($baseJob + [
        'office_id' => $officeMedan->id,
        'title' => 'Sales Executive Medan',
        'location' => 'Medan',
    ]);

    Job::factory()->create($baseJob + [
        'office_id' => $officeMedan->id,
        'title' => 'Supervisor Padang Sidempuan',
        'location' => 'Padang Sidempuan',
    ]);

    Job::factory()->create($baseJob + [
        'office_id' => $officeDeli->id,
        'title' => 'Operator Pabrik Deli',
        'location' => 'Pabrik Deli Serdang',
    ]);

    Job::factory()->create($baseJob + [
        'office_id' => $officePadang->id,
        'title' => 'Sales Executive Padang',
        'location' => 'Padang',
    ]);

    Job::factory()->create($baseJob + [
        'office_id' => $officeJakarta->id,
        'title' => 'IT Support Jakarta',
        'location' => 'Jakarta',
    ]);

    Job::factory()->create($baseJob + [
        'office_id' => $officeCibitung->id,
        'title' => 'QA Engineer Bekasi',
        'location' => 'Bekasi',
    ]);

    $this->get(route('guest.lowongan', ['location' => 'Sumatera Utara']))
        ->assertOk()
        ->assertSee('Sales Executive Medan')
        ->assertSee('Supervisor Padang Sidempuan')
        ->assertSee('Operator Pabrik Deli')
        ->assertDontSee('Sales Executive Padang')
        ->assertDontSee('IT Support Jakarta')
        ->assertDontSee('QA Engineer Bekasi');

    $this->get(route('guest.lowongan', ['location' => 'Sumatera Barat']))
        ->assertOk()
        ->assertSee('Sales Executive Padang')
        ->assertDontSee('Supervisor Padang Sidempuan')
        ->assertDontSee('Sales Executive Medan');

    $this->get(route('guest.lowongan', ['location' => 'Jakarta & Banten']))
        ->assertOk()
        ->assertSee('IT Support Jakarta')
        ->assertDontSee('QA Engineer Bekasi')
        ->assertDontSee('Sales Executive Medan');

    $this->get(route('guest.lowongan', ['location' => 'Jawa Barat']))
        ->assertOk()
        ->assertSee('QA Engineer Bekasi')
        ->assertDontSee('IT Support Jakarta');

    $this->get(route('guest.lowongan', ['location' => 'Papua']))
        ->assertOk()
        ->assertSee('Tidak ada lowongan ditemukan')
        ->assertSee('Atur Ulang Filter');
});
