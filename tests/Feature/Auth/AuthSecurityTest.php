<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.turnstile.secret_key' => null]);
    RateLimiter::clear('login:pelamar@example.com|127.0.0.1');
    RateLimiter::clear('admin-login:admin-rate@example.com|127.0.0.1');
});

it('throttles applicant login after 5 failed attempts for the same email and IP', function () {
    User::factory()->create([
        'email' => 'pelamar@example.com',
        'password' => 'correct-password',
        'role' => 'user',
        'is_active' => true,
        'email_verified_at' => now(),
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('guest.login.post'), [
            'email' => 'pelamar@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHas('error', 'Email atau password yang Anda masukkan salah.');
    }

    $this->post(route('guest.login.post'), [
        'email' => 'pelamar@example.com',
        'password' => 'correct-password',
    ])->assertRedirect()
        ->assertSessionHas('error', fn (string $msg): bool => str_contains($msg, 'Terlalu banyak percobaan masuk.'));

    $this->assertGuest();
});

it('throttles admin login after 5 failed attempts for the same email and IP', function () {
    $admin = Admin::factory()->create([
        'role' => 'admin',
        'is_active' => true,
    ]);
    $admin->user->update([
        'email' => 'admin-rate@example.com',
        'password' => 'correct-password',
        'role' => 'admin',
        'is_active' => true,
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->post(route('admin.login.post'), [
            'email' => 'admin-rate@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHas('error', 'Email atau password yang Anda masukkan salah.');
    }

    $this->post(route('admin.login.post'), [
        'email' => 'admin-rate@example.com',
        'password' => 'correct-password',
    ])->assertRedirect()
        ->assertSessionHas('error', fn (string $msg): bool => str_contains($msg, 'Terlalu banyak percobaan masuk.'));

    $this->assertGuest();
});

it('throttles registration requests after 5 attempts per minute', function () {
    for ($i = 1; $i <= 5; $i++) {
        $this->post(route('guest.register.post'), [
            'email' => "invalid-email-{$i}",
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertStatus(302);
    }

    $this->post(route('guest.register.post'), [
        'email' => 'baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertStatus(429);
});

it('returns 404 for removed temporary feedback endpoints', function () {
    $this->get('/feedback')->assertNotFound();
    $this->post('/feedback', ['notes' => 'Test feedback'])->assertNotFound();
});

it('requires registration password to contain both letters and numbers', function () {
    $this->post(route('guest.register.post'), [
        'email' => 'hurufsaja@example.com',
        'password' => 'passwordaja',
        'password_confirmation' => 'passwordaja',
    ])->assertSessionHasErrors('password');

    $this->post(route('guest.register.post'), [
        'email' => 'angkasaja@example.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ])->assertSessionHasErrors('password');

    $this->post(route('guest.register.post'), [
        'email' => 'kombinasi@example.com',
        'password' => 'sosro2026',
        'password_confirmation' => 'sosro2026',
    ])->assertSessionHasNoErrors()
        ->assertRedirect(route('verification.notice'));
});
