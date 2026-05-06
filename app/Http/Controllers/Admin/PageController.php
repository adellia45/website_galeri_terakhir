<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page; // PERBAIKAN: Gunakan model Page, bukan Profile
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // PERBAIKAN: Gunakan model Page
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255|unique:pages',
        'konten' => 'required',
    ]);

    Page::create($validated);

    return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil ditambahkan!');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        // Kembalikan view edit dengan data page
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page) // PERBAIKAN: Terima model Page dari URL
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
        ]);

        // PERBAIKAN: Tidak perlu mencari lagi, karena $page sudah ada dari parameter
        $page->update($validatedData);

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page) // PERBAIKAN: Terima model Page dari URL
    {
        // PERBAIKAN: Tidak perlu mencari lagi, karena $page sudah ada dari parameter
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus!');
    }
}