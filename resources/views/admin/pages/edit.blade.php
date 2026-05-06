@extends('layouts.app')

@section('title', 'Edit Halaman')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Halaman: {{ $page->judul }}</h1>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">← Kembali ke Daftar Halaman</a>
    </div>

    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Halaman</label>
            <!-- PERBAIKAN: Tampilkan judul lama jika ada, jika tidak tampilkan judul dari database -->
            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $page->judul) }}" required>
        </div>
        <div class="mb-3">
            <label for="konten" class="form-label">Konten</label>
            <!-- PERBAIKAN: Tampilkan konten lama jika ada, jika tidak tampilkan konten dari database -->
            <textarea class="form-control" id="konten" name="konten" required>{{ old('konten', $page->konten) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection