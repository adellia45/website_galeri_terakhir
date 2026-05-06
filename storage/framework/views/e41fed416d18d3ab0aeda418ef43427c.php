

<?php $__env->startSection('title', 'Tambah Agenda Baru'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tambah Agenda Baru</h1>
        <a href="<?php echo e(route('admin.agendas.index')); ?>" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('admin.agendas.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="judul" class="form-label">Judul Agenda</label>
                        <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e(old('judul')); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_agenda" class="form-label">Tanggal Agenda</label>
                        <input type="date" class="form-control" id="tanggal_agenda" name="tanggal_agenda" value="<?php echo e(old('tanggal_agenda')); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="tempat" class="form-label">Tempat</label>
                    <input type="text" class="form-control" id="tempat" name="tempat" value="<?php echo e(old('tempat')); ?>">
                </div>
                <div class="mb-3">
                    <label for="konten" class="form-label">Konten</label>
                    <textarea class="form-control" id="konten" name="konten" rows="5" required><?php echo e(old('konten')); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Agenda</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/agendas/create.blade.php ENDPATH**/ ?>