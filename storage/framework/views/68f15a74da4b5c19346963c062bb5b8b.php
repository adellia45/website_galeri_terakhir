

<?php $__env->startSection('title', 'Tambah Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <h1>Tambah Galeri Baru</h1>

    <form action="<?php echo e(route('admin.galleries.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Galeri</label>
            <input type="text" class="form-control" id="judul" name="judul" required>
        </div>
        <!-- GANTI BAGIAN INI -->
<div class="mb-3">
    <label for="kategori_id" class="form-label">Pilih Kategori</label>
    <select name="kategori_id" id="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        <?php $__currentLoopData = \App\Models\Kategori::orderBy('nama_kategori')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($kategori->id); ?>"><?php echo e($kategori->nama_kategori); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?php echo e(route('admin.galleries.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/galleries/create.blade.php ENDPATH**/ ?>