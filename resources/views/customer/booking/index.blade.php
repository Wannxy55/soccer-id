@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-success m-0">Riwayat Booking Saya</h4>
        <a href="{{ url('/') }}" class="btn btn-outline-success btn-sm fw-semibold">
            <i class="fa-solid fa-plus me-1"></i> Booking Lagi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-success text-white">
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
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 fw-bold text-success">#{{ $booking->booking_code }}</td>
                            <td class="fw-semibold">{{ $booking->field->name }}</td>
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

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection