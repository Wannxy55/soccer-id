@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold">Manajemen Lapangan</h1>
    <a href="{{ route('admin.fields.create') }}" class="btn btn-success fw-bold">
        <i class="fa-solid fa-plus me-1"></i> + Tambah Lapangan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Foto</th>
                        <th>Nama Lapangan</th>
                        <th>Tipe</th>
                        <th>Harga / Jam</th>
                        <th>Ukuran</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fields as $field)
                    <tr>
                        <td>
                            <img src="{{ $field->image ? asset('storage/' . $field->image) : 'https://images.unsplash.com/photo-1529900748604-07564a03e7a6?q=80&w=200' }}" class="rounded" style="width: 70px; height: 50px; object-fit: cover;">
                        </td>
                        <td class="fw-bold">{{ $field->name }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $field->type)) }}</span></td>
                        <td>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                        <td>{{ $field->size }}</td>
                        <td>
                            @if($field->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.fields.edit', $field->id) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fa-solid fa-pen"></i> Edit</a>
                            <form action="{{ route('admin.fields.destroy', $field->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus lapangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fa-solid fa-folder-open fs-1 mb-2 text-secondary"></i><br>
                            Belum ada data lapangan. Silakan klik tombol <strong>+ Tambah Lapangan</strong> di kanan atas!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection