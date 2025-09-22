<x-app-layout>
  @section('breadcrumb') <span>Payment Settings</span> @endsection

  <form method="POST" action="{{ route('settings.payment.update') }}" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-6">
    @csrf @method('PUT')

    <div class="p-4 border border-slate-200 rounded-2xl">
      <h2 class="font-semibold mb-4">QRIS (Manual)</h2>
      <label class="block text-sm">Upload Static QR Image</label>
      <input type="file" name="qris_static_image" class="mt-1 block w-full text-sm">
      @if($setting && $setting->qris_static_image_path)
        <img src="{{ asset('storage/'.$setting->qris_static_image_path) }}" class="mt-3 max-h-56 rounded border" alt="">
      @else
        <p class="text-sm text-slate-500 mt-3">No QR uploaded yet.</p>
      @endif
    </div>

    <div class="p-4 border border-slate-200 rounded-2xl">
      <h2 class="font-semibold mb-4">How it works</h2>
      <ol class="list-decimal ml-4 text-sm text-slate-600 space-y-1">
        <li>Upload your static merchant QR here.</li>
        <li>On Booking Detail, show QR to your customer.</li>
        <li>After payment confirmed, click <b>Mark as Paid</b>.</li>
      </ol>
    </div>

    <div class="md:col-span-2">
      <button class="px-4 py-2 rounded-lg bg-indigo-600 text-white">Save</button>
    </div>
  </form>
</x-app-layout>
