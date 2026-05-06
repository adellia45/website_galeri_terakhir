

<?php $__env->startSection('title', 'SMKN 4 Bogor - Berita'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Berita Terkini</h1>
            
            <div class="row">
                <?php $__empty_1 = true; $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="<?php echo e($item->gambar); ?>" class="card-img-top" alt="<?php echo e($item->judul); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo e($item->judul); ?></h5>
                                <p class="card-text"><?php echo e(Str::limit($item->konten, 100)); ?></p>
                                <div class="mt-auto">
                                    <small class="text-muted"><?php echo e($item->created_at->format('d M Y')); ?></small>
                                    <div class="mt-2">
                                        <a href="<?php echo e(route('berita.show', $item->id)); ?>" class="btn btn-primary">Baca Selengkapnya</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="alert alert-info">Belum ada berita.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/berita.blade.php ENDPATH**/ ?>