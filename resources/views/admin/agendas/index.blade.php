@extends('layouts.app')

@section('title', 'Manajemen Agenda Sekolah')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Agenda</h1>
        <a href="{{ route('admin.agendas.create') }}" class="btn btn-primary">+ Tambah Agenda Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal Agenda</th>
                            <th>Tempat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($agendas as $agenda)
                            <tr>
                                <td>{{ $agenda->judul }}</td>
                                <td>{{ $agenda->tanggal_agenda->format('d M Y') }}</td>
                                <td>{{ $agenda->tempat ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.agendas.edit', $agenda->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.agendas.destroy', $agenda->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada agenda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination Links -->
            {{ $agendas->links() }}
        </div>
    </div>
</div>
@endsection