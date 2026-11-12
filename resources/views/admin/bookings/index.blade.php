@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-success m-0">Kelola Transaksi Booking</h3>
            <p class="text-muted small m-0">Verifikasi bukti bayar dan kelola jadwal lapangan</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-success fw-bold shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Booking Walk-in
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
    @endif

    <!-- Filter Status -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 align-items-center">
                <div class="col-auto">
                    <label class="fw-bold small text-muted me-2">Filter Status:</label>
                </div>
                <div class="col-auto">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-success text-white">
                        <tr>
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Lapangan</th>
                            <th class="py-3">Jadwal Main</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 fw-bold text-success">#{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user->name ?? 'Walk-in Customer' }}</td>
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
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-sm btn-outline-success fw-semibold">
                                    <i class="fa-solid fa-eye me-1"></i> Detail / Verifikasi
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada transaksi booking.</td>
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