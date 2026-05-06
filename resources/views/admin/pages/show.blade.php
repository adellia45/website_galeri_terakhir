@extends('layouts.app')

@section('title', $page->judul)

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2>{{ $page->judul }}</h2>
        </div>
        <div class="card-body">
            <p>{!! $page->konten !!}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection