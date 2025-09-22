<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'password' => 'nullable|confirmed|min:8',
        ];
        $request->validate($rules);

        $user->name = $request->name;

        if ($request->email !== $user->email) {
            $user->email = $request->email;
            $user->email_verified_at = null; // trigger verifikasi ulang
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('status','Profil diperbarui. Silakan verifikasi email bila berubah.');
    }
}
