<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JurusanController extends Controller
{
    /**
     * Display a listing of the school's majors (jurusan).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // In a real application, this data would come from a database.
        // For now, we'll use a simple array of objects to represent the majors.
        
        $daftarJurusan = [
            (object) [
                'nama' => 'Pengembangan Perangkat Lunak dan Gim',
                'singkatan' => 'PLG',
                'deskripsi' => 'Mempelajari tentang desain, pembuatan, dan pemeliharaan perangkat lunak serta pengembangan game.',
                'gambar' => 'https://via.placeholder.com/400x250.png?text=Pengembangan+Perangkat+Lunak'
            ],
            (object) [
                'nama' => 'Teknik Kendaraan Ringan',
                'singkatan' => 'TKR',
                'deskripsi' => 'Mempelajari tentang mesin, sistem kelistrikan, dan sasis kendaraan roda empat.',
                'gambar' => 'https://via.placeholder.com/400x250.png?text=Teknik+Kendaraan+Ringan'
            ],
            (object) [
                'nama' => 'Teknik Elektronika Industri',
                'singkatan' => 'TEI',
                'deskripsi' => 'Mempelajari tentang pemasangan, perawatan, dan perbaikan peralatan elektronika industri.',
                'gambar' => 'https://via.placeholder.com/400x250.png?text=Elektronika+Industri'
            ],
            (object) [
                'nama' => 'Akuntansi dan Keuangan Lembaga',
                'singkatan' => 'AKL',
                'deskripsi' => 'Mempelajari tentang pencatatan, penyusunan laporan keuangan, dan manajemen keuangan lembaga.',
                'gambar' => 'https://via.placeholder.com/400x250.png?text=Akuntansi'
            ],
        ];

        // Pass the data to the 'jurusan' view
        return view('jurusan', compact('daftarJurusan'));
    }
}