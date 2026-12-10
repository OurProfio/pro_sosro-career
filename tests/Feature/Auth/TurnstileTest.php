<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.turnstile.secret_key' => 'test-secret']);
});

function loginPayload(array $extra = []): array
{
    $user = User::factory()->create([
        'role' => 'user',
        'is_active' => true,
        'password' => 'password123',
        'email_verified_at' => now(),
    ]);

    return ['email' => $user->email, 'password' => 'password123', ...$extra];
}

it('rejects login without a turnstile token', function () {
    Http::fake();

    $this->post(route('guest.login.post'), loginPayload())
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->assertGuest();
    Http::assertNothingSent();
});

it('rejects login when cloudflare says the token is invalid', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    $this->post(route('guest.login.post'), loginPayload(['cf-turnstile-response' => 'bad']))
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->assertGuest();
});

it('accepts login when cloudflare verifies the token', function () {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $this->post(route('guest.login.post'), loginPayload(['cf-turnstile-response' => 'ok']))
        ->assertSessionHasNoErrors();

    $this->assertAuthenticated();
});

it('skips verification when no secret key is configured', function () {
    config(['services.turnstile.secret_key' => null]);
    Http::fake();

    $this->post(route('guest.login.post'), loginPayload())
        ->assertSessionHasNoErrors();

    Http::assertNothingSent();
});

it('fails closed in production when no secret key is configured', function () {
    config(['services.turnstile.secret_key' => null]);
    $this->app['env'] = 'production';
    Http::fake();

    $this->withSession(['_token' => 'test-token'])
        ->post(route('guest.login.post'), loginPayload(['_token' => 'test-token']))
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->assertGuest();
    Http::assertNothingSent();
});

it('requires the token on register, admin login, and contact forms', function () {
    Http::fake();

    $this->post(route('guest.register.post'), [
        'email' => 'baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors('cf-turnstile-response');

    $this->post(route('admin.login.post'), ['email' => 'a@example.com', 'password' => 'x'])
        ->assertSessionHasErrors('cf-turnstile-response');

    $this->post(route('guest.kontak.store'), ['name' => 'A', 'email' => 'a@example.com', 'region' => 'x', 'message' => 'hi'])
        ->assertSessionHasErrors('cf-turnstile-response');
});

it('renders the widget only when a site key is set', function () {
    config(['services.turnstile.site_key' => 'site-key']);
    $this->get(route('guest.login'))->assertSee('cf-turnstile', false)->assertSee('site-key', false);

    config(['services.turnstile.site_key' => null]);
    $this->get(route('guest.login'))->assertDontSee('cf-turnstile', false);
});
