<x-app-layout>
  @section('breadcrumb') <span>Profile / MFA Setup</span> @endsection

  <div class="w-full max-w-5xl">
    @if(session('status'))
      <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-700 px-3 py-2 text-sm">
        {{ session('status') }}
      </div>
    @endif

    <h2 class="text-lg font-semibold mb-2">Setup MFA</h2>
    <p class="text-sm text-slate-600 mb-4">
      Scan QR di Google Authenticator lalu masukkan kode OTP untuk mengaktifkan MFA.
    </p>

    {{-- QR + detail --}}
    <div class="p-4 border rounded-2xl mb-4 grid md:grid-cols-[256px_1fr] gap-4 items-start">
      <img src="{{ $qrUrl }}" alt="MFA QR"
           class="w-64 h-64 bg-white rounded border object-contain"
           onerror="this.style.display='none';document.getElementById('qr-fallback').classList.remove('hidden')">

      <div class="space-y-3">
        <div class="text-xs sm:text-sm font-mono bg-slate-50 border rounded p-3 overflow-x-auto break-all">
          <div><span class="font-semibold">otpauth URL:</span> <span class="select-all">{{ $otpauth }}</span></div>
          <div class="mt-2"><span class="font-semibold">Secret:</span> <span class="select-all">{{ $secret }}</span></div>
        </div>

        <div class="hidden" id="qr-fallback">
          <div class="rounded border border-amber-200 bg-amber-50 text-amber-800 text-sm p-2">
            Gambar QR tidak bisa dimuat. <a href="{{ $qrUrl }}" target="_blank" class="underline">Buka QR</a> di tab baru,
            atau masukkan Secret secara manual di aplikasi Authenticator.
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button type="button"
                  class="px-3 py-2 rounded-lg border text-sm"
                  onclick="navigator.clipboard?.writeText('{{ $secret }}')">
            Copy Secret
          </button>
          <a href="{{ $qrUrl }}" target="_blank" class="px-3 py-2 rounded-lg border text-sm">Open QR</a>
        </div>
      </div>
    </div>

    {{-- Form aktivasi MFA --}}
    <form method="POST" action="{{ route('mfa.enable') }}" class="space-y-3">
      @csrf
      <input type="hidden" name="secret" value="{{ $secret }}">
      <div>
        <label class="block text-sm">Kode OTP</label>
        <input name="code" placeholder="6-digit code"
               class="mt-1 w-full border rounded-lg px-3 py-2" autocomplete="one-time-code">
        @error('code')<div class="text-sm text-rose-600 mt-1">{{ $message }}</div>@enderror
      </div>
      <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white">Aktifkan MFA</button>
    </form>

    @if(auth()->user()?->mfa_enabled)
      <form method="POST" action="{{ route('mfa.disable') }}" class="mt-4">
        @csrf @method('DELETE')
        <button class="px-4 py-2 rounded-lg border">Nonaktifkan MFA</button>
      </form>
    @endif
  </div>
</x-app-layout>
