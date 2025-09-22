<x-layouts.auth-split>
  <div class="w-full max-w-md ml-auto">
    <h1 class="text-2xl font-semibold mb-6">MFA Challenge</h1>

    @if ($errors->any())
      <div class="mb-4 rounded border border-rose-200 bg-rose-50 text-rose-700 px-3 py-2 text-sm">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('mfa.challenge.verify') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block text-sm">Masukkan kode 6 digit dari Authenticator</label>
        <input
          name="code"
          inputmode="numeric"
          autocomplete="one-time-code"
          pattern="[0-9]*"
          placeholder="••••••"
          autofocus
          class="mt-1 w-full rounded-lg border px-3 py-2 text-center text-lg tracking-widest"
        >
      </div>

      <button class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-500">
        Verifikasi
      </button>
    </form>

    <p class="mt-4 text-center text-sm text-slate-500">
      Buka aplikasi Google Authenticator di ponsel Anda lalu masukkan kode yang tampil.
    </p>
  </div>
</x-layouts.auth-split>
