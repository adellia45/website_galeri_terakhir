<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Menyimpan komentar dari guest
    public function store(Request $request, $fotoId)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'komentar' => 'required|string',
        ]);

        $foto = Foto::findOrFail($fotoId);

        $foto->comments()->create([
            'nama' => $request->nama,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('home')->with('success', 'Komentar berhasil ditambahkan!');
    }
}