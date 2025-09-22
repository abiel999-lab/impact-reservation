<x-app-layout>
  @section('breadcrumb') <span>Dashboard</span> @endsection

  <div class="grid md:grid-cols-4 gap-4">
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl">
      <div class="text-sm text-slate-500">Bookings Today</div>
      <div class="mt-2 text-2xl font-semibold">{{ \App\Models\Booking::whereDate('scheduled_date', now())->count() }}</div>
    </div>
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl">
      <div class="text-sm text-slate-500">Paid</div>
      <div class="mt-2 text-2xl font-semibold">{{ \App\Models\Booking::where('payment_status','paid')->whereDate('scheduled_date', now())->count() }}</div>
    </div>
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl">
      <div class="text-sm text-slate-500">Unpaid</div>
      <div class="mt-2 text-2xl font-semibold">{{ \App\Models\Booking::where('payment_status','unpaid')->whereDate('scheduled_date', now())->count() }}</div>
    </div>
    <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl">
      <div class="text-sm text-slate-500">Next Queue</div>
      @php
        $max = \App\Models\Booking::whereDate('scheduled_date', now())->max('queue_number') ?? 0;
      @endphp
      <div class="mt-2 text-2xl font-semibold">{{ $max + 1 }}</div>
    </div>
  </div>

  <div class="mt-6 p-4 border border-slate-200 rounded-2xl">
    <div class="flex items-center justify-between mb-3">
      <h2 class="text-lg font-semibold">Upcoming Bookings</h2>
      <a href="{{ route('bookings.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
    </div>
    <div class="overflow-auto">
      <table class="min-w-full text-sm">
        <thead class="text-left bg-slate-50 text-slate-600">
          <tr>
            <th class="p-3">Date</th>
            <th class="p-3">Service</th>
            <th class="p-3">Category</th>
            <th class="p-3">Price</th>
            <th class="p-3">Status</th>
            <th class="p-3">Payment</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody>
          @foreach(\App\Models\Booking::orderBy('scheduled_date')->limit(8)->get() as $b)
            <tr class="border-t">
              <td class="p-3">{{ $b->scheduled_date->format('d M Y') }} @if($b->scheduled_time) {{ \Carbon\Carbon::parse($b->scheduled_time)->format('H:i') }} @endif</td>
              <td class="p-3">{{ $b->service_name }}</td>
              <td class="p-3">{{ $b->service_category }}</td>
              <td class="p-3">Rp {{ number_format($b->price,0,',','.') }}</td>
              <td class="p-3"><x-status-badge :type="$b->status"/></td>
              <td class="p-3"><x-status-badge :type="$b->payment_status"/></td>
              <td class="p-3">
                <a href="{{ route('bookings.show',$b) }}" class="text-indigo-600 hover:underline">View</a>
              </td>
            </tr>
          @endforeach
          @if(\App\Models\Booking::count()===0)
            <tr><td class="p-6 text-center text-slate-500" colspan="7">No bookings yet.</td></tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>
</x-app-layout>
