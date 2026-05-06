@extends('layouts.app')

@section('title', 'SMKN 4 Bogor - Guru dan Staff')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Guru dan Staff</h1>
            <p class="lead">Berikut adalah daftar guru dan staff tenaga kependidikan di SMKN 4 Bogor.</p>
            
            <div class="row">
                @forelse ($guruDanStaff as $guru)
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $guru->foto }}" class="card-img-top" alt="Foto {{ $guru->nama }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $guru->nama }}</h5>
                                <p class="card-text">
                                    <strong>NIP:</strong> {{ $guru->nip }}<br>
                                    <strong>Jabatan:</strong> {{ $guru->jabatan }}<br>
                                    @if($guru->mapel !== '-')
                                        <strong>Mata Pelajaran:</strong> {{ $guru->mapel }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info" role="alert">
                            Belum ada data guru dan staff yang tersedia.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection