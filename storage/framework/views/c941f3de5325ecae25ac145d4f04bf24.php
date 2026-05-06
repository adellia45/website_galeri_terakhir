

<?php $__env->startSection('title', 'Daftar Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Galeri</h1>
        <a href="<?php echo e(route('admin.galleries.create')); ?>" class="btn btn-primary">+ Tambah Galeri Baru</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul Galeri</th>
                <th>Kategori Terkait</th> <!-- GANTI HEADER -->
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($gallery->id); ?></td>
                    <td><?php echo e($gallery->judul); ?></td>
                    <td><?php echo e($gallery->kategori->nama_kategori ?? 'Tidak ada kategori'); ?></td> <!-- GANTI ISI KOLOM -->
                    <td>
                        <a href="<?php echo e(route('admin.galleries.edit', $gallery->id)); ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo e(route('admin.photos.index', $gallery->id)); ?>" class="btn btn-sm btn-info">Kelola Foto</a>
                        <form action="<?php echo e(route('admin.galleries.destroy', $gallery->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus galeri ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus Galeri</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4">Tidak ada data galeri.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/galleries/index.blade.php ENDPATH**/ ?>