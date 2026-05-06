<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery; // Pastikan Anda menggunakan model Gallery
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function index()
    {
        $galleries = Gallery::latest()->paginate(10);
        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $posts = \App\Models\Post::all();
        return view('admin.galleries.create', compact('posts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validatedData = $request->validate([
        'judul' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
        'lokasi' => 'nullable|string',
        'kategori_id' => 'required|exists:kategoris,id', // GANTI VALIDASI
    ]);

    Gallery::create($validatedData);

    return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil ditambahkan!');
}

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        return view('admin.galleries.show', compact('gallery'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        $posts = \App\Models\Post::all();
        return view('admin.galleries.edit', compact('gallery', 'posts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
{
    $validatedData = $request->validate([
        'judul' => 'required|string|max:255',
        'keterangan' => 'nullable|string',
        'lokasi' => 'nullable|string',
        'kategori_id' => 'required|exists:kategoris,id', // GANTI VALIDASI
    ]);

    $gallery->update($validatedData);

    return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        // ... logika untuk hapus galeri ...
    }

    /**
     * Display a listing of the resource for public gallery page.
     * METHOD INI YANG TADI HILANG
     */
    public function publicIndex()
    {
        $galleries = Gallery::with('fotos')->latest()->get();
        return view('galeri.index', compact('galeries'));
    }
}