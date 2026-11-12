@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h3 class="fw-bold text-success mb-1">Dashboard Customer</h3>
            <p class="text-muted mb-0">Selamat datang kembali, {{ Auth::user()->name }}!</p>
        </div>
        <div class="col-auto">
            <a href="{{ url('/') }}#lapangan" class="btn btn-success fw-bold shadow-sm rounded-3">
                <i class="fa-solid fa-plus me-1"></i> Booking Lapangan Baru
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-bold text-dark m-0"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Booking Terakhir Kamu</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3 px-4">Kode Booking</th>
                            <th class="py-3">Lapangan</th>
                            <th class="py-3">Tanggal & Jam</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $booking)
                        <tr>
                            <td class="px-4 fw-bold text-success">#{{ $booking->booking_code }}</td>
                            <td class="fw-semibold">{{ $booking->field->name ?? 'Lapangan' }}</td>
                            <td>
                                <div>{{ $booking->booking_date }}</div>
                                <small class="text-muted">{{ substr($booking->start_time, 0, 5) }} WIB ({{ $booking->duration }} Jam)</small>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @elseif($booking->status == 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('customer.booking.show', $booking->id) }}" class="btn btn-sm btn-success rounded-3 fw-semibold">
                                    Detail / Upload
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada riwayat booking. Yuk pilih lapangan favoritmu sekarang!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection