@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold text-success mb-0">Detail Booking #{{ $booking->booking_code }}</h4>
                        @if($booking->status === 'confirmed')
                            <a href="{{ route('booking.print', $booking->id) }}" target="_blank" class="btn btn-outline-success btn-sm fw-bold rounded-3">
                                🖨️ Cetak Struk Booking
                            </a>
                        @endif
                    </div>
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-borderless">
                        <tr><td style="width: 180px;">Lapangan</td><td>: <strong>{{ $booking->field->name }}</strong></td></tr>
                        <tr><td>Tanggal</td><td>: {{ date('d M Y', strtotime($booking->booking_date)) }}</td></tr>
                        <tr><td>Jam Mulai</td><td>: {{ substr($booking->start_time, 0, 5) }} WIB</td></tr>
                        <tr><td>Durasi</td><td>: {{ $booking->duration }} Jam</td></tr>
                        @if($booking->payment && $booking->payment->paymentMethod)
                            <tr>
                                <td>Metode Pembayaran</td>
                                <td>: <strong>{{ $booking->payment->paymentMethod->name }}</strong> ({{ $booking->payment->paymentMethod->account_number }})</td>
                            </tr>
                        @endif
                        <tr><td>Total Bayar</td><td>: <span class="fs-5 fw-bold text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></td></tr>
                        <tr>
                            <td>Status Booking</td>
                            <td>: 
                                @if($booking->status === 'confirmed')
                                    <span class="badge bg-success">CONFIRMED / LUNAS</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="badge bg-danger">REJECTED / DITOLAK</span>
                                @else
                                    <span class="badge bg-warning text-dark">PENDING</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h5 class="fw-bold mb-3">Status & Bukti Pembayaran</h5>

                    @if($booking->status === 'confirmed')
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <span>Pembayaran Anda telah diverifikasi oleh Admin.</span>
                            <a href="{{ route('booking.print', $booking->id) }}" target="_blank" class="btn btn-success btn-sm fw-bold">
                                🖨️ Cetak Struk / PDF
                            </a>
                        </div>
                        @if($booking->payment && $booking->payment->proof_of_payment)
                            <img src="{{ asset('storage/' . $booking->payment->proof_of_payment) }}" class="img-fluid rounded border mb-3" style="max-height: 250px;">
                        @endif

                    @elseif($booking->status === 'rejected')
                        <div class="alert alert-danger">
                            <strong>Pembayaran Ditolak!</strong>
                            @if($booking->payment && $booking->payment->rejection_reason)
                                <br>Alasan: {{ $booking->payment->rejection_reason }}
                            @endif
                            <br>Silakan upload ulang bukti pembayaran yang valid di bawah ini.
                        </div>
                        <form action="{{ route('customer.booking.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <input type="file" name="proof_of_payment" class="form-control" required>
                                <small class="text-muted">Format: JPG, PNG, WEBP (Maksimal 2 MB)</small>
                            </div>
                            <button type="submit" class="btn btn-success fw-bold">Upload Ulang Bukti Bayar</button>
                        </form>

                    @elseif($booking->payment && $booking->payment->proof_of_payment)
                        <div class="alert alert-info">Bukti pembayaran sudah ter-upload. Menunggu verifikasi admin.</div>
                        <img src="{{ asset('storage/' . $booking->payment->proof_of_payment) }}" class="img-fluid rounded border mb-3" style="max-height: 250px;">

                    @else
                        <form action="{{ route('customer.booking.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <input type="file" name="proof_of_payment" class="form-control" required>
                                <small class="text-muted">Format: JPG, PNG, WEBP (Maksimal 2 MB)</small>
                            </div>
                            <button type="submit" class="btn btn-success fw-bold">Upload Bukti Bayar</button>
                        </form>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('customer.booking.index') }}" class="btn btn-outline-secondary btn-sm">
                            &larr; Kembali ke Riwayat Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection