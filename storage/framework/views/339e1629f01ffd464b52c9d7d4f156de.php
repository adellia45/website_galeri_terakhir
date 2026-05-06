

<?php $__env->startSection('title', 'Ekstrakurikuler SMKN 4 Bogor'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1><i class="fas fa-running"></i> Ekstrakurikuler, Organisasi, & Komunitas</h1>
        <p class="lead">Wadah untuk mengembangkan bakat, minat, dan kepribadian siswa SMKN 4 Bogor.</p>
    </div>

    
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-star"></i> Ekstrakurikuler</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $ekstrakurikuler; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ekstra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card h-100 shadow-sm ekstrakurikuler-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="<?php echo e($ekstra->ikon); ?> text-primary"></i> <?php echo e($ekstra->nama); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo e($ekstra->penjelasan); ?></p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> <?php echo e($ekstra->pembina ?? $ekstra->pelatih ?? 'Pembina/Pelatih'); ?></small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-primary rounded-pill"><?php echo e($ekstra->jumlah_anggota); ?></span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong><?php echo e($ekstra->jadwal); ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data ekstrakurikuler.</div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-users"></i> Organisasi Siswa</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $organisasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $org): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm organisasi-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="<?php echo e($org->ikon); ?> text-success"></i> <?php echo e($org->nama); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo e($org->penjelasan); ?></p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> Pembina</small>
                                    <strong><?php echo e($org->pembina); ?></strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-success rounded-pill"><?php echo e($org->jumlah_anggota); ?></span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong><?php echo e($org->jadwal); ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data organisasi.</div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="mb-5">
        <h2 class="section-title"><i class="fas fa-users-cog"></i> Komunitas Siswa</h2>
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $komunitas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100 shadow-sm komunitas-card">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><i class="<?php echo e($kom->ikon); ?> text-warning"></i> <?php echo e($kom->nama); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo e($kom->penjelasan); ?></p>
                            <ul class="list-group list-group-flush mt-auto">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-user-tie"></i> <?php echo e($kom->pembina ?? $kom->pelatih ?? 'Pembina/Pelatih'); ?></small>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <small><i class="fas fa-users"></i> Anggota</small>
                                    <span class="badge bg-warning text-dark rounded-pill"><?php echo e($kom->jumlah_anggota); ?></span>
                                </li>
                                <li class="list-group-item">
                                    <small><i class="fas fa-calendar-alt"></i> Jadwal</small><br>
                                    <strong><?php echo e($kom->jadwal); ?></strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">Belum ada data komunitas.</div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>


<?php $__env->startPush('styles'); ?>
<style>
    .section-title {
        font-weight: bold;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }
    .ekstrakurikuler-card .card-title { color: #0d6efd; }
    .organisasi-card .card-title { color: #198754; }
    .komunitas-card .card-title { color: #ffc107; }
    .card {
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/ekstrakurikuler.blade.php ENDPATH**/ ?>