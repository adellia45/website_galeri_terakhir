@extends('layouts.app')

@section('title', 'Galeri - SMKN 4 Bogor')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1><i class="fas fa-images"></i> Galeri Kegiatan</h1>
        <p class="lead">Dokumentasi berbagai kegiatan dan prestasi siswa-siswi SMKN 4 Bogor.</p>
    </div>

    <div class="row g-4">
        @forelse ($galleries as $gallery)
            @forelse ($gallery->fotos as $foto)
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="card gallery-card h-100 shadow-sm">
                        {{-- Gambar yang bisa diklik untuk memperbesar --}}
                        <a href="{{ asset('storage/' . $foto->file) }}" data-bs-toggle="modal" data-bs-target="#photoModal{{ $foto->id }}">
                            <img src="{{ asset('storage/' . $foto->file) }}" class="card-img-top gallery-img" alt="{{ $foto->judul ?? 'Foto' }}">
                        </a>
                        <div class="card-body text-center">
                            <small class="text-muted">{{ $gallery->judul }}</small>
                        </div>
                    </div>
                </div>

                {{-- Modal untuk memperbesar foto --}}
                <div class="modal fade" id="photoModal{{ $foto->id }}" tabindex="-1" aria-labelledby="photoModalLabel{{ $foto->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="photoModalLabel{{ $foto->id }}">{{ $foto->judul ?? 'Foto' }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $foto->file) }}" class="img-fluid" alt="{{ $foto->judul ?? 'Foto' }}">
                                <p class="mt-2 mb-0"><strong>Galeri:</strong> {{ $gallery->judul }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Tidak perlu menampilkan apa-apa di sini karena loop galeri utama akan menanganinya --}}
            @endforelse
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4>Belum Ada Foto</h4>
                    <p>Belum ada foto yang ditambahkan ke galeri. Silakan kunjungi kembali lain waktu.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

{{-- Tambahkan CSS khusus untuk halaman galeri --}}
@push('styles')
<style>
    .gallery-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .gallery-card:hover .gallery-img {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .gallery-card {
        overflow: hidden; /* Memastikan gambar yang diperbesar tidak keluar dari card */
        cursor: pointer;
    }
</style>
@endpush
@endsection