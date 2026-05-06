@extends('layouts.app')

@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST">
        @csrf
        @isset($category)
            @method('PUT')
        @endisset
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Kategori</label>
            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', isset($category) ? $category->judul : '') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection