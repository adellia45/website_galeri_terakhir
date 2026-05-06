

<?php $__env->startSection('title', 'SMKN 4 Bogor - Jurusan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Jurusan</h1>
            <p class="lead">SMKN 4 Bogor menyediakan berbagai pilihan jurusan unggulan untuk menyiapkan siswa menjadi tenaga ahli yang siap kerja.</p>
            
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $daftarJurusan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jurusan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo e($jurusan->gambar); ?>" class="card-img-top" alt="Gambar <?php echo e($jurusan->nama); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo e($jurusan->nama); ?></h5>
                                <h6 class="card-subtitle mb-2 text-muted"><?php echo e($jurusan->singkatan); ?></h6>
                                <p class="card-text"><?php echo e($jurusan->deskripsi); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="alert alert-info" role="alert">
                            Belum ada data jurusan yang tersedia.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/jurusan.blade.php ENDPATH**/ ?>