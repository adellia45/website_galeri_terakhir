@extends('layouts.app')

@section('title', 'Manajemen Foto Galeri: ' . $gallery->judul)

@section('content')
<div class="container mt-5">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Foto: {{ $gallery->judul }}</h1>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">← Kembali ke Daftar Galeri</a>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tombol untuk Menambah Foto Baru -->
    <div class="mb-4">
        <a href="{{ route('admin.photos.create', $gallery->id) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Foto Baru
        </a>
    </div>

    <!-- Daftar Foto dalam Galeri -->
    <div class="row">
        @forelse ($gallery->fotos as $photo)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <!-- Gambar Foto -->
                    <img src="{{ asset('storage/' . $photo->file) }}" class="card-img-top" alt="{{ $photo->judul ?? 'Foto' }}">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $photo->judul ?? 'Tanpa Judul' }}</h5>
                        
                        <!-- Daftar Komentar untuk Foto Ini -->
                        <div class="mt-auto">
                            <h6>Komentar ({{ $photo->comments->count() }})</h6>
                            <div class="comments-list" style="max-height: 150px; overflow-y: auto;">
                                @forelse ($photo->comments as $comment)
                                    <div class="mb-2 p-2 border-bottom">
                                        <strong>{{ $comment->nama }}</strong>
                                        <small class="text-muted d-block">{{ $comment->created_at->diffForHumans() }}</small>
                                        <p class="mb-0">{{ $comment->komentar }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted">Belum ada komentar.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="mt-3 d-flex justify-content-between">
                            <!-- Form Hapus Foto -->
                             <a href="{{ route('admin.photos.edit', $photo->id) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>

                            <form action="{{ route('admin.photos.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Galeri ini belum memiliki foto. Silakan tambahkan foto baru.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection