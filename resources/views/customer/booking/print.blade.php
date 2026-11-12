<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Booking - {{ $booking->booking_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: sans-serif; }
        .ticket-box { max-width: 500px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 16px; border: 2px dashed #28a745; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .ticket-box { border: 1px solid #000; margin: 0 auto; box-shadow: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="ticket-box shadow-sm">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-success m-0">⚽ soccer.id</h2>
            <p class="text-muted small">Nota Bukti Reservasi Lapangan</p>
            <hr>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Kode Booking</span>
            <strong class="text-success">{{ $booking->booking_code }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Nama Pemesan</span>
            <strong>{{ $booking->user->name ?? 'Walk-in Customer' }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Lapangan</span>
            <strong>{{ $booking->field->name }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Tanggal Main</span>
            <strong>{{ date('d F Y', strtotime($booking->booking_date)) }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Jam Main</span>
            <strong>{{ date('H:i', strtotime($booking->start_time)) }} WIB ({{ $booking->duration }} Jam)</strong>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Metode Pembayaran</span>
            <strong>{{ $booking->payment->paymentMethod->name ?? 'Tunai / Transfer' }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <span class="text-muted">Status Pembayaran</span>
            <span class="badge bg-success">LUNAS / CONFIRMED</span>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Total Bayar</h5>
            <h4 class="fw-bold text-success mb-0">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h4>
        </div>

        <div class="text-center no-print">
            <button onclick="window.print()" class="btn btn-success fw-bold px-4 rounded-3">
                🖨️ Cetak Struk / Simpan PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary fw-bold px-3 rounded-3 ms-2">
                Tutup
            </button>
        </div>
    </div>
</div>

</body>
</html>