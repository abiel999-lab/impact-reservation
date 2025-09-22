<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name', 'Impact Reservation') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <x-favicons />
  <style>[x-cloak]{display:none!important}</style>
</head>
<body class="bg-white text-slate-900 antialiased">
<div class="min-h-screen grid grid-cols-12">
  {{-- Sidebar --}}
  <aside class="hidden md:flex md:col-span-2 lg:col-span-2 border-r border-slate-200 bg-slate-50/50">
    <div class="w-full p-4">
      <div class="flex items-center gap-2 mb-6">
        @php $u = auth()->user(); @endphp
        @if($u->logo_url)
          <img src="{{ $u->logo_url }}" alt="Logo" class="w-8 h-8 rounded-xl object-cover">
        @else
          <div class="w-8 h-8 rounded-xl bg-indigo-600"></div>
        @endif
        <div class="text-sm font-semibold truncate">{{ $u->business_name }}</div>
      </div>
      <nav class="space-y-1">
        <x-sidelink href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Dashboard</x-sidelink>
        <x-sidelink href="{{ route('bookings.index') }}" :active="request()->routeIs('bookings.*')">Bookings</x-sidelink>
        <x-sidelink href="{{ route('services.index') }}" :active="request()->routeIs('services.*')">Services</x-sidelink>
        <x-sidelink href="{{ route('settings.business.edit') }}" :active="request()->routeIs('settings.*')">Settings</x-sidelink>
        <x-sidelink href="{{ route('profile.edit') }}" :active="request()->routeIs('profile.*')">Profile</x-sidelink>
      </nav>
    </div>
  </aside>

  {{-- Main --}}
  <main class="col-span-12 md:col-span-10">
    {{-- Topbar --}}
    <header class="sticky top-0 z-20 bg-white/70 backdrop-blur border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 py-3 grid grid-cols-3 items-center">
        {{-- kolom kiri dibiarkan kosong agar judul bisa benar-benar center --}}
        <div></div>

        {{-- judul/breadcrumb di tengah --}}
        <div class="text-sm text-slate-500 text-center">@yield('breadcrumb')</div>

        {{-- aksi/user di kanan --}}
        <div class="justify-self-end flex items-center gap-3">
          <div class="text-right leading-tight hidden sm:block">
            <div class="text-sm font-medium">{{ $u->name }}</div>
            <div class="text-xs text-slate-500">{{ $u->email }}</div>
          </div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-2 text-sm rounded-lg border border-slate-200 hover:bg-slate-50">Logout</button>
          </form>
        </div>
      </div>
    </header>

    {{-- Content wrapper: rapat di atas, nyaman di samping --}}
    <div class="max-w-7xl mx-auto px-4 pb-4 pt-4">
      @if (session('status'))
        <div class="mb-4 rounded-md bg-green-50 text-green-700 border border-green-200 px-3 py-2 text-sm">
          {{ session('status') }}
        </div>
      @endif
      @if ($errors->any())
        <div class="mb-4 rounded-md bg-rose-50 text-rose-700 border border-rose-200 px-3 py-2 text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      {{ $slot }}
    </div>
  </main>
</div>
</body>
</html>
