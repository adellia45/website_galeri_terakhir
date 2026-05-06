@extends('layouts.app')

@section('title', 'Ekstrakurikuler SMKN 4 Bogor')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1><i class="fas fa-running"></i> Ekstrakurikuler, Organisasi, & Komunitas</h1>
        <p class="lead">Wadah untuk mengembangkan bakat, minat, dan kepribadian siswa SMKN 4 Bogor.</p>
    </div>

    {{-- SECTION EKSTRAKURIKULER --}}
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-star"></i> Ekstrakurikuler</h2>
        <div class="row">
            @forelse ($ekstrakurikuler as $ekstra)
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card h-100 shadow-sm ekstrakurikuler-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="{{ $ekstra->ikon }} text-primary"></i> {{ $ekstra->nama }}</h5>
                            <p class="card-text flex-grow-1">{{ $ekstra->penjelasan }}</p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> {{ $ekstra->pembina ?? $ekstra->pelatih ?? 'Pembina/Pelatih' }}</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-primary rounded-pill">{{ $ekstra->jumlah_anggota }}</span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong>{{ $ekstra->jadwal }}</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data ekstrakurikuler.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- SECTION ORGANISASI --}}
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-users"></i> Organisasi Siswa</h2>
        <div class="row">
            @forelse ($organisasi as $org)
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm organisasi-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="{{ $org->ikon }} text-success"></i> {{ $org->nama }}</h5>
                            <p class="card-text flex-grow-1">{{ $org->penjelasan }}</p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> Pembina</small>
                                    <strong>{{ $org->pembina }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-success rounded-pill">{{ $org->jumlah_anggota }}</span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong>{{ $org->jadwal }}</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data organisasi.</div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- SECTION KOMUNITAS --}}
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-users-cog"></i> Komunitas Siswa</h2>
        <div class="row">
            @forelse ($komunitas as $kom)
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm komunitas-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="{{ $kom->ikon }} text-warning"></i> {{ $kom->nama }}</h5>
                            <p class="card-text flex-grow-1">{{ $kom->penjelasan }}</p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> {{ $kom->pembina ?? $kom->pelatih ?? 'Pembina/Pelatih' }}</small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-warning text-dark rounded-pill">{{ $kom->jumlah_anggota }}</span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong>{{ $kom->jadwal }}</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data komunitas.</div>
                </div>
            @endforelse
        </div>
    </section>
</div>

{{-- Tambahkan CSS khusus untuk halaman ini --}}
@push('styles')
<style>
    .section-title {
        font-weight: bold;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }
    .ekstrakurikuler-card .card-title { color: #0d6efd; }
    .organisasi-card .card-title { color: #198754; }
    .komunitas-card .card-title { color: #ffc107; }
    .card {
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endpush
@endsection