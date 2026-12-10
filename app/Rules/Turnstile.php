<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Translation\PotentiallyTranslatedString;
use Throwable;

class Turnstile implements ValidationRule
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * Indicates whether the rule should be implicit.
     *
     * @var bool
     */
    public $implicit = true;

    /**
     * Verifikasi token Turnstile ke Cloudflare.
     * Wajib aktif di production (fail-closed); hanya dilewati di local/testing bila secret key belum diisi.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.turnstile.secret_key');

        if (blank($secret)) {
            if (app()->isProduction()) {
                $fail('Konfigurasi keamanan belum siap. Silakan hubungi administrator.');
            }

            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Verifikasi keamanan wajib diselesaikan.');

            return;
        }

        try {
            $passed = Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
                'secret' => $secret,
                'response' => $value,
                'remoteip' => request()->ip(),
            ])->json('success') === true;
        } catch (Throwable) {
            $passed = false;
        }

        if (! $passed) {
            $fail('Verifikasi keamanan gagal. Silakan coba lagi.');
        }
    }
}
