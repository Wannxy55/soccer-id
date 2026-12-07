@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Booking Lapangan Mini Soccer & Futsal</h1>
        <p class="lead mb-4 text-white-50">Cek jadwal real-time, pilih lapangan favoritmu, dan bayar dengan mudah tanpa antre.</p>
        <a href="#lapangan" class="btn btn-warning btn-lg fw-bold text-dark px-4 rounded-3 shadow">
            <i class="fa-solid fa-calendar-check me-2"></i>Lihat Jadwal Lapangan
        </a>
    </div>
</section>

<!-- Daftar Lapangan -->
<section id="lapangan" class="py-5">
    <div class="container">

        <!-- BAGIAN ATAS: LAPANGAN MINI SOCCER -->
        <div class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">
                        <i class="fa-solid fa-futbol text-success me-2"></i>Lapangan Mini Soccer
                    </h3>
                    <p class="text-muted small mb-0">Pilihan lapangan ukuran besar standar Mini Soccer</p>
                </div>
                <span class="badge bg-success px-3 py-2 rounded-pill">Kategori: Mini Soccer</span>
            </div>

            <div class="row g-4">
                @if($miniSoccerFields->count() > 0)
                    @foreach($miniSoccerFields as $field)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                                <img src="{{ $field->image ? asset('storage/' . $field->image) : 'https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=800' }}"
                                     class="card-img-top" alt="{{ $field->name }}" style="height: 210px; object-fit: cover;">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-success rounded-pill px-3 py-1">
                                            {{ ucfirst(str_replace('_', ' ', $field->type)) }}
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2">{{ $field->name }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="fa-solid fa-ruler-combined me-1"></i> Ukuran: {{ $field->size }}
                                    </p>
                                    <p class="text-muted small mb-3 flex-grow-1">
                                        {{ Str::limit($field->description, 65) }}
                                    </p>
                                    <hr class="my-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold text-soccer fs-5">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                                            <small class="text-muted">/jam</small>
                                        </div>
                                        @if(Auth::check() && Auth::user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm fw-bold px-3 py-2 rounded-3">
                                                <i class="fa-solid fa-gauge me-1"></i> Panel Admin
                                            </a>
                                        @else
                                            <a href="{{ route('customer.booking.create', $field->id) }}" class="btn btn-soccer btn-sm fw-bold px-3 py-2 rounded-3">
                                                <i class="fa-regular fa-clock me-1"></i> Cek Jadwal
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-light border text-center text-muted py-4 rounded-4">
                            Belum ada data lapangan Mini Soccer yang tersedia.
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <hr class="my-5 border-secondary-subtle">

        <!-- BAGIAN BAWAH: LAPANGAN FUTSAL -->
        <div>
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1">
                        <i class="fa-solid fa-trophy text-success me-2"></i>Lapangan Futsal
                    </h3>
                    <p class="text-muted small mb-0">Pilihan lapangan khusus Futsal indoor & semi-outdoor</p>
                </div>
                <span class="badge bg-dark px-3 py-2 rounded-pill">Kategori: Futsal</span>
            </div>

            <div class="row g-4">
                @if($futsalFields->count() > 0)
                    @foreach($futsalFields as $field)
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                                <img src="{{ $field->image ? asset('storage/' . $field->image) : 'https://images.unsplash.com/photo-1511886929837-354d827aae26?q=80&w=800' }}"
                                     class="card-img-top" alt="{{ $field->name }}" style="height: 210px; object-fit: cover;">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-success rounded-pill px-3 py-1">
                                            {{ ucfirst(str_replace('_', ' ', $field->type)) }}
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2">{{ $field->name }}</h5>
                                    <p class="text-muted small mb-2">
                                        <i class="fa-solid fa-ruler-combined me-1"></i> Ukuran: {{ $field->size }}
                                    </p>
                                    <p class="text-muted small mb-3 flex-grow-1">
                                        {{ Str::limit($field->description, 65) }}
                                    </p>
                                    <hr class="my-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold text-soccer fs-5">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                                            <small class="text-muted">/jam</small>
                                        </div>
                                        @if(Auth::check() && Auth::user()->role === 'admin')
                                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm fw-bold px-3 py-2 rounded-3">
                                                <i class="fa-solid fa-gauge me-1"></i> Panel Admin
                                            </a>
                                        @else
                                            <a href="{{ route('customer.booking.create', $field->id) }}" class="btn btn-soccer btn-sm fw-bold px-3 py-2 rounded-3">
                                                <i class="fa-regular fa-clock me-1"></i> Cek Jadwal
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-light border text-center text-muted py-4 rounded-4">
                            Belum ada data lapangan Futsal yang tersedia.
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>

<!-- Cara Booking -->
<section id="cara-booking" class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-dark">Cara Booking Lapangan</h3>
            <p class="text-muted">Hanya 4 langkah mudah untuk mengamankan jadwal bermain tim kamu</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="fs-1 text-success mb-3"><i class="fa-solid fa-user-plus"></i></div>
                    <h6 class="fw-bold">1. Login / Daftar</h6>
                    <p class="small text-muted mb-0">Masuk ke akun customer atau daftar gratis dalam hitungan detik.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="fs-1 text-success mb-3"><i class="fa-regular fa-calendar-days"></i></div>
                    <h6 class="fw-bold">2. Pilih Lapangan & Jam</h6>
                    <p class="small text-muted mb-0">Tentukan kategori Mini Soccer atau Futsal serta slot jam kosong.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="fs-1 text-success mb-3"><i class="fa-solid fa-money-bill-transfer"></i></div>
                    <h6 class="fw-bold">3. Upload Bukti Bayar</h6>
                    <p class="small text-muted mb-0">Lakukan transfer pembayaran dan unggah foto bukti transaksi.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 rounded-4 bg-light h-100">
                    <div class="fs-1 text-success mb-3"><i class="fa-solid fa-print"></i></div>
                    <h6 class="fw-bold">4. Cetak Struk & Main</h6>
                    <p class="small text-muted mb-0">Setelah diverifikasi admin, cetak struk PDF dan tunjukkan di lokasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection