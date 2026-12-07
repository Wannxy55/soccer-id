@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-success mb-1">Dashboard Panel Admin</h3>
            <p class="text-muted mb-0">Ringkasan performa penyewaan lapangan <strong>soccer.id</strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.fields.index') }}" class="btn btn-outline-success fw-bold shadow-sm rounded-3">
                <i class="fa-solid fa-futbol me-1"></i> Kelola Lapangan
            </a>
            <a href="{{ route('admin.bookings.create') }}" class="btn btn-success fw-bold shadow-sm rounded-3">
                <i class="fa-solid fa-plus me-1"></i> Booking Walk-in
            </a>
        </div>
    </div>

    <!-- Cards Statistik Real-Time -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 fw-semibold mb-1">Total Pendapatan</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    </div>
                    <i class="fa-solid fa-wallet fs-1 text-white-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 fw-semibold mb-1">Total Transaksi</h6>
                        <h4 class="fw-bold mb-0">{{ $totalBookings }} Booking</h4>
                    </div>
                    <i class="fa-solid fa-calendar-check fs-1 text-white-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-dark-50 fw-semibold mb-1">Butuh Verifikasi</h6>
                        <h4 class="fw-bold mb-0">{{ $pendingBookings }} Pending</h4>
                    </div>
                    <i class="fa-solid fa-clock fs-1 text-dark-50"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 fw-semibold mb-1">Total Lapangan</h6>
                        <h4 class="fw-bold mb-0">{{ $totalFields }} Lapangan</h4>
                    </div>
                    <i class="fa-solid fa-futbol fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Terbaru -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
            <h5 class="fw-bold mb-0 text-dark">Transaksi Booking Terbaru</h5>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-success btn-sm fw-semibold rounded-3">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Kode Booking</th>
                            <th>Pemesan</th>
                            <th>Lapangan</th>
                            <th>Tanggal & Jam</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBookings as $b)
                        <tr>
                            <td class="ps-4 fw-bold">
                                <a href="{{ route('admin.bookings.show', $b->id) }}" class="text-success text-decoration-none">
                                    {{ $b->booking_code }}
                                </a>
                            </td>
                            <td>{{ $b->user->name ?? 'Walk-in' }}</td>
                            <td>{{ $b->field->name }}</td>
                            <td>{{ date('d M Y', strtotime($b->booking_date)) }} ({{ date('H:i', strtotime($b->start_time)) }})</td>
                            <td class="fw-semibold">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($b->status === 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif($b->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi booking.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection