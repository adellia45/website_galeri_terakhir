@extends('layouts.app')

@section('title', 'Edit Agenda')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Agenda</h1>
        <a href="{{ route('admin.agendas.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.agendas.update', $agenda->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="judul" class="form-label">Judul Agenda</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $agenda->judul) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_agenda" class="form-label">Tanggal Agenda</label>
                        <input type="date" class="form-control" id="tanggal_agenda" name="tanggal_agenda" value="{{ old('tanggal_agenda', $agenda->tanggal_agenda->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="tempat" class="form-label">Tempat</label>
                    <input type="text" class="form-control" id="tempat" name="tempat" value="{{ old('tempat', $agenda->tempat) }}">
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten</label>
                    <textarea class="form-control" id="konten" name="konten" rows="5" required>{{ old('konten', $agenda->konten) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Perbarui Agenda</button>
            </form>
        </div>
    </div>
</div>
@endsection