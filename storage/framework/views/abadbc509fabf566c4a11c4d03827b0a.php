

<?php $__env->startSection('title', $page->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h2><?php echo e($page->judul); ?></h2>
        </div>
        <div class="card-body">
            <p><?php echo $page->konten; ?></p>
        </div>
        <div class="card-footer">
            <a href="<?php echo e(route('home')); ?>" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/pages/show.blade.php ENDPATH**/ ?>