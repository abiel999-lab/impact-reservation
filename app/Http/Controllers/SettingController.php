<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function editBusiness()
    {
        $setting   = Setting::first();
        $timezones = \DateTimeZone::listIdentifiers();

        return view('settings.business', compact('setting', 'timezones'));
    }

    public function updateBusiness(Request $request)
    {
        $request->validate([
            'business_name' => ['required','string','max:255'],
            'logo'          => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'address'       => ['nullable','string','max:255'],
            'timezone'      => ['required','string'],
        ]);

        $user = $request->user();
        $user->business_name = $request->business_name;

        if ($request->hasFile('logo')) {
            // hapus lama kalau ada
            if ($user->logo_path) {
                Storage::disk('public')->delete($user->logo_path);
            }
            // simpan baru -> menghasilkan "logos/xxxx.png" (tanpa "public/")
            $user->logo_path = $request->file('logo')->store('logos', 'public');
        }

        $user->save();

        // simpan address/timezone sesuai skema kamu (optional)
        // ...

        return back()->with('status', 'Business settings updated.');
    }

    public function editPayment()
    {
        $setting = Setting::first();
        return view('settings.payment', compact('setting'));
    }

    public function updatePayment(Request $request)
    {
        $request->validate([
            'qris' => ['nullable','image','max:4096'],
        ]);

        $setting = Setting::first() ?? new Setting();

        if ($request->hasFile('qris')) {
            $path = $request->file('qris')->store('qris', 'public');
            $setting->qris_static_image_path = $path;
        }

        // simpan mode bila mau (opsional)
        $setting->qris_mode = config('payment.qris_mode'); // ikut env
        $setting->save();

        return back()->with('status','Payment settings updated.');
    }
}
