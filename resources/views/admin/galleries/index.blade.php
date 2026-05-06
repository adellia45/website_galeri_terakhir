@extends('layouts.app')

@section('title', 'Daftar Galeri')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Galeri</h1>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">+ Tambah Galeri Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Galeri</th>
                <th>Kategori Terkait</th> <!-- GANTI HEADER -->
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($galleries as $gallery)
                <tr>
                    <td>{{ $gallery->id }}</td>
                    <td>{{ $gallery->judul }}</td>
                    <td>{{ $gallery->kategori->nama_kategori ?? 'Tidak ada kategori' }}</td> <!-- GANTI ISI KOLOM -->
                    <td>
                        <a href="{{ route('admin.galleries.edit', $gallery->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{ route('admin.photos.index', $gallery->id) }}" class="btn btn-sm btn-info">Kelola Foto</a>
                        <form action="{{ route('admin.galleries.destroy', $gallery->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus Galeri</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Tidak ada data galeri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection