<x-app-layout>
  @section('breadcrumb') <span>Bookings</span> @endsection

  <div x-data="{ openNew:false }" @keydown.escape.window="openNew=false">
    {{-- Filter bar + New Booking button --}}
    <div class="mb-4 flex flex-wrap items-center gap-2 justify-between">
      <form method="GET" class="grid md:grid-cols-5 gap-2 flex-1">
        <input type="date" name="date" value="{{ request('date') }}" class="border rounded-lg px-3 py-2">
        <select name="status" class="border rounded-lg px-3 py-2">
          @php $st=request('status'); @endphp
          <option value="">All status</option>
          @foreach(['pending','in_progress','done','canceled'] as $v)
            <option value="{{ $v }}" @selected($st===$v)>{{ ucfirst(str_replace('_',' ',$v)) }}</option>
          @endforeach
        </select>
        <select name="payment" class="border rounded-lg px-3 py-2">
          @php $ps=request('payment'); @endphp
          <option value="">All payments</option>
          @foreach(['unpaid','paid'] as $v)
            <option value="{{ $v }}" @selected($ps===$v)>{{ ucfirst($v) }}</option>
          @endforeach
        </select>
        <select name="service_id" class="border rounded-lg px-3 py-2">
          <option value="">All services</option>
          @foreach(\App\Models\Service::orderBy('name')->get() as $svc)
            <option value="{{ $svc->id }}" @selected(request('service_id')==$svc->id)>{{ $svc->name }} ({{ $svc->category }})</option>
          @endforeach
        </select>
        <button class="px-3 py-2 rounded-lg border">Filter</button>
      </form>

      <button @click="openNew=true"
              class="px-3 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">
        + New Booking
      </button>
    </div>

    {{-- Table (kolom lurus) --}}
    <div class="overflow-auto border border-slate-200 rounded-2xl">
      <table class="min-w-full table-fixed text-sm">
        <colgroup>
          <col style="width:8%">
          <col style="width:20%">
          <col style="width:30%">
          <col style="width:12%">
          <col style="width:10%">
          <col style="width:10%">
          <col style="width:10%">
        </colgroup>
        <thead class="bg-slate-50 text-slate-600">
          <tr>
            <th class="p-3 text-left">Queue</th>
            <th class="p-3 text-left">Date/Time</th>
            <th class="p-3 text-left">Service</th>
            <th class="p-3 text-left">Price</th>
            <th class="p-3">Status</th>
            <th class="p-3">Payment</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody class="align-middle">
        @forelse($bookings as $b)
          <tr class="border-t">
            <td class="p-3"><span class="px-2 py-1 text-xs rounded bg-slate-100 whitespace-nowrap">#{{ $b->queue_number }}</span></td>
            <td class="p-3 whitespace-nowrap">
              {{ \Carbon\Carbon::parse($b->scheduled_date)->format('d M Y') }}
              @if($b->scheduled_time)
                {{ \Carbon\Carbon::parse($b->scheduled_time)->format('H:i') }}
              @endif
            </td>
            <td class="p-3 truncate">{{ $b->service_name }} — <span class="text-slate-500">{{ $b->service_category }}</span></td>
            <td class="p-3 whitespace-nowrap">Rp {{ number_format($b->price,0,',','.') }}</td>
            <td class="p-3 text-center"><x-status-badge :type="$b->status"/></td>
            <td class="p-3 text-center"><x-status-badge :type="$b->payment_status"/></td>
            <td class="p-3 text-right space-x-2 whitespace-nowrap">
              <a href="{{ route('bookings.show',$b) }}" class="text-indigo-600 hover:underline">Detail</a>
              @if($b->status==='pending')
                <form class="inline" method="POST" action="{{ route('bookings.status',$b) }}">@csrf @method('PATCH')
                  <input type="hidden" name="to" value="in_progress">
                  <button class="text-sm px-2 py-1 rounded border">Start</button>
                </form>
              @endif
              @if($b->status==='in_progress')
                <form class="inline" method="POST" action="{{ route('bookings.status',$b) }}">@csrf @method('PATCH')
                  <input type="hidden" name="to" value="done">
                  <button class="text-sm px-2 py-1 rounded border">Finish</button>
                </form>
              @endif
              @if($b->payment_status==='unpaid')
                <form class="inline" method="POST" action="{{ route('bookings.markPaid',$b) }}">@csrf @method('PATCH')
                  <button class="text-sm px-2 py-1 rounded border">Mark Paid</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td class="p-6 text-center text-slate-500" colspan="7">No bookings found.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">{{ $bookings->withQueryString()->links() }}</div>

    {{-- MODAL: New Booking (dengan Phone & prefix Rp.) --}}
    <div x-cloak x-show="openNew" class="fixed inset-0 z-50">
      <div class="absolute inset-0 bg-slate-900/50" @click="openNew=false"></div>

      <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="w-full max-w-xl bg-white rounded-2xl shadow-xl border border-slate-200">
          <div class="px-4 py-3 border-b flex items-center justify-between">
            <h3 class="font-semibold">New Booking</h3>
            <button class="text-slate-500 hover:text-slate-700" @click="openNew=false">✕</button>
          </div>
          <form method="POST" action="{{ route('bookings.store') }}" class="p-4 grid md:grid-cols-2 gap-3">
            @csrf
            <div class="md:col-span-2">
              <label class="block text-sm">Service</label>
              <select name="service_id" required class="mt-1 w-full border rounded-lg px-3 py-2">
                <option value="">Choose service…</option>
                @foreach(\App\Models\Service::active()->orderBy('name')->get() as $svc)
                  <option value="{{ $svc->id }}">{{ $svc->name }} — {{ $svc->category }}</option>
                @endforeach
              </select>
            </div>

            <div class="relative">
              <label class="block text-sm">Price</label>
              <span class="absolute left-3 top-[38px] text-slate-500">Rp.</span>
              <input name="price" type="number" min="0" step="1000" required
                     class="mt-1 w-full border rounded-lg pl-10 pr-3 py-2">
            </div>

            <div>
              <label class="block text-sm">Date</label>
              <input name="scheduled_date" type="date" value="{{ now()->toDateString() }}" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div>
              <label class="block text-sm">Time (optional)</label>
              <input name="scheduled_time" type="time" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div>
              <label class="block text-sm">Customer (optional)</label>
              <input name="customer_name" class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>

            <div>
              <label class="block text-sm">Phone (optional)</label>
              <input name="customer_phone" class="mt-1 w-full border rounded-lg px-3 py-2" placeholder="08xxxxxxxxxx">
            </div>

            <div class="md:col-span-2">
              <label class="block text-sm">Notes (optional)</label>
              <textarea name="notes" rows="2" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div class="md:col-span-2 mt-2 flex items-center justify-end gap-2">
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
