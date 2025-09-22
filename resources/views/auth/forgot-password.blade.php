<x-auth-split>
  <h1 class="text-2xl font-semibold mb-6">Forgot password</h1>
  <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <div>
      <label class="text-sm">Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('email')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">Send reset link</button>
  </form>
  <p class="text-sm text-slate-600 mt-6"><a class="text-indigo-600 hover:underline" href="{{ route('login') }}">Back to sign in</a></p>
</x-auth-split>
