<x-app-layout>
  @section('breadcrumb')
    <a href="{{ route('bookings.index') }}" class="hover:underline">Bookings</a> / <span>Detail</span>
  @endsection

  <div class="grid md:grid-cols-3 gap-4">
    <div class="md:col-span-2 space-y-4">
      <div class="p-4 border border-slate-200 rounded-2xl">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-sm text-slate-500">Code</div>
            <div class="text-lg font-semibold">{{ $booking->code }}</div>
          </div>
          <div class="text-right">
            <div><x-status-badge :type="$booking->status"/></div>
            <div class="mt-1"><span class="px-2 py-1 text-xs rounded bg-slate-100">Queue #{{ $booking->queue_number }}</span></div>
          </div>
        </div>
        <div class="grid md:grid-cols-2 gap-3 mt-4 text-sm">
          <div><span class="text-slate-500">Service</span><div class="font-medium">{{ $booking->service_name }}</div></div>
          <div><span class="text-slate-500">Category</span><div class="font-medium">{{ $booking->service_category }}</div></div>
          <div><span class="text-slate-500">Date/Time</span>
            <div class="font-medium">
              {{ $booking->scheduled_date->format('d M Y') }}
              @if($booking->scheduled_time) {{ \Carbon\Carbon::parse($booking->scheduled_time)->format('H:i') }} @endif
            </div>
          </div>
          <div><span class="text-slate-500">Price</span><div class="font-medium">Rp {{ number_format($booking->price,0,',','.') }}</div></div>
          <div><span class="text-slate-500">Payment</span><div><x-status-badge :type="$booking->payment_status"/></div></div>
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
          @if($booking->status==='pending')
          <form method="POST" action="{{ route('bookings.status',$booking) }}">@csrf @method('PATCH')
            <input type="hidden" name="to" value="in_progress">
            <button class="px-3 py-2 rounded-lg border">Start</button>
          </form>
          @endif

          @if($booking->status==='in_progress')
          <form method="POST" action="{{ route('bookings.status',$booking) }}">@csrf @method('PATCH')
            <input type="hidden" name="to" value="done">
            <button class="px-3 py-2 rounded-lg border">Finish</button>
          </form>
          @endif

          @if($booking->payment_status==='unpaid')
          <form method="POST" action="{{ route('bookings.markPaid',$booking) }}">@csrf @method('PATCH')
            <button class="px-3 py-2 rounded-lg border">Mark as Paid</button>
          </form>
          @endif
        </div>
      </div>

      <div class="p-4 border border-slate-200 rounded-2xl">
        <div class="text-sm text-slate-500 mb-2">Notes</div>
        <div class="min-h-[60px]">{{ $booking->notes ?? '—' }}</div>
      </div>
    </div>

    <div class="space-y-4">
      {{-- Payment Panel (QRIS) --}}
      <div class="p-4 border rounded-2xl">
        <div class="flex items-center justify-between mb-3">
          <h3 class="font-semibold">
            Payment (QRIS)
            @if(config('payment.qris_mode') === 'demo')
              <span class="ml-2 text-xs px-2 py-0.5 rounded bg-slate-200">DEMO</span>
            @endif
          </h3>
          <x-status-badge :type="$booking->payment_status" />
        </div>

        @if($qrisUrl)
          <div class="flex items-start gap-3">
            <img src="{{ $qrisUrl }}" alt="QRIS" class="w-56 h-56 object-contain rounded border bg-white">
            <div class="text-sm text-slate-600">
              Scan this QR to pay. After payment confirmed, click <b>Mark as Paid</b>.<br>
              <a href="{{ $qrisUrl }}" target="_blank" rel="noopener" class="underline">Open larger</a>
            </div>
          </div>
        @else
          <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm">
            Upload your static QR in <a href="{{ route('settings.payment.edit') }}" class="underline">Payment Settings</a>.
          </div>
        @endif
      </div>

      {{-- Customer --}}
      <div class="p-4 border rounded-2xl">
        <h3 class="font-semibold mb-2">Customer</h3>
        <div class="text-sm">
          <div><span class="text-slate-500">Name:</span> {{ $booking->customer_name ?: '—' }}</div>
          <div><span class="text-slate-500">Phone:</span> {{ $booking->customer_phone ?: '—' }}</div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>
