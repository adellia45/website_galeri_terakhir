@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    {{-- Header Dashboard --}}
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h4">Dashboard Admin</h1>
        <div class="d-flex align-items-center">
            <span class="me-3">Selamat datang, <strong>{{ Auth::user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Statistik Singkat --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-images fa-2x text-primary"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0">{{ $totalGalleries }}</div>
                            <div class="text-muted small">Total Galeri</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-camera fa-2x text-success"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0">{{ $totalFotos }}</div>
                            <div class="text-muted small">Total Foto</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-file-alt fa-2x text-info"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0">{{ $totalPages }}</div>
                            <div class="text-muted small">Total Halaman</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0">{{ $totalAgendas }}</div>
                            <div class="text-muted small">Total Agenda</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    {{-- Aksi Cepat --}}
    <div class="row mt-4">
        <div class="col-12">
            <h5 class="mb-3">Aksi Cepat</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-images me-1"></i> Kelola Galeri
                </a>
                
                {{-- PERBAIKAN: Link ke daftar foto galeri pertama, jika ada --}}
                @if(App\Models\Gallery::exists())
                    <a href="{{ route('admin.photos.index', App\Models\Gallery::first()->id) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-camera me-1"></i> Kelola Foto
                    </a>
                @else
                    <a href="{{ route('admin.galleries.create') }}" class="btn btn-info btn-sm">
                        <i class="fas fa-plus me-1"></i> Buat Galeri Dulu
                    </a>
                @endif
                
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-file-alt me-1"></i> Manajemen Halaman
                </a>
                
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-tags me-1"></i> Kategori
                </a>
                
                <a href="{{ route('admin.agendas.index') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-calendar-alt me-1"></i> Manajemen Agenda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection