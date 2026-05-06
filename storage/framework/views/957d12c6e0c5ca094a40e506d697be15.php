

<?php $__env->startSection('title', 'SMKN 4 Bogor - Galeri Sekolah'); ?>

<?php $__env->startSection('content'); ?>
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
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo e(asset("images/bgk4.jpeg")); ?>');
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



<section class="section-content section-agenda">
    <div class="container text-center">
        <h2><i class="fas fa-calendar-alt"></i> AGENDA SEKOLAH</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>  <!-- Gunakan variabel $agendas -->
                <div class="col-md-4 mb-3">
                    <div class="card text-white bg-dark bg-opacity-50">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($agenda->judul); ?></h5>
                            <p class="card-text"><?php echo e(\Illuminate\Support\Str::limit($agenda->konten, 100)); ?></p>
                            <small><?php echo e($agenda->tanggal_agenda->format('d F Y')); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-white">Belum ada agenda.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


<section class="section-content">
    <div class="container">
        <h2 class="text-center"><i class="fas fa-file-alt"></i> INFORMASI SEKOLAH</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> 
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($page->judul); ?></h5>
                            <p class="card-text"><?php echo e(\Illuminate\Support\Str::limit($page->konten, 100)); ?></p>
                            
                            
                            <a href="<?php echo e(route('informasi.show', $page->id)); ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>Belum ada halaman.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Galeri Sekolah -->
<section class="section-content bg-light py-5">
    <div class="container text-center">
        <h2 class="section-title"><i class="fas fa-images"></i> GALERI SEKOLAH</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4 mb-4">
                    <div class="card custom-card h-100">
                        <?php if($galery->fotos->isNotEmpty()): ?>
                            
                            <div class="ratio ratio-4x3">
                                <img src="<?php echo e(asset('storage/' . $galery->fotos->first()->file)); ?>" class="card-img-top object-fit-cover" alt="<?php echo e($galery->judul); ?>">
                            </div>
                        <?php else: ?>
                            <div class="ratio ratio-4x3">
                                <img src="https://via.placeholder.com/400x300.png?text=Tidak+Ada+Gambar" class="card-img-top object-fit-cover" alt="Placeholder">
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo e($galery->judul); ?></h5>
                            <p class="card-text"><?php echo e($galery->keterangan); ?></p>
                            
                            <div class="mt-auto">
                                <?php if($galery->fotos->isNotEmpty()): ?>
                                    <form action="<?php echo e(route('like.store', $galery->fotos->first()->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Like (<?php echo e($galery->fotos->first()->likes->count()); ?>)</button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#commentModal<?php echo e($galery->fotos->first()->id); ?>">
                                        Komentar (<?php echo e($galery->fotos->first()->comments->count()); ?>)
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($galery->fotos->isNotEmpty()): ?>
                        <div class="modal fade" id="commentModal<?php echo e($galery->fotos->first()->id); ?>" tabindex="-1" aria-labelledby="commentModalLabel<?php echo e($galery->fotos->first()->id); ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="commentModalLabel<?php echo e($galery->fotos->first()->id); ?>">Komentar untuk "<?php echo e($galery->judul); ?>"</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        
                                        <form action="<?php echo e(route('comment.store', $galery->fotos->first()->id)); ?>" method="POST" class="mb-4">
                                            <?php echo csrf_field(); ?>
                                            <div class="mb-3">
                                                <label for="nama_<?php echo e($galery->fotos->first()->id); ?>" class="form-label">Nama</label>
                                                <input type="text" class="form-control" id="nama_<?php echo e($galery->fotos->first()->id); ?>" name="nama" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="komentar_<?php echo e($galery->fotos->first()->id); ?>" class="form-label">Komentar</label>
                                                <textarea class="form-control" id="komentar_<?php echo e($galery->fotos->first()->id); ?>" name="komentar" rows="3" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
                                        </form>

                                        <hr>

                                        
                                        <h6>Komentar Lainnya:</h6>
                                        <div class="comments-list">
                                            <?php $__empty_2 = true; $__currentLoopData = $galery->fotos->first()->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                <div class="mb-3 p-2 border-bottom">
                                                    <strong><?php echo e($comment->nama); ?></strong>
                                                    <small class="text-muted d-block"><?php echo e($comment->created_at->diffForHumans()); ?></small>
                                                    <p class="mb-0 mt-1"><?php echo e($comment->komentar); ?></p>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                <p class="text-muted">Belum ada komentar.</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p>Belum ada galeri.</p>
            <?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/home.blade.php ENDPATH**/ ?>