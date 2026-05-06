@extends('layouts.app')

@section('title', 'Edit Galeri')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Galeri</h1>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <form action="{{ route('admin.galleries.update', $gallery->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Galeri</label>
            <input type="text" class="form-control" id="judul" name="judul" value="{{ $gallery->judul }}" required>
        </div>
        <div class="mb-3">
            <label for="post_id" class="form-label">Post Terkait</label>
            <select class="form-select" id="post_id" name="post_id" required>
                <option value="">-- Pilih Post --</option>
                @foreach ($posts as $post)
                    <option value="{{ $post->id }}" {{ $gallery->post_id == $post->id ? 'selected' : '' }}>{{ $post->judul }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ $gallery->keterangan }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection