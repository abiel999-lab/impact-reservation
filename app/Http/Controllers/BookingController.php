<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $q = Booking::query()->latest();

        if ($request->filled('date')) {
            $q->whereDate('scheduled_date', $request->date);
        }
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }
        if ($request->filled('payment')) {
            $q->where('payment_status', $request->payment);
        }
        if ($request->filled('service_id')) {
            $q->where('service_id', $request->service_id);
        }

        $bookings = $q->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'      => ['required', Rule::exists('services','id')],
            'price'           => ['required','integer','min:0'],
            'scheduled_date'  => ['nullable','date'],
            'scheduled_time'  => ['nullable'],
            'customer_name'   => ['nullable','string','max:120'],
            'customer_phone'  => ['nullable','string','max:30'],
            'notes'           => ['nullable','string','max:500'],
        ]);

        $service = Service::findOrFail($data['service_id']);

        // antrian hari ini
        $date = $data['scheduled_date'] ? \Carbon\Carbon::parse($data['scheduled_date'])->toDateString() : now()->toDateString();
        $queue = Booking::whereDate('scheduled_date', $date)->max('queue_number') + 1;

        $booking = new Booking();
        $booking->code             = 'BK-' . now()->format('Ymd') . '-' . str_pad((string)(Booking::count()+1), 5, '0', STR_PAD_LEFT);
        $booking->queue_number     = $queue;

        $booking->service_id       = $service->id;
        $booking->service_name     = $service->name;
        $booking->service_category = $service->category;

        $booking->price            = $data['price'];
        $booking->scheduled_date   = $date;
        $booking->scheduled_time   = $data['scheduled_time'] ?? null;

        $booking->customer_name    = $data['customer_name'] ?? null;
        $booking->customer_phone   = $data['customer_phone'] ?? null;
        $booking->notes            = $data['notes'] ?? null;

        $booking->status           = 'pending';
        $booking->payment_status   = 'unpaid';

        $booking->save();

        return redirect()->route('bookings.show', $booking)->with('status','Booking created.');
    }

    public function show(\App\Models\Booking $booking)
    {
        $setting = \App\Models\Setting::first();

        // Pastikan demo selalu jalan walau setting belum ada
        if (config('payment.qris_mode') === 'demo') {
            $qrisUrl = asset(config('payment.qris_demo_file', 'qris-demo.png'));
        } else {
            $qrisUrl = $setting?->qris_url; // accessor di model Setting
        }

        return view('bookings.show', [
            'booking' => $booking,
            'setting' => $setting,
            'qrisUrl' => $qrisUrl,
        ]);
    }



    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'to' => ['required', Rule::in(['pending','in_progress','done','canceled'])]
        ]);

        $booking->status = $request->to;
        $booking->save();

        return back()->with('status','Status updated.');
    }

    public function markPaid(Booking $booking)
    {
        $booking->payment_status = 'paid';
        $booking->save();

        return back()->with('status','Marked as paid.');
    }
}
