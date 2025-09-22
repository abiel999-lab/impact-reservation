<x-app-layout>
  @section('breadcrumb') <span>Business Settings</span> @endsection

  @if (session('status'))
    <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-700 px-3 py-2 text-sm">
      {{ session('status') }}
    </div>
  @endif

  <form method="POST" action="{{ route('settings.business.update') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
    @csrf @method('PUT')

    <div class="p-4 border border-slate-200 rounded-2xl">
      <h2 class="font-semibold mb-4">Business Profile</h2>

      <label class="block text-sm">Business Name</label>
      <input name="business_name"
             value="{{ old('business_name', auth()->user()->business_name) }}"
             required
             class="mt-1 w-full border rounded-lg px-3 py-2">
      @error('business_name')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror

      <div class="mt-3">
        <label class="block text-sm">Logo</label>
        <input type="file" name="logo" class="mt-1 block w-full text-sm">
        @error('logo')<p class="text-sm text-rose-600 mt-1">{{ $message }}</p>@enderror

        @php $logoUrl = auth()->user()->logo_url; @endphp
        @if ($logoUrl)
          <img src="{{ $logoUrl }}" class="mt-2 h-14 rounded object-cover" alt="Logo">
        @endif
      </div>
    </div>

    <div class="p-4 border border-slate-200 rounded-2xl">
      <h2 class="font-semibold mb-4">Business Details</h2>

      <label class="block text-sm">Address</label>
      <input name="address" value="{{ old('address', optional($setting)->address) }}" class="mt-1 w-full border rounded-lg px-3 py-2">

      <div class="mt-3">
        <label class="block text-sm">Timezone</label>
        @php $selectedTz = old('timezone', optional($setting)->timezone ?? config('app.timezone')); @endphp
        <select name="timezone" class="mt-1 w-full border rounded-lg px-3 py-2">
          @foreach($timezones as $tz)
            <option value="{{ $tz }}" @selected($selectedTz === $tz)>{{ $tz }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="md:col-span-2">
      <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white">Save changes</button>
    </div>
  </form>
</x-app-layout>
