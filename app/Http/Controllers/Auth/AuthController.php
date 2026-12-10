<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Rules\Turnstile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;

    private const LOGIN_DECAY_SECONDS = 60;

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'cf-turnstile-response' => [new Turnstile],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = $this->loginThrottleKey('login', $credentials['email'], $request);
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->with('error', "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.")
                ->withInput($request->only('email'));
        }

        $credentials = Arr::except($credentials, 'cf-turnstile-response');

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role !== 'user') {
                RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akun ini terdaftar sebagai Admin. Silakan masuk melalui halaman login Admin.')->withInput($request->only('email'));
            }

            if (! auth()->user()->is_active) {
                RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akun Anda telah dinonaktifkan. Silakan hubungi pihak administrator.')->withInput($request->only('email'));
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $user = auth()->user();
            $this->recordLogin($user, $request);

            if (! $user->hasVerifiedEmail()) {
                $intended = $request->session()->get('url.intended');
                if ($intended && str_contains($intended, 'email/verify/')) {
                    return redirect()->intended();
                }

                $user->sendEmailVerificationNotification();

                return redirect()->route('verification.notice')->with('success', 'Link verifikasi telah dikirim ke email Anda. Silakan verifikasi email Anda terlebih dahulu.');
            }

            return redirect()->intended(route('applicant.dashboard'));
        }

        RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);

        return back()->with('error', 'Email atau password yang Anda masukkan salah.')->withInput($request->only('email'));
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'cf-turnstile-response' => [new Turnstile],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $throttleKey = $this->loginThrottleKey('admin-login', $credentials['email'], $request);
        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->with('error', "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.")
                ->withInput($request->only('email'));
        }

        $credentials = Arr::except($credentials, 'cf-turnstile-response');

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role !== 'admin') {
                RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akun ini bukan akun Admin. Silakan masuk melalui halaman login Pelamar.')->withInput($request->only('email'));
            }

            if (! auth()->user()->is_active || (auth()->user()->admin && ! auth()->user()->admin->is_active)) {
                RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akun Admin Anda telah dinonaktifkan. Silakan hubungi Superadmin.')->withInput($request->only('email'));
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            $this->recordLogin(auth()->user(), $request);

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, self::LOGIN_DECAY_SECONDS);

        return back()->with('error', 'Email atau password yang Anda masukkan salah.')->withInput($request->only('email'));
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'email' => $request->email,
            'password' => $request->password,
        ])->refresh();

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();
        $this->recordLogin($user, $request);

        return redirect()->route('verification.notice')->with('success', 'Pendaftaran berhasil. Silakan cek email Anda untuk verifikasi akun.');
    }

    public function logout(Request $request)
    {
        $isAdmin = auth()->check() && auth()->user()->role === 'admin';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($isAdmin ? 'admin.login' : 'guest.login');
    }

    private function loginThrottleKey(string $scope, string $email, Request $request): string
    {
        return $scope.':'.Str::transliterate(Str::lower($email).'|'.$request->ip());
    }

    private function recordLogin(User $user, Request $request): void
    {
        $now = now();
        $ipAddress = $request->ip();

        $user->forceFill([
            'last_login_ip' => $ipAddress,
            'last_login_at' => $now,
        ])->save();

        $user->loginLogs()->create([
            'ip_address' => $ipAddress,
            'user_agent' => $request->userAgent(),
            'logged_in_at' => $now,
        ]);
    }
}
