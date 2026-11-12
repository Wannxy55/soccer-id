<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // 1. Halaman Form Booking & Cek Slot Jam
    public function create(Field $field, Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));
        
        // Ambil jam yang sudah dibooking pada tanggal tersebut (format H:i:s)
        $bookedSlots = Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('start_time')
            ->map(function ($time) {
                return date('H:i:s', strtotime($time));
            })
            ->toArray();

        // Daftar Slot Jam (Jam Operasional: 08:00 - 22:30, Istirahat 12:00 - 12:30)
        $timeSlots = [
            // Sesi Pagi
            '08:00:00' => '08:00 - 09:00',
            '09:00:00' => '09:00 - 10:00',
            '10:00:00' => '10:00 - 11:00',
            '11:00:00' => '11:00 - 12:00',
            // (12:00 - 12:30 WIB Istirahat / Di-skip)
            // Sesi Siang & Malam
            '12:30:00' => '12:30 - 13:30',
            '13:30:00' => '13:30 - 14:30',
            '14:30:00' => '14:30 - 15:30',
            '15:30:00' => '15:30 - 16:30',
            '16:30:00' => '16:30 - 17:30',
            '17:30:00' => '17:30 - 18:30',
            '18:30:00' => '18:30 - 19:30',
            '19:30:00' => '19:30 - 20:30',
            '20:30:00' => '20:30 - 21:30',
            '21:30:00' => '21:30 - 22:30',
        ];

        // Susun array ketersediaan slot jam
        $availableSlots = [];
        foreach ($timeSlots as $fullTime => $label) {
            $availableSlots[] = [
                'time'      => $label,
                'full_time' => $fullTime,
                'is_booked' => in_array($fullTime, $bookedSlots)
            ];
        }

        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('customer.booking.create', compact('field', 'date', 'availableSlots', 'paymentMethods'));
    }

    // 2. Simpan Booking Baru (Gunakan DB Transaction)
    public function store(Request $request, Field $field)
    {
        $request->validate([
            'booking_date'      => 'required|date|after_or_equal:today',
            'start_time'        => 'required',
            'duration'          => 'required|integer|min:1|max:5',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ]);

        $startTime   = $request->start_time;
        $bookingDate = $request->booking_date;

        // Gunakan DB Transaction & Lock untuk cegah bentrok (Race Condition)
        return DB::transaction(function () use ($request, $field, $startTime, $bookingDate) {
            // Cek apakah slot sudah terisi
            $isOverlap = Booking::where('field_id', $field->id)
                ->where('booking_date', $bookingDate)
                ->where('start_time', $startTime)
                ->whereIn('status', ['pending', 'confirmed'])
                ->lockForUpdate()
                ->exists();

            if ($isOverlap) {
                return back()->with('error', 'Maaf, jam yang kamu pilih sudah dipesan orang lain!');
            }

            $totalPrice  = $field->price_per_hour * $request->duration;
            $bookingCode = 'SID-' . date('Ymd') . '-' . rand(100, 999);

            // Buat Data Booking
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id'      => Auth::id(),
                'field_id'     => $field->id,
                'booking_date' => $bookingDate,
                'start_time'   => $startTime,
                'duration'     => $request->duration,
                'total_price'  => $totalPrice,
                'status'       => 'pending',
            ]);

            // Buat Rekaman Pembayaran
            Payment::create([
                'booking_id'        => $booking->id,
                'payment_method_id' => $request->payment_method_id,
                'amount'            => $totalPrice,
                'status'            => 'pending',
            ]);

            return redirect()->route('customer.booking.show', $booking->id)
                ->with('success', 'Booking berhasil dibuat! Silakan upload bukti pembayaran.');
        });
    }

    // 3. Detail Booking & Upload Bukti Bayar
    public function show(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.booking.show', compact('booking'));
    }

    // 4. Upload Bukti Pembayaran
    public function uploadPayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $payment = $booking->payment;

        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('payments', 'public');
            $payment->update([
                'proof_of_payment' => $path,
                'status'           => 'pending', // Menunggu konfirmasi admin
            ]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil di-upload! Menunggu konfirmasi admin.');
    }

    // 5. Riwayat Booking Customer
    public function index()
    {
        $bookings = Booking::with(['field', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.booking.index', compact('bookings'));
    }

    // 6. Cetak Struk / Nota Booking PDF
    public function printTicket(Booking $booking)
    {
        // Pastikan hanya pemilik booking atau admin yang bisa cetak
        if ($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $booking->load(['user', 'field', 'payment.paymentMethod']);

        return view('customer.booking.print', compact('booking'));
    }
}