<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'SMKN 4 Bogor'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                <img src="<?php echo e(asset('images/logo-smkn4.jpg')); ?>" alt="SMKN 4 Bogor" height="40" class="me-2">
                SMKN 4 BOGOR
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('/') ? 'active' : ''); ?>" href="<?php echo e(url('/')); ?>">Beranda</a>
                    </li>
                    <!-- KODE BARU (GUNAKAN INI) -->
<li class="nav-item">
    <a class="nav-link <?php echo e(request()->is('informasi*') ? 'active' : ''); ?>" href="<?php echo e(route('informasi')); ?>">Profil</a>
</li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('guru*') ? 'active' : ''); ?>" href="<?php echo e(url('/guru')); ?>">Guru & Staff</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('jurusan*') ? 'active' : ''); ?>" href="<?php echo e(url('/jurusan')); ?>">Jurusan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('ekstrakurikuler*') ? 'active' : ''); ?>" href="<?php echo e(url('/ekstrakurikuler')); ?>">Ekstrakurikuler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('berita*') ? 'active' : ''); ?>" href="<?php echo e(url('/berita')); ?>">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('kontak*') ? 'active' : ''); ?>" href="<?php echo e(url('/kontak')); ?>">Kontak</a>
                    </li>
                </ul>

                <!-- Right side links (Login/Logout) -->
                <ul class="navbar-nav">
                    <?php if(auth()->guard()->guest()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Masuk</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo e(Auth::user()->name); ?>

                            </a>
                            <?php if(auth()->guard()->check()): ?>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <?php endif; ?>
                                    <!-- PERBAIKAN: Tambahkan <?php echo csrf_field(); ?> untuk keamanan -->
                                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/layouts/app.blade.php ENDPATH**/ ?>