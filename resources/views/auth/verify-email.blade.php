<x-auth-split>
  <h1 class="text-2xl font-semibold mb-6">Two-Factor Verification</h1>
  <form method="POST" action="{{ route('mfa.challenge.verify') }}" class="space-y-4">
    @csrf
    <div x-data="{ useRecovery:false }">
      <template x-if="!useRecovery">
        <div>
          <label class="text-sm">6-digit OTP</label>
          <input name="otp" inputmode="numeric" pattern="[0-9]*" autofocus required
                 class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
      </template>
      <template x-if="useRecovery">
        <div>
          <label class="text-sm">Recovery code</label>
          <input name="otp" class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
        </div>
      </template>
      <button type="button" class="text-sm text-indigo-600 hover:underline mt-2" x-on:click="useRecovery=!useRecovery"
              x-text="useRecovery ? 'Use OTP instead' : 'Use a recovery code'"></button>
    </div>
    @error('otp')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">Verify</button>
    <a href="{{ route('login') }}" class="block text-center text-sm text-slate-600 hover:underline mt-2">Back to sign in</a>
  </form>
</x-auth-split>
