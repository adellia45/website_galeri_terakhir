@extends('layouts.app')

@section('title', 'Tambah Halaman Baru')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tambah Halaman Baru</h1>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">← Kembali ke Daftar Halaman</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.pages.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Halaman</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten</label>
                    <textarea class="form-control" id="konten" name="konten" rows="15" required>{{ old('konten') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Halaman
                </button>
            </form>
        </div>
    </div>
</div>
@endsection