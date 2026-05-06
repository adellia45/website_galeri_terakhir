

<?php $__env->startSection('title', 'Tambah Halaman Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tambah Halaman Baru</h1>
        <a href="<?php echo e(route('admin.pages.index')); ?>" class="btn btn-secondary">← Kembali ke Daftar Halaman</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('admin.pages.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Halaman</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e(old('judul')); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten</label>
                    <textarea class="form-control" id="konten" name="konten" rows="15" required><?php echo e(old('konten')); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Halaman
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/pages/create.blade.php ENDPATH**/ ?>