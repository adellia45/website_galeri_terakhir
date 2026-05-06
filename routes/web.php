<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController; // Yang sudah diperbaiki namanya
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\BeritaController as PublicBeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
|--------------------------------------------------------------------------
| Routes for Guest (Public Access - No Login Required)
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Informasi (Publik)
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi');
Route::get('/informasi/{page}', [\App\Http\Controllers\PageViewController::class, 'show'])->name('informasi.show');

// Halaman Guru, Jurusan, Ekstrakurikuler
Route::get('/guru', [GuruController::class, 'index'])->name('guru');
Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan');
Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler');

// Halaman Dinamis (Berita, Galeri)
Route::get('/berita', [PublicBeritaController::class, 'index'])->name('berita');
Route::get('/berita/{berita}', [PublicBeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('galeri');

// Halaman Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak/send', [KontakController::class, 'send'])->name('kontak.send');

// Rute Interaksi Publik (Like & Komentar pada Foto)
Route::post('/like/{fotoId}', [LikeController::class, 'store'])->name('like.store');
Route::post('/comment/{fotoId}', [CommentController::class, 'store'])->name('comment.store');


/*
|--------------------------------------------------------------------------
| Routes for Admin (Requires Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Berita
    Route::resource('berita', \App\Http\Controllers\Admin\BeritaController::class);

    // Manajemen Halaman Statis (Profil Sekolah, Visi Misi, dll.)
    Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);

    // Manajemen Kategori
    Route::resource('kategori', \App\Http\Controllers\Admin\CategoryController::class);

    // Manajemen Agenda
    Route::resource('agendas', \App\Http\Controllers\Admin\AgendaController::class);

    /*
    |--------------------------------------------------------------------------
    | Manajemen Galeri & Foto
    |--------------------------------------------------------------------------
    */
    // Manajemen Galeri
    Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class);

    // Manajemen Foto di dalam Galeri (Nested Resource)
    Route::get('/galleries/{gallery}/photos', [\App\Http\Controllers\Admin\PhotoController::class, 'index'])->name('photos.index');
    Route::get('/galleries/{gallery}/photos/create', [\App\Http\Controllers\Admin\PhotoController::class, 'create'])->name('photos.create');
    Route::post('/galleries/{gallery}/photos', [\App\Http\Controllers\Admin\PhotoController::class, 'store'])->name('photos.store');
    Route::get('/photos/{photo}/edit', [\App\Http\Controllers\Admin\PhotoController::class, 'edit'])->name('photos.edit');
    Route::put('/photos/{photo}', [\App\Http\Controllers\Admin\PhotoController::class, 'update'])->name('photos.update');
    Route::delete('/photos/{photo}', [\App\Http\Controllers\Admin\PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::get('/photos/{photo}/likes', [\App\Http\Controllers\Admin\PhotoController::class, 'showLikes'])->name('photos.likes');
});


require __DIR__.'/auth.php';