<x-app-layout>
  @section('breadcrumb') <span>Profile & Security</span> @endsection

  <div class="grid md:grid-cols-2 gap-6">
    <form method="POST" action="{{ route('profile.update') }}" class="p-4 border border-slate-200 rounded-2xl">
      @csrf @method('PUT')
      <h2 class="font-semibold mb-4">Profile</h2>
      <label class="block text-sm">Name</label>
      <input name="name" value="{{ old('name', auth()->user()->name) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
      <div class="mt-3">
        <label class="block text-sm">Email</label>
        <input name="email" type="email" value="{{ old('email', auth()->user()->email) }}" class="mt-1 w-full border rounded-lg px-3 py-2">
      </div>
      <div class="mt-3">
        <label class="block text-sm">New Password</label>
        <input name="password" type="password" class="mt-1 w-full border rounded-lg px-3 py-2">
        <input name="password_confirmation" type="password" placeholder="Confirm password" class="mt-2 w-full border rounded-lg px-3 py-2">
      </div>
      <button class="mt-4 px-4 py-2 rounded-lg bg-indigo-600 text-white">Save profile</button>
    </form>

    <div class="p-4 border border-slate-200 rounded-2xl">
      <h2 class="font-semibold mb-4">Security</h2>

      {{-- MFA State --}}
      @php $mfaOn = (bool) auth()->user()->mfa_secret; @endphp
      <div class="p-3 rounded-lg border {{ $mfaOn ? 'border-green-200 bg-green-50' : 'border-slate-200 bg-slate-50' }}">
        <div class="flex items-center justify-between">
          <div>
            <div class="font-medium">Two-Factor Authentication</div>
            <div class="text-sm text-slate-600">{{ $mfaOn ? 'Enabled' : 'Disabled' }}</div>
          </div>
          @if(!$mfaOn)
            <a href="{{ route('mfa.setup.show') }}" class="px-3 py-2 rounded-lg bg-indigo-600 text-white">Enable MFA</a>
          @else
            <form method="POST" action="{{ route('mfa.disable') }}"
                  onsubmit="return confirm('Disable MFA?')">@csrf @method('DELETE')
              <button class="px-3 py-2 rounded-lg border">Disable</button>
            </form>
          @endif
        </div>
        <p class="text-xs text-slate-500 mt-2">When enabled, you’ll be asked for an OTP after signing in.</p>
      </div>

      @if(!$mfaOn)
        {{-- Setup screen: reuse our mfa-setup view as a separate page --}}
        <div class="mt-4 text-sm text-slate-600">
          After tapping <b>Enable MFA</b>, you’ll see a QR code to scan with Google Authenticator, then enter the 6-digit OTP to activate.
        </div>
      @else
        <div class="mt-4 text-sm text-slate-600">
          Keep your <b>recovery codes</b> safe. If you need new ones, disable then enable MFA again.
        </div>
      @endif
    </div>
  </div>
</x-app-layout>
