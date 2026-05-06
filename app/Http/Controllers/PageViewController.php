<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageViewController extends Controller
{
    public function show($id) // <-- Terima parameter sebagai $id, bukan model
    {
        // Cari data halaman berdasarkan ID. Jika tidak ada, akan otomatis 404.
        $page = Page::findOrFail($id);

        // Tampilkan view dan kirim data $page
        return view('admin.pages.show', compact('page'));
    }
}