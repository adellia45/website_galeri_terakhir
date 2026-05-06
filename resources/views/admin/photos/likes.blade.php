@extends('layouts.app')

@section('title', 'Daftar Komentar untuk Foto')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Komentar</h1>
        <a href="{{ route('admin.photos.index', $photo->galery_id) }}" class="btn btn-secondary">← Kembali ke Foto</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">{{ $photo->galery->judul }}</h5>
        </div>
        <div class="card-body">
            <img src="{{ asset('storage/' . $photo->file) }}" class="img-fluid mb-3" alt="{{ $photo->galery->judul }}">
            
            <h3 class="mt-4">Komentar</h3>
            
            @forelse ($comments as $comment)
                <div class="media">
                    <img src="https://via.placeholder.com/50x50.png" class="mr-3 rounded-circle" alt="User Avatar">
                    <div class="media-body">
                        <h5 class="mt-0">{{ $comment->nama }}</h5>
                        <p>{{ $comment->komentar }}</p>
                        <small class="text-muted">{{ $comment->created_at->format('d M Y, H:i') }}</small>
                    </div>
                </div>
            @empty
                <p>Belum ada komentar untuk foto ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection