@extends('layouts.app')

@section('title', 'SMKN 4 Bogor - Galeri Sekolah')

@section('content')
<!-- Hero Section dengan Gambar Latar Belakang -->
<header class="hero-section mt-n4">
    <!-- Overlay untuk membuat teks lebih jelas -->
    <div class="hero-overlay"></div>
    
    <!-- Konten Hero -->
    <div class="container hero-content text-center text-white">
        <h1 class="display-4 fw-bold">Selamat Datang di SMKN 4 Bogor</h1>
        <p class="lead mb-5">
            SMKN 4 BOGOR merupakan salah satu sekolah jenjang SMK berstatus Negeri yang berada di wilayah Kec. Kota Bogor Selatan, Kota Bogor, Jawa Barat.
        </p>
        
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <h5><i class="fas fa-users fa-2x"></i></h5>
                    <p class="stat-number">1.200+</p>
                    <p class="stat-label">Siswa</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <h5><i class="fas fa-chalkboard-teacher fa-2x"></i></h5>
                    <p class="stat-number">80+</p>
                    <p class="stat-label">Guru</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <h5><i class="fas fa-school fa-2x"></i></h5>
                    <p class="stat-number">10+</p>
                    <p class="stat-label">Bangunan</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <h5><i class="fas fa-trophy fa-2x"></i></h5>
                    <p class="stat-number">Banyak</p>
                    <p class="stat-label">Prestasi</p>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    /* Gaya untuk Hero Section */
    .hero-section {
        position: relative;
        height: 100vh; /* Memenuhi tinggi layar */
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        
        /* --- GANTI GAMBAR DI SINI --- */
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset("images/bgk4.jpeg") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    /* Gaya untuk Konten di dalam Hero */
    .hero-content {
        position: relative;
        z-index: 2; /* Memastikan konten berada di atas overlay */
    }

    /* Gaya untuk Kotak Statistik */
    .stat-box {
        background-color: rgba(255, 255, 255, 0.1); /* Latar belakang semi-transparan */
        border-radius: 10px;
        padding: 20px;
        transition: transform 0.3s ease, background-color 0.3s ease;
    }

    /* Efek saat kursor di atas kotak statistik */
    .stat-box:hover {
        transform: translateY(-5px);
        background-color: rgba(255, 255, 255, 0.2);
    }

    .stat-box .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin: 10px 0 5px 0;
    }

    .stat-box .stat-label {
        font-size: 1rem;
        margin: 0;
    }
</style>


{{-- CSS Kustom untuk Halaman Ini --}}
<style>
    /* Gaya untuk Section Agenda (Latar Merah) */
    .section-agenda {
        padding: 60px 0;
        margin-top: 2rem;
    }

    /* Gaya Umum untuk Kartu */
    .custom-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        height: 100%; /* Membuat semua kartu dalam satu baris memiliki tinggi yang sama */
    }
    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }

    /* Gaya untuk Judul Section */
    .section-title {
        font-weight: bold;
        margin-bottom: 2rem;
        position: relative;
        padding-bottom: 10px;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 80px;
        height: 3px;
        background: #007bff; /* Warna biru Bootstrap */
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }
    
    /* Gaya untuk daftar komentar di dalam modal */
    .comments-list {
        max-height: 300px;
        overflow-y: auto;
    }
</style>

{{-- ISI KONTEN HALAMAN --}}

