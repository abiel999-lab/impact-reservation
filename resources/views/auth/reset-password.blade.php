<x-auth-split>
  <h1 class="text-2xl font-semibold mb-6">Set new password</h1>
  <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <input type="hidden" name="email" value="{{ old('email', $request->email) }}">
    <div>
      <label class="text-sm">New password</label>
      <input name="password" type="password" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('password')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="text-sm">Confirm password</label>
      <input name="password_confirmation" type="password" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">Update password</button>
  </form>
</x-auth-split>
