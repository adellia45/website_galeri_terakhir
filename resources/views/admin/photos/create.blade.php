@extends('layouts.app')

@section('title', 'Tambah Foto ke Galeri: ' . $gallery->judul)

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Tambah Foto Baru</h3>
            <p class="text-muted mb-0">Galeri: <strong>{{ $gallery->judul }}</strong></p>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.photos.store', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="file" class="form-label">Pilih Foto</label>
                    <input type="file" class="form-control" id="file" name="file" required>
                </div>
                <div class="mb-3">
    <label for="kategori_id" class="form-label">Pilih Kategori</label>
    <select name="kategori_id" id="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach (\App\Models\Kategori::orderBy('nama_kategori')->get() as $kategori)
            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
        @endforeach
    </select>
</div>

                <!-- Cari bagian ini di form Anda -->
<div class="mb-3">
    <label for="judul" class="form-label">Judul Foto</label>
    <input type="text" class="form-control" id="judul" name="judul" required>
</div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload Foto
                </button>
                <a href="{{ route('admin.photos.index', $gallery->id) }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection