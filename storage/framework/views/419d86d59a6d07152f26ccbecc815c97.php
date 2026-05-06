

<?php $__env->startSection('title', 'Edit Foto'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h3>Edit Foto</h3>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.photos.update', $photo->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Foto</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo e(old('judul', $photo->judul)); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Ganti Foto (Kosongkan jika tidak ingin mengubah)</label>
                            <input type="file" class="form-control" id="file" name="file">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="<?php echo e(route('admin.photos.index', $gallery->id)); ?>" class="btn btn-secondary">Batal</a>
                    </div>
                    <div class="col-md-6">
                        <p>Foto Saat Ini:</p>
                        <img src="<?php echo e(asset('storage/' . $photo->file)); ?>" class="img-fluid img-thumbnail" alt="<?php echo e($photo->judul); ?>">
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/photos/edit.blade.php ENDPATH**/ ?>