

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h4">Dashboard Admin</h1>
        <div class="d-flex align-items-center">
            <span class="me-3">Selamat datang, <strong><?php echo e(Auth::user()->name); ?></strong></span>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-images fa-2x text-primary"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0"><?php echo e($totalGalleries); ?></div>
                            <div class="text-muted small">Total Galeri</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-camera fa-2x text-success"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0"><?php echo e($totalFotos); ?></div>
                            <div class="text-muted small">Total Foto</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-file-alt fa-2x text-info"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0"><?php echo e($totalPages); ?></div>
                            <div class="text-muted small">Total Halaman</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                        </div>
                        <div class="col-10">
                            <div class="h5 mb-0"><?php echo e($totalAgendas); ?></div>
                            <div class="text-muted small">Total Agenda</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    
    <div class="row mt-4">
        <div class="col-12">
            <h5 class="mb-3">Aksi Cepat</h5>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('admin.galleries.index')); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-images me-1"></i> Kelola Galeri
                </a>
                
                
                <?php if(App\Models\Gallery::exists()): ?>
                    <a href="<?php echo e(route('admin.photos.index', App\Models\Gallery::first()->id)); ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-camera me-1"></i> Kelola Foto
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('admin.galleries.create')); ?>" class="btn btn-info btn-sm">
                        <i class="fas fa-plus me-1"></i> Buat Galeri Dulu
                    </a>
                <?php endif; ?>
                
                <a href="<?php echo e(route('admin.pages.index')); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-file-alt me-1"></i> Manajemen Halaman
                </a>
                
                <a href="<?php echo e(route('admin.kategori.index')); ?>" class="btn btn-warning btn-sm">
                    <i class="fas fa-tags me-1"></i> Kategori
                </a>
                
                <a href="<?php echo e(route('admin.agendas.index')); ?>" class="btn btn-success btn-sm">
                    <i class="fas fa-calendar-alt me-1"></i> Manajemen Agenda
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>