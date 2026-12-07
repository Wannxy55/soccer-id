@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('admin.bookings.index') }}" class="text-success text-decoration-none fw-bold">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Booking
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-success mb-3">Detail Booking #{{ $booking->booking_code }}</h5>
                <hr>
                <div class="mb-2"><strong>Nama Pemesan:</strong> {{ $booking->user->name ?? 'Walk-in' }}</div>
                <div class="mb-2"><strong>Email:</strong> {{ $booking->user->email ?? '-' }}</div>
                <div class="mb-2"><strong>Lapangan:</strong> {{ $booking->field->name }}</div>
                <div class="mb-2"><strong>Tanggal Main:</strong> {{ $booking->booking_date }}</div>
                <div class="mb-2"><strong>Jam Mulai:</strong> {{ substr($booking->start_time, 0, 5) }} WIB</div>
                <div class="mb-2"><strong>Durasi:</strong> {{ $booking->duration }} Jam</div>
                <div class="mb-2">
                    <strong>Metode Pembayaran:</strong>
                    {{ $booking->payment->paymentMethod->name ?? '-' }}
                    @if(!empty($booking->payment->paymentMethod->account_number))
                        ({{ $booking->payment->paymentMethod->account_number }})
                    @endif
                </div>
                <div class="mb-2"><strong>Total Bayar:</strong> <span class="text-success fw-bold fs-5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
                <div class="mb-3">
                    <strong>Status:</strong>
                    @if($booking->status == 'pending')
                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="badge bg-success">Dikonfirmasi</span>
                    @elseif($booking->status == 'rejected')
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </div>

                @if($booking->status == 'pending')
                <div class="d-flex gap-2 mt-4">
                    <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="flex-fill">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100 fw-bold" onclick="return confirm('Konfirmasi pembayaran ini?')">
                            <i class="fa-solid fa-check me-1"></i> Setujui Pembayaran
                        </button>
                    </form>

                    <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST" class="flex-fill">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger w-100 fw-bold" onclick="return confirm('Tolak pembayaran ini?')">
                            <i class="fa-solid fa-xmark me-1"></i> Tolak
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h5 class="fw-bold text-dark mb-3">Bukti Pembayaran</h5>
                <hr>
                @php
                    $proof = $booking->payment->proof_of_payment
                        ?? $booking->proof_of_payment
                        ?? $booking->payment_proof
                        ?? null;
                    $cleanProof = $proof ? preg_replace('#^(public/|storage/)#', '', $proof) : null;
                @endphp

                @if($cleanProof)
                    <a href="{{ asset('storage/' . $cleanProof) }}" target="_blank">
                        <img src="{{ asset('storage/' . $cleanProof) }}" class="img-fluid rounded-3 border" style="max-height: 400px; object-fit: contain;" alt="Bukti Bayar">
                    </a>
                    <p class="text-muted small mt-2 mb-0">Klik gambar untuk memperbesar</p>
                @else
                    <div class="py-5 text-muted">
                        <i class="fa-solid fa-receipt fs-1 mb-2"></i>
                        <p class="m-0">Tidak ada bukti pembayaran (Booking Walk-in / Offline).</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection