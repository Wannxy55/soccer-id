<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'field'])->latest();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'field']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);
        return redirect()->route('admin.bookings.index')->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'rejected']);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil ditolak.');
    }

    public function create()
    {
        $fields = Field::all();
        return view('admin.bookings.create', compact('fields'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'customer_name' => 'required|string|max:255',
            'booking_date' => 'required|date',
            'start_time' => 'required',
            'duration' => 'required|integer|min:1',
        ]);

        $field = Field::findOrFail($request->field_id);
        $totalPrice = $field->price_per_hour * $request->duration;

        Booking::create([
            'booking_code' => 'SB-' . strtoupper(Str::random(6)),
            'user_id' => auth()->id(),
            'field_id' => $field->id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'duration' => $request->duration,
            'total_price' => $totalPrice,
            'status' => 'confirmed', // Walk-in otomatis confirmed
            'payment_proof' => null,
        ]);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking Walk-in berhasil ditambahkan!');
    }
}