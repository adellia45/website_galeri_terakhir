<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori; // PERBAIKAN: Gunakan model Kategori
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::latest()->paginate(10);
        return view('admin.kategori.index', compact('kategori')); // PERBAIKAN: Kirim variabel $kategori
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
 * Store a newly created resource in storage.
 */
public function store(Request $request)
{
    // Langkah 1: Validasi input dari form
    // Jika validasi gagal, Laravel akan otomatis kembali ke halaman sebelumnya dengan pesan error
    // Jika berhasil, $validatedData akan berisi input yang sudah lulus validasi
    $validatedData = $request->validate([
        'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
    ]);

    // Langkah 2: Simpan data yang SUDAH VALID ke database
    // Gunakan variabel $validatedData yang sudah dibuat di Langkah 1
    Kategori::create($validatedData);

    // Langkah 3: Redirect ke halaman index dengan pesan sukses
    return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori) // PERBAIKAN: Terima model Kategori
    {
        return view('admin.kategori.edit', compact('kategori')); // PERBAIKAN: Kirim variabel $kategori
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori) // PERBAIKAN: Terima model Kategori
    {
        $validatedData = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:categories,nama_kategori,'.$kategori->id,
        ]);

        $kategori->update($validatedData);
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori) // PERBAIKAN: Terima model Kategori
    {
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}