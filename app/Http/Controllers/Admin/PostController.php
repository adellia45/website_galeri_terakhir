<?php

namespace App\Http\Controllers\Admin; // <-- PASTIKAN INI BENAR

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Cek apakah ada galeri yang masih terkait dengan post ini
        if ($post->galeries()->exists()) {
            return redirect()->route('admin.galleries.index') // Arahkan ke daftar galeri agar lebih jelas
                ->with('error', 'Tidak bisa menghapus post yang masih terkait dengan galeri. Hapus atau ubah galeri terkait terlebih dahulu.');
        }

        $post->delete();
        return redirect()->route('admin.galleries.index') // Arahkan ke daftar galeri
            ->with('success', 'Post berhasil dihapus!');
    }
}