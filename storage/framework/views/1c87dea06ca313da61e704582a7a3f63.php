

<?php $__env->startSection('title', 'SMKN 4 Bogor - Informasi Sekolah'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Profil Sekolah</h1>
            
            <!-- Tabs for different sections -->
            <ul class="nav nav-tabs" id="profileTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="sejarah-tab" data-bs-toggle="tab" data-bs-target="#sejarah" type="button" role="tab">Sejarah</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="visi-misi-tab" data-bs-toggle="tab" data-bs-target="#visi-misi" type="button" role="tab">Visi & Misi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="statistik-tab" data-bs-toggle="tab" data-bs-target="#statistik" type="button" role="tab">Statistik</button>
                </li>
            </ul>
            
            <div class="tab-content" id="profileTabContent">
                <div class="tab-pane fade show active" id="sejarah" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <h3>Sejarah SMKN 4 Bogor</h3>
                            <p>SMK Negeri 4 Bogor didirikan pada tahun [tahun] dengan tujuan untuk menyediakan pendidikan vokasi berkualitas di Bogor. Sejak berdirinya, sekolah telah mengalami banyak perkembangan dan pencapaian dalam bidang pendidikan kejuruan.</p>
                            <p>[Tambahkan konten sejarah lengkap di sini]</p>
                        </div>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="visi-misi" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <h3>Visi</h3>
                            <p>Menjadi sekolah kejuruan unggulan yang menghasilkan lulusan berkarakter, berwawasan global, dan siap kerja.</p>
                            
                            <h3>Misi</h3>
                            <ul>
                                <li>Menyelenggarakan pendidikan dan pembelajaran yang efektif dan efisien</li>
                                <li>Mengembangkan potensi siswa melalui kegiatan akademik dan non-akademik</li>
                                <li>Membangun karakter siswa yang berintegritas dan disiplin</li>
                                <li>Meningkatkan kualitas sumber daya manusia melalui program pengembangan guru dan staff</li>
                                <li>Membangun kerjasama dengan industri untuk meningkatkan relevansi kurikulum</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="statistik" role="tabpanel">
                    <div class="card mt-3">
                        <div class="card-body">
                            <h3>Statistik Sekolah</h3>
                            <div class="row mt-4">
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title"><i class="fas fa-users"></i></h5>
                                            <p class="card-text display-4">1.200+</p>
                                            <p class="card-text">Siswa</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title"><i class="fas fa-chalkboard-teacher"></i></h5>
                                            <p class="card-text display-4">80+</p>
                                            <p class="card-text">Guru</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title"><i class="fas fa-user-tie"></i></h5>
                                            <p class="card-text display-4">30+</p>
                                            <p class="card-text">Staff</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title"><i class="fas fa-school"></i></h5>
                                            <p class="card-text display-4">10+</p>
                                            <p class="card-text">Unit Bangunan</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h4>Distribusi Siswa per Jurusan</h4>
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Jurusan</th>
                                                <th>Jumlah Siswa</th>
                                                <th>Jumlah Kelas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Pengembangan Perangkat Lunak</td>
                                                <td>350</td>
                                                <td>9</td>
                                            </tr>
                                            <tr>
                                                <td>Teknik Kendaraan Ringan</td>
                                                <td>280</td>
                                                <td>7</td>
                                            </tr>
                                            <tr>
                                                <td>Teknik Elektronika Industri</td>
                                                <td>300</td>
                                                <td>8</td>
                                            </tr>
                                            <tr>
                                                <td>Akuntansi</td>
                                                <td>270</td>
                                                <td>7</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('footer'); ?>
<?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_galeri_terakhir\resources\views/informasi.blade.php ENDPATH**/ ?>