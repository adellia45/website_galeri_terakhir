

<?php $__env->startSection('title', 'Tambah Foto ke Galeri: ' . $gallery->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Tambah Foto Baru</h3>
            <p class="text-muted mb-0">Galeri: <strong><?php echo e($gallery->judul); ?></strong></p>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.photos.store', $gallery->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label for="file" class="form-label">Pilih Foto</label>
                    <input type="file" class="form-control" id="file" name="file" required>
                </div>
                <div class="mb-3">
    <label for="kategori_id" class="form-label">Pilih Kategori</label>
    <select name="kategori_id" id="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        <?php $__currentLoopData = \App\Models\Kategori::orderBy('nama_kategori')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kategori->id); ?>"><?php echo e($kategori->nama_kategori); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

                <!-- Cari bagian ini di form Anda -->
<div class="mb-3">
    <label for="judul" class="form-label">Judul Foto</label>
    <input type="text" class="form-control" id="judul" name="judul" required>
</div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload Foto
                </button>
                <a href="<?php echo e(route('admin.photos.index', $gallery->id)); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/photos/create.blade.php ENDPATH**/ ?>