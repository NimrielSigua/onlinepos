<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(string $role = 'user'): RedirectResponse
    {
        if (! in_array($role, ['user', 'admin'], true)) {
            $role = 'user';
        }

        session(['google_auth_role' => $role]);

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();
        $intendedRole = session()->pull('google_auth_role', 'user');

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        } else {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => Hash::make(Str::random(32)),
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ]);
        }

        if ($intendedRole === 'admin' && ! $user->isAdmin()) {
            return redirect()->route('admin.login')
                ->withErrors(['email' => 'This Google account is not registered as an admin.']);
        }

        Auth::login($user, remember: true);

        return redirect()->intended(
            $user->isAdmin() ? route('admin.dashboard', absolute: false) : route('dashboard', absolute: false)
        );
    }
}
