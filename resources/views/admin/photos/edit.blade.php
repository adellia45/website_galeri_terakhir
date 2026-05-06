@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Edit Foto</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.photos.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Foto</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $photo->judul) }}">
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="file" class="form-control" id="file" name="file">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.photos.index', $gallery->id) }}" class="btn btn-secondary">Batal</a>
                    </div>
                    <div class="col-md-6">
                        <p>Foto Saat Ini:</p>
                        <img src="{{ asset('storage/' . $photo->file) }}" class="img-fluid img-thumbnail" alt="{{ $photo->judul }}">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection