<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns Indonesian validation messages instead of raw keys or English on login', function () {
    $response = $this->post(route('guest.login.post'), [
        'email' => 'not-an-email',
        'password' => '',
    ]);

    $response->assertSessionHasErrors([
        'email' => 'Format alamat email tidak valid.',
        'password' => 'Password wajib diisi.',
    ]);
});

it('falls back to Indonesian lang/id/validation.php for FormRequests without custom messages', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'is_active' => true,
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->post(route('applications.store'), [
        'job_id' => '',
    ]);

    $response->assertSessionHasErrors([
        'job_id' => 'Lowongan pekerjaan wajib diisi.',
    ]);
});

it('returns Indonesian validation messages for emergency contact address, state, and city', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'is_active' => true,
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->post(route('biodata.store'), []);

    $response->assertSessionHasErrors([
        'emergency_contact_address' => 'Alamat kontak darurat wajib diisi.',
        'emergency_contact_state' => 'Provinsi kontak darurat wajib diisi.',
        'emergency_contact_city' => 'Kota/kabupaten kontak darurat wajib diisi.',
    ]);
});
