@extends('layouts.app')

@section('title', 'SMKN 4 Bogor - Berita')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Berita Terkini</h1>
            
            <div class="row">
                @forelse ($berita as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ $item->gambar }}" class="card-img-top" alt="{{ $item->judul }}">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="card-text">{{ Str::limit($item->konten, 100) }}</p>
                                <div class="mt-auto">
                                    <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                                    <div class="mt-2">
                                        <a href="{{ route('berita.show', $item->id) }}" class="btn btn-primary">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Belum ada berita.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection