@extends('layouts.app')

@section('title', 'SMKN 4 Bogor - Jurusan')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Jurusan</h1>
            <p class="lead">SMKN 4 Bogor menyediakan berbagai pilihan jurusan unggulan untuk menyiapkan siswa menjadi tenaga ahli yang siap kerja.</p>
            
            <div class="row">
                @forelse ($daftarJurusan as $jurusan)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $jurusan->gambar }}" class="card-img-top" alt="Gambar {{ $jurusan->nama }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $jurusan->nama }}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">{{ $jurusan->singkatan }}</h6>
                                <p class="card-text">{{ $jurusan->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info" role="alert">
                            Belum ada data jurusan yang tersedia.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection