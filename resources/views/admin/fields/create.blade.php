@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">Tambah Lapangan Baru</h1>
    <a href="{{ route('admin.fields.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.fields.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lapangan</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Lapangan A (Rumput Sintetis)" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipe Lapangan</label>
                    <select name="type" class="form-select" required>
                        <option value="futsal_vinyl">Futsal Vinyl</option>
                        <option value="futsal_rumput">Futsal Rumput Sintetis</option>
                        <option value="mini_soccer">Mini Soccer (Outdoor)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Sewa / Jam (Rp)</label>
                    <input type="number" name="price_per_hour" class="form-control" placeholder="150000" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ukuran Lapangan</label>
                    <input type="text" name="size" class="form-control" placeholder="25m x 15m" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Foto Lapangan</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Deskripsi / Fasilitas</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Contoh: Lampu sorot LED, rumput sintetis standar FIFA, ruang ganti."></textarea>
                </div>
            </div>
            <hr class="my-4">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-1"></i>Simpan Lapangan</button>
        </form>
    </div>
</div>
@endsection