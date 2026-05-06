<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformasiController extends Controller
{
    /**
     * Tampilkan halaman informasi utama (opsional, jika Anda tetap ingin ada /informasi)
     */
     public function index()
    {
        // PERBAIKAN: Pastikan setiap baris definisi variabel diakhiri dengan titik koma (;)
        $sejarah = "SMK Negeri 4 Bogor didirikan pada tahun [tahun] dengan tujuan untuk menyediakan pendidikan vokasi berkualitas di Bogor. Sejak berdirinya, sekolah telah mengalami banyak perkembangan dan pencapaian dalam bidang pendidikan kejuruan.";

        $visi = "Menjadi sekolah kejuruan unggulan yang menghasilkan lulusan berkarakter, berwawasan global, dan siap kerja.";

        $misi = [
            "Menyelenggarakan pendidikan dan pembelajaran yang efektif dan efisien",
            "Mengembangkan potensi siswa melalui kegiatan akademik dan non-akademik",
            "Membangun karakter siswa yang berintegritas dan disiplin",
            "Meningkatkan kualitas sumber daya manusia melalui program pengembangan guru dan staff",
            "Membangun kerjasama dengan industri untuk meningkatkan relevansi kurikulum"
        ];
        $statistik = [
            'total_siswa' => '1.200+',
            'total_guru' => '80+',
            'total_staff' => '30+',
            'total_bangunan' => '3 Unit',
            'jurusan' => [
                ['nama' => 'Pengembangan Perangkat Lunak', 'jumlah_siswa' => 350, 'jumlah_kelas' => 9],
                ['nama' => 'Teknik Kendaraan Ringan', 'jumlah_siswa' => 280, 'jumlah_kelas' => 7],
                ['nama' => 'Teknik Elektronika Industri', 'jumlah_siswa' => 300, 'jumlah_kelas' => 8],
                ['nama' => 'Akuntansi', 'jumlah_siswa' => 270, 'jumlah_kelas' => 7],
            ]
        ];
        return view('informasi', compact('sejarah', 'visi', 'misi', 'statistik'));
    }

    /**
     * Tampilkan halaman spesifik berdasarkan parameter
     */
    public function show($page)
    {
        // Ambil data yang sudah ada dari controller index
        // atau Anda bisa mengambilnya dari database/file konfigurasi
        $sejarah = "SMK Negeri 4 Bogor didirikan pada tahun [tahun] dengan tujuan untuk menyediakan pendidikan vokasi berkualitas di Bogor. Sejak berdirinya, sekolah telah mengalami banyak perkembangan dan pencapaian dalam bidang pendidikan kejuruan.";
        
        $visi = "Menjadi sekolah kejuruan unggulan yang menghasilkan lulusan berkarakter, berwawasan global, dan siap kerja.";
        
        $misi = [
            "Menyelenggarakan pendidikan dan pembelajaran yang efektif dan efisien",
            "Mengembangkan potensi siswa melalui kegiatan akademik dan non-akademik",
            "Membangun karakter siswa yang berintegritas dan disiplin",
            "Meningkatkan kualitas sumber daya manusia melalui program pengembangan guru dan staff",
            "Membangun kerjasama dengan industri untuk meningkatkan relevansi kurikulum"
        ];

        $statistik = [
            'total_siswa' => '1.200+',
            'total_guru' => '80+',
            'total_staff' => '30+',
            'total_bangunan' => '3 Unit',
            'jurusan' => [
                ['nama' => 'Pengembangan Perangkat Lunak', 'jumlah_siswa' => 350, 'jumlah_kelas' => 9],
                ['nama' => 'Teknik Kendaraan Ringan', 'jumlah_siswa' => 280, 'jumlah_kelas' => 7],
                ['nama' => 'Teknik Elektronika Industri', 'jumlah_siswa' => 300, 'jumlah_kelas' => 8],
                ['nama' => 'Akuntansi', 'jumlah_siswa' => 270, 'jumlah_kelas' => 7],
            ]
        ];

        // Tentukan view mana yang akan ditampilkan berdasarkan parameter $page
        switch ($page) {
            case 'sejarah':
                return view('informasi.sejarah', compact('sejarah'));
            case 'visi-misi':
                return view('informasi.visi-misi', compact('visi', 'misi'));
            case 'statistik':
                return view('informasi.statistik', compact('statistik'));
            default:
                // Jika halaman tidak ditemukan, tampilkan 404
                abort(404);
        }
    }
}