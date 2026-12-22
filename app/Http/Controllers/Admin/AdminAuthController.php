<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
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

        $user = User::where('email', $credentials['email'])
            ->where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'email' => 'The provided login details are incorrect.',
            ]);
        }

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
}
