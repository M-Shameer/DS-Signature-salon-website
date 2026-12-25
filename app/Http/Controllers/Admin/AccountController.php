<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function edit(Request $request)
    {
        return view('admin.account.edit', ['user' => $request->user()]);
    }

    public function update(Request $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $changingPassword = filled($data['password'] ?? null);

        if ($changingPassword) {
            $user->password = $data['password'];
        }

        $user->save();

        if ($changingPassword) {
            Auth::logoutOtherDevices($data['password']);
            $request->session()->regenerate();
        }

        $activityLogger->log(
            'admin_account_updated',
            $user,
            $changingPassword
                ? 'Administrator updated account details and password.'
                : 'Administrator updated account details.'
        );

        return redirect()->route('admin.account.edit')->with('success', 'Account updated.');
    }
}
