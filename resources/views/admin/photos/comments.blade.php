@extends('layouts.app')

@section('title', 'Daftar Komentar untuk Foto')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Komentar</h1>
        <a href="{{ route('admin.photos.index', $photo->galery_id) }}" class="btn btn-secondary">← Kembali ke Kelola Foto</a>
    </div>

    <div class="card">
        <div class="card-header">
            Foto: {{ $photo->galery->judul }}
        </div>
        <div class="card-body">
            <img src="{{ asset('storage/' . $photo->file) }}" class="img-fluid mb-3" style="max-width: 300px;">
            <h5>Daftar Komentar:</h5>
            <ul class="list-group">
                @forelse ($photo->comments as $comment)
                    <li class="list-group-item">
                        <strong>Nama:</strong> {{ $comment->nama }} <br>
                        <strong>Komentar:</strong> {{ $comment->komentar }} <br>
                        <small>Waktu: {{ $comment->created_at->format('d M Y, H:i') }}</small>
                    </li>
                @empty
                    <li class="list-group-item">Belum ada komentar.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection