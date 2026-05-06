<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    // Menyimpan like dari guest
    public function store(Request $request, $fotoId)
    {
        $foto = Foto::findOrFail($fotoId);
        $ipAddress = $request->ip();

        // Cek apakah IP ini sudah like foto ini
        $existingLike = Like::where('foto_id', $foto->id)
                            ->where('ip_address', $ipAddress)
                            ->first();

        if (!$existingLike) {
            // Jika belum, buat like baru
            Like::create([
                'foto_id' => $foto->id,
                'ip_address' => $ipAddress,
            ]);
        }

        // Kembali ke halaman sebelumnya
        return redirect()->back();
    }
}