@extends('layouts.app')

@section('title', 'SMKN 4 Bogor - Kontak')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Kontak Kami</h1>
            <p class="lead">Hubungi kami untuk informasi lebih lanjut mengenai SMKN 4 Bogor.</p>
        </div>
    </div>
    
    <div class="row mt-4">
        <!-- Contact Information -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Informasi Kontak</h5>
                    <div class="mb-3">
                        <h6><i class="fas fa-map-marker-alt me-2"></i>Alamat</h6>
                        <p>{{ $kontakInfo->alamat }}</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-phone me-2"></i>Telepon</h6>
                        <p>{{ $kontakInfo->telepon }}</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-envelope me-2"></i>Email</h6>
                        <p>{{ $kontakInfo->email }}</p>
                    </div>
                    <div class="mb-3">
                        <h6><i class="fas fa-clock me-2"></i>Jam Operasional</h6>
                        <p>{{ $kontakInfo->jam_operasional }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Hubungi Kami</h5>
                    
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('kontak.send') }}" method="POST">
                        @csrf
                        
                        <!-- Name Field -->
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Email Field -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Subject Field -->
                        <div class="mb-3">
                            <label for="subjek" class="form-label">Subjek</label>
                            <input type="text" class="form-control @error('subjek') is-invalid @enderror" id="subjek" name="subjek" value="{{ old('subjek') }}" required>
                            @error('subjek')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Message Field -->
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="5" required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection