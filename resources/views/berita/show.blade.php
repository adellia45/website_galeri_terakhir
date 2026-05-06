@extends('layouts.app')

@section('title', $beritaItem->judul)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <article>
                <header class="mb-4">
                    <h1 class="fw-bold">{{ $beritaItem->judul }}</h1>
                    <p class="text-muted">{{ $beritaItem->created_at->format('d F Y') }}</p>
                </header>
                
                <img src="{{ $beritaItem->gambar }}" class="img-fluid rounded mb-4" alt="{{ $beritaItem->judul }}">
                
                <div class="article-content">
                    <p>{{ $beritaItem->konten }}</p>
                </div>
                
                <footer class="mt-5">
                    <a href="{{ route('berita') }}" class="btn btn-secondary">&larr; Kembali ke Beranda Berita</a>
                </footer>
            </article>
        </div>
    </div>
</div>
@endsection