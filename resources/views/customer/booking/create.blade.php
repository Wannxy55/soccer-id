@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success mb-3">Booking Lapangan: {{ $field->name }}</h4>
                    <p class="text-muted">Harga: <strong>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / jam</strong></p>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Form Filter Tanggal -->
                    <form method="GET" action="{{ route('customer.booking.create', $field->id) }}" class="mb-4">
                        <label class="form-label fw-bold">Pilih Tanggal Main</label>
                        <input type="date" name="date" class="form-control" value="{{ $date }}" min="{{ date('Y-m-d') }}" onchange="this.form.submit()">
                    </form>

                    <!-- Form Simpan Booking -->
                    <form action="{{ route('customer.booking.store', $field->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_date" value="{{ $date }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Jam Mulai</label>
                            <select name="start_time" class="form-select" required>
                                <option value="">-- Pilih Jam Ketersediaan --</option>
                                @foreach($availableSlots as $slot)
                                    <option value="{{ $slot['full_time'] }}" {{ $slot['is_booked'] ? 'disabled' : '' }}>
                                        {{ $slot['time'] }} WIB {{ $slot['is_booked'] ? '(Sudah Dibooking)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Durasi (Jam)</label>
                            <input type="number" name="duration" class="form-control" value="1" min="1" max="5" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Metode Pembayaran</label>
                            <select name="payment_method_id" class="form-select" required>
                                <option value="">-- Pilih Bank / E-Wallet --</option>

                                @php
                                    // Pemisahan kategori Bank & E-Wallet
                                    $banks = $paymentMethods->filter(function($pm) {
                                        $name = strtolower($pm->name ?? $pm->bank_name ?? '');
                                        $type = strtolower($pm->type ?? '');
                                        return $type === 'bank' || \Illuminate\Support\Str::contains($name, ['bank', 'bca', 'mandiri', 'bni', 'bri', 'cimb', 'permata', 'bsi']);
                                    });

                                    $ewallets = $paymentMethods->filter(function($pm) {
                                        $name = strtolower($pm->name ?? $pm->bank_name ?? '');
                                        $type = strtolower($pm->type ?? '');
                                        return $type === 'ewallet' || $type === 'e-wallet' || \Illuminate\Support\Str::contains($name, ['dana', 'gopay', 'ovo', 'linkaja', 'shopeepay', 'qris', 'ewallet', 'e-wallet']);
                                    });

                                    $others = $paymentMethods->reject(function($pm) use ($banks, $ewallets) {
                                        return $banks->contains('id', $pm->id) || $ewallets->contains('id', $pm->id);
                                    });
                                @endphp

                                {{-- Opsi Kategori Bank --}}
                                @if($banks->count() > 0)
                                    <optgroup label="🏦 Transfer Bank">
                                        @foreach($banks as $pm)
                                            <option value="{{ $pm->id }}">
                                                {{ $pm->name ?? $pm->bank_name ?? 'Bank' }} ({{ $pm->account_number }}) {{ !empty($pm->account_name) ? '- a.n '.$pm->account_name : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif

                                {{-- Opsi Kategori E-Wallet --}}
                                @if($ewallets->count() > 0)
                                    <optgroup label="📱 E-Wallet">
                                        @foreach($ewallets as $pm)
                                            <option value="{{ $pm->id }}">
                                                {{ $pm->name ?? $pm->bank_name ?? 'E-Wallet' }} ({{ $pm->account_number }}) {{ !empty($pm->account_name) ? '- a.n '.$pm->account_name : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif

                                {{-- Opsi Fallback --}}
                                @if($others->count() > 0 || ($banks->count() == 0 && $ewallets->count() == 0))
                                    <optgroup label="Metode Pembayaran">
                                        @foreach($paymentMethods as $pm)
                                            <option value="{{ $pm->id }}">
                                                {{ $pm->name ?? 'Metode Pembayaran' }} ({{ $pm->account_number }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">Lanjut ke Pembayaran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection