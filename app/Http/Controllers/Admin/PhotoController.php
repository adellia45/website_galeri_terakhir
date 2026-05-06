<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // Menampilkan foto-foto dalam satu galeri
    public function index(Gallery $gallery)
    {
        $gallery->load('fotos');
        return view('admin.photos.index', compact('gallery'));
    }

    // Menyimpan foto baru
    public function store(Request $request, Gallery $gallery)
{
    // 1. Validasi input dari form
    $validatedData = $request->validate([
        'judul' => 'required|string|max:255',      // Nama field: 'judul'
        'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'keterangan' => 'nullable|string',
    ]);

    // 2. Proses upload file
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('photos', $fileName, 'public');
        $validatedData['file'] = $filePath;
    }

    // 3. TAMBAHKAN gallery_id KE DATA
    $validatedData['gallery_id'] = $gallery->id;

    // 4. Simpan ke database
    Foto::create($validatedData);

    return redirect()->route('admin.photos.index', $gallery->id)->with('success', 'Foto berhasil ditambahkan!');
}

    // Menampilkan form edit foto
    public function edit(Foto $photo)
    {
        // --> PERBAIKAN 3: Nama kolom yang benar
        $gallery = Gallery::find($photo->gallery_id);

        if (!$gallery) {
            return redirect()->route('admin.galleries.index')
                             ->with('error', 'Galeri untuk foto ini tidak ditemukan.');
        }

        return view('admin.photos.edit', compact('photo', 'gallery'));
    }

    // Memproses pembaruan foto
    public function update(Request $request, Foto $photo)
    {
        $request->validate([
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'judul' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $photo->judul = $request->judul;
        $photo->keterangan = $request->keterangan;

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($photo->file);
            // --> PERBAIKAN 4: Simpan ke folder yang konsisten
            $file = $request->file('file');
            $path = $file->storeAs('photos', time() . '_' . $file->getClientOriginalName(), 'public');
            $photo->file = $path;
        }
        $photo->save();

        // --> PERBAIKAN 5: Nama kolom yang benar
        return redirect()->route('admin.photos.index', $photo->gallery_id)
                         ->with('success', 'Foto berhasil diperbarui!');
    }

    // Menghapus foto
    public function destroy(Foto $photo)
    {
        // --> PERBAIKAN 6: Ambil gallery_id sebelum foto dihapus
        $galleryId = $photo->gallery_id;

        Storage::disk('public')->delete($photo->file);
        $photo->delete();
        
        // --> PERBAIKAN 7: Redirect ke halaman yang benar
        return redirect()->route('admin.photos.index', $galleryId)
                         ->with('success', 'Foto berhasil dihapus!');
    }

    // Menampilkan daftar komentar untuk sebuah foto
    public function showComments(Foto $photo)
    {
        $photo->load('comments');
        return view('admin.photos.comments', compact('photo'));
    }

    // Menampilkan form tambah foto
    public function create(Gallery $gallery)
    {
        return view('admin.photos.create', compact('gallery'));
    }
}