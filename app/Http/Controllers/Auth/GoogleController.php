<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $gUser = Socialite::driver('google')->user();

        $user = User::where('email', $gUser->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name' => $gUser->getName() ?? $gUser->getNickname() ?? 'User',
                'email' => $gUser->getEmail(),
                'email_verified_at' => now(),
                'password' => null,
                'provider' => 'google',
                'provider_id' => $gUser->getId(),
                'business_name' => 'My Business', // placeholder
                'remember_token' => Str::random(32),
            ]);
        }

        Auth::login($user, remember: true);

        if ($user->business_name === 'My Business') {
            return redirect()->route('settings.business.edit');
        }

        return redirect()->intended('/dashboard');
    }
}
