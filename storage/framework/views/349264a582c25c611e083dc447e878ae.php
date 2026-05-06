

<?php $__env->startSection('title', $beritaItem->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <article>
                <header class="mb-4">
                    <h1 class="fw-bold"><?php echo e($beritaItem->judul); ?></h1>
                    <p class="text-muted"><?php echo e($beritaItem->created_at->format('d F Y')); ?></p>
                </header>
                
                <img src="<?php echo e($beritaItem->gambar); ?>" class="img-fluid rounded mb-4" alt="<?php echo e($beritaItem->judul); ?>">
                
                <div class="article-content">
                    <p><?php echo e($beritaItem->konten); ?></p>
                </div>
                
                <footer class="mt-5">
                    <a href="<?php echo e(route('berita')); ?>" class="btn btn-secondary">&larr; Kembali ke Beranda Berita</a>
                </footer>
            </article>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/berita/show.blade.php ENDPATH**/ ?>