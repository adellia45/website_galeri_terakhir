

<?php $__env->startSection('title', 'SMKN 4 Bogor - Guru dan Staff'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Guru dan Staff</h1>
            <p class="lead">Berikut adalah daftar guru dan staff tenaga kependidikan di SMKN 4 Bogor.</p>
            
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $guruDanStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo e($guru->foto); ?>" class="card-img-top" alt="Foto <?php echo e($guru->nama); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo e($guru->nama); ?></h5>
                                <p class="card-text">
                                    <strong>NIP:</strong> <?php echo e($guru->nip); ?><br>
                                    <strong>Jabatan:</strong> <?php echo e($guru->jabatan); ?><br>
                                    <?php if($guru->mapel !== '-'): ?>
                                        <strong>Mata Pelajaran:</strong> <?php echo e($guru->mapel); ?>

                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="alert alert-info" role="alert">
                            Belum ada data guru dan staff yang tersedia.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/guru.blade.php ENDPATH**/ ?>