<section class="section-content section-agenda">
    <div class="container text-center">
        <h2><i class="fas fa-calendar-alt"></i> AGENDA SEKOLAH</h2>
        <div class="row">
            @forelse ($agendas as $agenda)  <!-- Gunakan variabel $agendas -->
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-dark bg-opacity-50">
                        <div class="card-body">
                            <h5 class="card-title">{{ $agenda->judul }}</h5>
                            <p class="card-text">{{ \Illuminate\Support\Str::limit($agenda->konten, 100) }}</p>
                            <small>{{ $agenda->tanggal_agenda->format('d F Y') }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-white">Belum ada agenda.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- INFORMASI SEKOLAH --}}
<section class="section-content">
    <div class="container">
        <h2 class="text-center"><i class="fas fa-file-alt"></i> INFORMASI SEKOLAH</h2>
        <div class="row">
            @forelse ($pages as $page) {{-- Pastikan nama variabelnya $pages dan $page --}}
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $page->judul }}</h5>
                            <p class="card-text">{{ \Illuminate\Support\Str::limit($page->konten, 100) }}</p>
                            
                            {{-- PASTIKAN BARIS INI MENGGUNAKAN VARIABEL $page YANG BENAR --}}
                            <a href="{{ route('informasi.show', $page->id) }}" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada halaman.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Galeri Sekolah -->
<section class="section-content bg-light py-5">
    <div class="container text-center">
        <h2 class="section-title"><i class="fas fa-images"></i> GALERI SEKOLAH</h2>
        <div class="row">
            @forelse ($galleries as $galery)
                <div class="col-md-4 mb-4">
                    <div class="card custom-card h-100">
                        @if($galery->fotos->isNotEmpty())
                            {{-- Menggunakan class ratio agar gambar seragam --}}
                            <div class="ratio ratio-4x3">
                                <img src="{{ asset('storage/' . $galery->fotos->first()->file) }}" class="card-img-top object-fit-cover" alt="{{ $galery->judul }}">
                            </div>
                        @else
                            <div class="ratio ratio-4x3">
                                <img src="https://via.placeholder.com/400x300.png?text=Tidak+Ada+Gambar" class="card-img-top object-fit-cover" alt="Placeholder">
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $galery->judul }}</h5>
                            <p class="card-text">{{ $galery->keterangan }}</p>
                            
                            <div class="mt-auto">
                                @if($galery->fotos->isNotEmpty())
                                    <form action="{{ route('like.store', $galery->fotos->first()->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Like ({{ $galery->fotos->first()->likes->count() }})</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#commentModal{{ $galery->fotos->first()->id }}">
                                        Komentar ({{ $galery->fotos->first()->comments->count() }})
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Modal untuk Komentar --}}
                    @if($galery->fotos->isNotEmpty())
                        <div class="modal fade" id="commentModal{{ $galery->fotos->first()->id }}" tabindex="-1" aria-labelledby="commentModalLabel{{ $galery->fotos->first()->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="commentModalLabel{{ $galery->fotos->first()->id }}">Komentar untuk "{{ $galery->judul }}"</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        {{-- Form untuk menambah komentar baru --}}
                                        <form action="{{ route('comment.store', $galery->fotos->first()->id) }}" method="POST" class="mb-4">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="nama_{{ $galery->fotos->first()->id }}" class="form-label">Nama</label>
                                                <input type="text" class="form-control" id="nama_{{ $galery->fotos->first()->id }}" name="nama" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="komentar_{{ $galery->fotos->first()->id }}" class="form-label">Komentar</label>
                                                <textarea class="form-control" id="komentar_{{ $galery->fotos->first()->id }}" name="komentar" rows="3" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                                        </form>

                                        <hr>

                                        {{-- Daftar komentar yang sudah ada --}}
                                        <h6>Komentar Lainnya:</h6>
                                        <div class="comments-list">
                                            @forelse ($galery->fotos->first()->comments as $comment)
                                                <div class="mb-3 p-2 border-bottom">
                                                    <strong>{{ $comment->nama }}</strong>
                                                    <small class="text-muted d-block">{{ $comment->created_at->diffForHumans() }}</small>
                                                    <p class="mb-0 mt-1">{{ $comment->komentar }}</p>
                                                </div>
                                            @empty
                                                <p class="text-muted">Belum ada komentar.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p>Belum ada galeri.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Peta Sekolah -->
<section class="p-5 bg-light">
    <div class="container text-center">
        <h2><i class="fas fa-map-marked-alt"></i> PETA SEKOLAH</h2>
        <div class="ratio ratio-16x9">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.04983961244!2d106.82211897499403!3d-6.640733393353795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1766279885589!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>"
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
@endsection