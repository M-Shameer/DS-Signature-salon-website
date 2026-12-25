<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    // Wrong logins allowed per email + IP before a one-minute lockout.
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            // Never log the password; only the email that was tried.
            $activityLogger->log(
                'admin_login_locked',
                null,
                'Admin login locked after too many attempts for '.Str::limit($credentials['email'], 100).'.'
            );

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ])->status(429);
        }

        $user = User::where('email', $credentials['email'])
            ->where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if (
            ! $user ||
            ! Hash::check($credentials['password'], $user->password)
        ) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            $activityLogger->log(
                'admin_login_failed',
                null,
                'Failed admin login for '.Str::limit($credentials['email'], 100).'.'
            );

            throw ValidationException::withMessages([
                'email' => 'The provided login details are incorrect.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, false);

        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now(),
        ]);

        $activityLogger->log(
            'admin_login',
            $user,
            'Administrator logged in.'
        );

        return redirect()->route('admin.dashboard');
    }

    public function logout(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $user = Auth::user();

        if ($user) {
            $activityLogger->log(
                'admin_logout',
                $user,
                'Administrator logged out.'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function throttleKey(Request $request): string
    {
        return 'admin-login|'.Str::lower((string) $request->input('email')).'|'.$request->ip();
    }
}
