@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">Edit Lapangan</h1>
    <a href="{{ route('admin.fields.index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.fields.update', $field->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Lapangan</label>
                    <input type="text" name="name" class="form-control" value="{{ $field->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipe Lapangan</label>
                    <select name="type" class="form-select" required>
                        <option value="futsal_vinyl" {{ $field->type == 'futsal_vinyl' ? 'selected' : '' }}>Futsal Vinyl</option>
                        <option value="futsal_rumput" {{ $field->type == 'futsal_rumput' ? 'selected' : '' }}>Futsal Rumput Sintetis</option>
                        <option value="mini_soccer" {{ $field->type == 'mini_soccer' ? 'selected' : '' }}>Mini Soccer (Outdoor)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Harga Sewa / Jam (Rp)</label>
                    <input type="number" name="price_per_hour" class="form-control" value="{{ $field->price_per_hour }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Ukuran Lapangan</label>
                    <input type="text" name="size" class="form-control" value="{{ $field->size }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status Lapangan</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ $field->status == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="maintenance" {{ $field->status == 'maintenance' ? 'selected' : '' }}>Maintenance / Perbaikan</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Ganti Foto Lapangan (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Deskripsi / Fasilitas</label>
                    <textarea name="description" class="form-control" rows="3">{{ $field->description }}</textarea>
                </div>
            </div>
            <hr class="my-4">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-rotate me-1"></i>Update Lapangan</button>
        </form>
    </div>
</div>
@endsection