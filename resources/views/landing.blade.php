@extends('layouts.app')

@section('content')
<!-- Hero Banner -->
<section class="hero-section text-center py-5 bg-soccer text-white">
    <div class="container py-4">
        <h1 class="display-4 fw-bold mb-3">Booking Lapangan Futsal & Mini Soccer</h1>
        <p class="lead mb-4">Cek jadwal real-time, pilih jam favoritmu, dan bayar online dengan cepat & mudah.</p>
        <a href="#lapangan" class="btn btn-warning btn-lg fw-bold px-4 shadow">
            <i class="fa-solid fa-calendar-plus me-2"></i>Booking Sekarang
        </a>
    </div>
</section>

<!-- Lapangan Unggulan -->
<section id="lapangan" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">Lapangan Unggulan Kami</h2>
            <p class="text-muted">Pilih lapangan favorit dengan standar fasilitas terbaik</p>
        </div>

        <div class="row g-4">
            @foreach($featuredFields as $field)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <img src="{{ $field->image ? asset('storage/' . $field->image) : 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?q=80&w=600' }}" 
                         class="card-img-top" 
                         alt="{{ $field->name }}" 
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column p-4">
                        <div>
                            <span class="badge bg-success mb-2">{{ ucfirst(str_replace('_', ' ', $field->type)) }}</span>
                            <h5 class="card-title fw-bold text-dark">{{ $field->name }}</h5>
                            <p class="text-muted small mb-2"><i class="fa-solid fa-ruler-combined me-1"></i>Ukuran: {{ $field->size }}</p>
                            <p class="card-text text-truncate text-secondary">{{ $field->description ?? 'Lapangan berkualitas dengan standar pencahayaan dan rumput terbaik.' }}</p>
                        </div>
                        
                        <hr class="mt-auto">
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fs-5 fw-bold text-success">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                                <small class="text-muted">/jam</small>
                            </div>

                            @auth
                                @if(Auth::user()->role === 'customer')
                                    <a href="{{ route('customer.booking.create', $field->id) }}" class="btn btn-success btn-sm fw-semibold">
                                        <i class="fa-solid fa-calendar-check me-1"></i> Booking
                                    </a>
                                @else
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-success btn-sm fw-semibold">
                                        Dashboard
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-success btn-sm fw-semibold">
                                    <i class="fa-solid fa-clock me-1"></i> Cek Jadwal
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection