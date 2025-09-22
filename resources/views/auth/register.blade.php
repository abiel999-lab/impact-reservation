<x-auth-split>
  <h1 class="text-2xl font-semibold mb-6">Create account</h1>
  <form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
      <label class="text-sm">Name</label>
      <input name="name" value="{{ old('name') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('name')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="text-sm">Business Name</label>
      <input name="business_name" value="{{ old('business_name') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('business_name')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="text-sm">Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('email')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="text-sm">Password</label>
      <input name="password" type="password" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
      @error('password')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="text-sm">Confirm Password</label>
      <input name="password_confirmation" type="password" required class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2">
    </div>
    <button class="w-full py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">Create account</button>
  </form>

  <div class="my-6 flex items-center gap-3">
    <div class="h-px bg-slate-200 w-full"></div><span class="text-xs text-slate-500">or</span>
    <div class="h-px bg-slate-200 w-full"></div>
  </div>

  <a href="{{ route('google.redirect') }}"
     class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-lg border border-slate-300 hover:bg-slate-50">
    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-4 h-4" alt="">
    Continue with Google
  </a>

  <p class="text-sm text-slate-600 mt-6">Already have an account?
    <a class="text-indigo-600 hover:underline" href="{{ route('login') }}">Sign in</a>
  </p>
</x-auth-split>
