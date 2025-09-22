<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name', 'Impact Reservation') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <x-favicons />
</head>
<body class="bg-white text-slate-900 antialiased">
  <div class="min-h-screen grid grid-cols-12">
    {{-- LEFT --}}
    <aside class="hidden md:flex md:col-span-5 lg:col-span-6 relative">
      {{-- background image (optional) --}}
      <div class="absolute inset-0">
        <img src="{{ asset('auth-bg.jpg') }}" alt="" class="w-full h-full object-cover opacity-90"
             onerror="this.style.display='none'">
      </div>
      <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/40 to-sky-500/40 pointer-events-none"></div>

      <div class="relative w-full h-full p-6 flex flex-col justify-between">
        <div class="flex items-center gap-2">
          <img src="{{ asset('logo.png') }}" class="w-8 h-8 rounded-xl object-cover"
               onerror="this.style.display='none'">
          <span class="text-white/90 font-semibold">{{ config('app.name','Impact Reservation') }}</span>
        </div>

        <div class="text-white">
          <h1 class="text-2xl font-semibold">Impact Reservation</h1>
          <p class="text-white/80 text-sm">Simple booking dashboard for business owners</p>
        </div>
      </div>
    </aside>

    {{-- RIGHT (form) --}}
    <main class="col-span-12 md:col-span-7 lg:col-span-6 flex items-center justify-center p-6">
      <div class="w-full max-w-md">
        {{ $slot }}
      </div>
    </main>
  </div>
</body>
</html>
