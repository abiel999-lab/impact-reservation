<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RobThree\Auth\TwoFactorAuth;   // <-- gunakan ini, bukan Pragmarx

class MfaController extends Controller
{
    // Halaman setup MFA (QR + secret)
    public function showSetup(Request $request)
    {
        $user = $request->user();

        $tfa    = new \RobThree\Auth\TwoFactorAuth('Impact Reservation');
        $secret = $user->mfa_secret ?: $tfa->createSecret(160);

        // otpauth URI (Google Authenticator)
        $issuer  = rawurlencode('Impact Reservation');
        $label   = rawurlencode($user->email);
        $otpauth = "otpauth://totp/{$issuer}:{$label}?secret={$secret}&issuer={$issuer}&algorithm=SHA1&digits=6&period=30";

        // QR pakai QuickChart (lebih jarang diblok daripada Google Charts)
        $qrUrl = 'https://quickchart.io/qr?text='.urlencode($otpauth).'&size=256&margin=1';

        return view('auth.mfa-setup', compact('qrUrl','secret','otpauth'));
    }


    // Aktifkan MFA setelah verifikasi kode
    public function enable(Request $request)
    {
        $data = $request->validate([
            'code'   => ['required','string'],
            'secret' => ['required','string'],
        ]);

        $tfa   = new TwoFactorAuth('Impact Reservation');
        $valid = $tfa->verifyCode($data['secret'], $data['code'], 1); // toleransi ±30s

        if (!$valid) {
            return back()->withErrors(['code' => 'Kode OTP salah atau kedaluwarsa.'])->withInput();
        }

        $u = $request->user();
        $u->mfa_secret  = $data['secret'];
        $u->mfa_enabled = true;
        $u->save();

        return redirect()->route('mfa.setup.show')->with('status','MFA enabled.');
    }

    // Nonaktifkan MFA
    public function disable(Request $request)
    {
        $u = $request->user();
        $u->mfa_enabled = false;
        $u->mfa_secret  = null;
        $u->save();

        $request->session()->forget('mfa_passed');
        return back()->with('status','MFA disabled.');
    }

    // Halaman challenge setelah login
    public function showChallenge(Request $request)
    {
        $u = $request->user();
        if (!$u?->mfa_enabled) return redirect()->route('dashboard');
        if ($request->session()->get('mfa_passed') === true) return redirect()->route('dashboard');

        return view('auth.mfa-challenge');
    }

    // Verifikasi challenge
    public function verifyChallenge(Request $request)
    {
        $data = $request->validate(['code' => ['required','string']]);

        $u = $request->user();
        if (!$u?->mfa_enabled || !$u->mfa_secret) {
            return redirect()->route('dashboard');
        }

        $tfa   = new TwoFactorAuth('Impact Reservation');
        $valid = $tfa->verifyCode($u->mfa_secret, $data['code'], 1);

        if (!$valid) {
            return back()->withErrors(['code' => 'Kode OTP salah atau kedaluwarsa.'])->withInput();
        }

        $request->session()->put('mfa_passed', true);
        return redirect()->intended(route('dashboard'));
    }
}
