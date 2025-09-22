<x-app-layout>
  @section('breadcrumb') <span>Services</span> @endsection

  <div x-data="{ openNew:false }" @keydown.escape.window="openNew=false">
    {{-- Toolbar --}}
    <div class="flex items-center justify-between mb-4">
      <form method="GET" class="flex items-center gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Search services..."
               class="border border-slate-300 rounded-lg px-3 py-2">
        <label class="inline-flex items-center gap-2 text-sm">
          <input type="checkbox" name="active" value="1" {{ request('active') ? 'checked' : '' }} class="rounded border-slate-300">
          Active only
        </label>
        <button class="px-3 py-2 rounded-lg border border-slate-300">Filter</button>
      </form>

      <button @click="openNew=true" class="px-3 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">
        + New Service
      </button>
    </div>

    {{-- Table (kolom lurus) --}}
    <div class="overflow-auto border border-slate-200 rounded-2xl">
      <table class="min-w-full table-fixed text-sm">
        <colgroup>
          <col style="width:25%">
          <col style="width:25%">
          <col style="width:35%">
          <col style="width:7%">
          <col style="width:8%">
        </colgroup>
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Category</th>
            <th class="p-3 text-left">Description</th>
            <th class="p-3">Status</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody class="align-middle">
        @forelse($services as $s)
          <tr class="border-t">
            <td class="p-3 font-medium truncate">{{ $s->name }}</td>
            <td class="p-3 truncate">{{ $s->category }}</td>
            <td class="p-3 text-slate-600 truncate">{{ \Illuminate\Support\Str::limit($s->description, 120) }}</td>
            <td class="p-3 text-center">
              <x-status-badge :type="$s->is_active ? 'done' : 'canceled'">
                {{ $s->is_active ? 'Active' : 'Inactive' }}
              </x-status-badge>
            </td>
            <td class="p-3 text-right whitespace-nowrap">
              <form method="POST" action="{{ route('services.toggle',$s) }}" class="inline">
                @csrf @method('PATCH')
                <button class="px-2 py-1 text-sm rounded border">{{ $s->is_active ? 'Deactivate' : 'Activate' }}</button>
              </form>
              <form method="POST" action="{{ route('services.destroy',$s) }}" class="inline"
                    onsubmit="return confirm('Delete service?')">
                @csrf @method('DELETE')
                <button class="px-2 py-1 text-sm rounded border">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td class="p-6 text-center text-slate-500" colspan="5">No services.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">{{ $services->withQueryString()->links() }}</div>

    {{-- MODAL: Create Service --}}
    <div x-cloak x-show="openNew" class="fixed inset-0 z-50">
      <div class="absolute inset-0 bg-slate-900/50" @click="openNew=false"></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200">
          <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 class="font-semibold">Create Service</h3>
            <button class="text-slate-500 hover:text-slate-700" @click="openNew=false">✕</button>
          </div>

          <form method="POST" action="{{ route('services.store') }}" class="p-4 grid gap-3">
            @csrf
            <div>
              <label class="block text-sm">Name</label>
              <input name="name" required class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div>
              <label class="block text-sm">Category</label>
              <input name="category" required class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div>
              <label class="block text-sm">Description</label>
              <input name="description" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div class="mt-2 flex items-center justify-end gap-2">
              <button type="button" @click="openNew=false" class="px-3 py-2 rounded-lg border">Cancel</button>
              <button class="px-3 py-2 rounded-lg bg-indigo-600 text-white">Create</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    {{-- /MODAL --}}
  </div>
</x-app-layout>
