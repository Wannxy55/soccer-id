@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold text-success mb-3">Tambah Booking Walk-in</h4>
                <p class="text-muted small mb-4">Input pesanan langsung dari tempat/lapangan</p>

                <form method="POST" action="{{ route('admin.bookings.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pemesan</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="Contoh: Tim Futsal FC" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Lapangan</label>
                        <select name="field_id" class="form-select" required>
                            @foreach($fields as $field)
                                <option value="{{ $field->id }}">{{ $field->name }} - Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Main</label>
                        <input type="date" name="booking_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="form-label fw-bold">Jam Mulai</label>
                            <input type="time" name="start_time" class="form-control" value="09:00" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Durasi (Jam)</label>
                            <input type="number" name="duration" class="form-control" value="1" min="1" max="5" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success fw-bold">Simpan Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 