@extends('layouts.app')

@section('title', 'Tambah Galeri')

@section('content')
<div class="container mt-5">
    <h1>Tambah Galeri Baru</h1>

    <form action="{{ route('admin.galleries.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Galeri</label>
            <input type="text" class="form-control" id="judul" name="judul" required>
        </div>
        <!-- GANTI BAGIAN INI -->
<div class="mb-3">
    <label for="kategori_id" class="form-label">Pilih Kategori</label>
    <select name="kategori_id" id="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach (\App\Models\Kategori::orderBy('nama_kategori')->get() as $kategori)
            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
        @endforeach
    </select>
</div>
        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection