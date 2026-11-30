<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerificationController extends Controller
{
    /**
     * Show the notice asking the user to verify their email address.
     */
    public function notice(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('applicant.dashboard')
            : view('guest.verify-email');
    }

    /**
     * Mark the user's email address as verified (mendukung lintas perangkat / browser).
     */
    public function verify(Request $request, string $id, string $hash): RedirectResponse|Response
    {
        $user = Auth::check() && (int) Auth::id() === (int) $id
            ? $request->user()
            : User::findOrFail($id);

        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $hash)) {
            return response()->view('guest.verify-email-invalid', ['isExpired' => false], 403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        if (Auth::check() && (int) Auth::id() === (int) $user->id) {
            return redirect()->route('applicant.dashboard')->with('success', 'Email berhasil diverifikasi.');
        }

        if (Auth::check()) {
            return redirect()->route('guest.index')->with('success', 'Email untuk akun '.$user->email.' berhasil diverifikasi.');
        }

        return redirect()->route('guest.login')->with('success', 'Email berhasil diverifikasi! Silakan masuk untuk melanjutkan.');
    }

    /**
     * Resend the verification email.
     */
    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('applicant.dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return redirect()->route('verification.notice')->with('success', 'Link verifikasi baru telah dikirim ke email Anda.');
    }
}
