

<?php $__env->startSection('title', 'Manajemen Foto Galeri: ' . $gallery->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Foto: <?php echo e($gallery->judul); ?></h1>
        <a href="<?php echo e(route('admin.galleries.index')); ?>" class="btn btn-secondary">← Kembali ke Daftar Galeri</a>
    </div>

    <!-- Notifikasi Sukses -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Tombol untuk Menambah Foto Baru -->
    <div class="mb-4">
        <a href="<?php echo e(route('admin.photos.create', $gallery->id)); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Foto Baru
        </a>
    </div>

    <!-- Daftar Foto dalam Galeri -->
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $gallery->fotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <!-- Gambar Foto -->
                    <img src="<?php echo e(asset('storage/' . $photo->file)); ?>" class="card-img-top" alt="<?php echo e($photo->judul ?? 'Foto'); ?>">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo e($photo->judul ?? 'Tanpa Judul'); ?></h5>
                        
                        <!-- Daftar Komentar untuk Foto Ini -->
                        <div class="mt-auto">
                            <h6>Komentar (<?php echo e($photo->comments->count()); ?>)</h6>
                            <div class="comments-list" style="max-height: 150px; overflow-y: auto;">
                                <?php $__empty_2 = true; $__currentLoopData = $photo->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                    <div class="mb-2 p-2 border-bottom">
                                        <strong><?php echo e($comment->nama); ?></strong>
                                        <small class="text-muted d-block"><?php echo e($comment->created_at->diffForHumans()); ?></small>
                                        <p class="mb-0"><?php echo e($comment->komentar); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                    <p class="text-muted">Belum ada komentar.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="mt-3 d-flex justify-content-between">
                            <!-- Form Hapus Foto -->
                             <a href="<?php echo e(route('admin.photos.edit', $photo->id)); ?>" class="btn btn-warning btn-sm">
            <i class="fas fa-edit"></i> Edit
        </a>

                            <form action="<?php echo e(route('admin.photos.destroy', $photo->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?');">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Galeri ini belum memiliki foto. Silakan tambahkan foto baru.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/photos/index.blade.php ENDPATH**/ ?>