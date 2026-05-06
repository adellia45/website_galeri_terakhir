<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import the Str class for string manipulation

class BeritaController extends Controller
{
    /**
     * Display a listing of the news articles.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // In a real application, this data would come from a database.
        // For now, we'll use a simple array of objects.
        $berita = [
            (object) [
                'id' => 1,
                'judul' => 'SMKN 4 Bogor Juara 1 Lomba Robotika Tingkat Provinsi',
                'konten' => 'Tim robotika SMKN 4 Bogor berhasil meraih juara 1 dalam kompetisi robotika tingkat provinsi yang diselenggarakan di Jakarta. Karya robot mereka mendapat pujian dari juri karena inovasi dan ketepatan dalam menjalankan misi. Prestasi ini membawa nama baik sekolah dan menginspirasi siswa lainnya untuk berprestasi di bidang teknologi.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Lomba+Robotika',
                'created_at' => now()->subDays(5)
            ],
            (object) [
                'id' => 2,
                'judul' => 'Kegiatan Kerja Bakti Siswa dalam Rangka Hari Kemerdekaan',
                'konten' => 'Dalam rangka memperingati Hari Kemerdekaan Republik Indonesia, seluruh siswa SMKN 4 Bogor mengadakan kegiatan kerja bakti membersihkan lingkungan sekolah dan sekitarnya. Kegiatan ini bertujuan untuk menumbuhkan rasa cinta tanah air, kepedulian sosial, serta menjaga kebersihan lingkungan.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Kerja+Bakti',
                'created_at' => now()->subDays(10)
            ],
            (object) [
                'id' => 3,
                'judul' => 'Workshop Pengembangan Karir Bersama Industri',
                'konten' => 'SMKN 4 Bogor bekerja sama dengan beberapa perusahaan ternama untuk mengadakan workshop pengembangan karir bagi siswa kelas XII. Dalam workshop ini, siswa mendapat wawasan tentang dunia kerja, tips membuat CV yang menarik, dan persiapan menghadapi wawancara kerja.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Workshop+Karir',
                'created_at' => now()->subDays(15)
            ],
        ];

        // Pass the data to the 'berita' view
        return view('berita', compact('berita'));
    }

    /**
     * Display the specified news article.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // In a real application, you would find the article by ID from the database.
        // For now, we'll use the same sample data and find the item with the matching ID.
        $allBerita = [
            (object) [
                'id' => 1,
                'judul' => 'SMKN 4 Bogor Juara 1 Lomba Robotika Tingkat Provinsi',
                'konten' => 'Tim robotika SMKN 4 Bogor berhasil meraih juara 1 dalam kompetisi robotika tingkat provinsi yang diselenggarakan di Jakarta. Karya robot mereka mendapat pujian dari juri karena inovasi dan ketepatan dalam menjalankan misi. Prestasi ini membawa nama baik sekolah dan menginspirasi siswa lainnya untuk berprestasi di bidang teknologi.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Lomba+Robotika',
                'created_at' => now()->subDays(5)
            ],
            (object) [
                'id' => 2,
                'judul' => 'Kegiatan Kerja Bakti Siswa dalam Rangka Hari Kemerdekaan',
                'konten' => 'Dalam rangka memperingati Hari Kemerdekaan Republik Indonesia, seluruh siswa SMKN 4 Bogor mengadakan kegiatan kerja bakti membersihkan lingkungan sekolah dan sekitarnya. Kegiatan ini bertujuan untuk menumbuhkan rasa cinta tanah air, kepedulian sosial, serta menjaga kebersihan lingkungan.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Kerja+Bakti',
                'created_at' => now()->subDays(10)
            ],
            (object) [
                'id' => 3,
                'judul' => 'Workshop Pengembangan Karir Bersama Industri',
                'konten' => 'SMKN 4 Bogor bekerja sama dengan beberapa perusahaan ternama untuk mengadakan workshop pengembangan karir bagi siswa kelas XII. Dalam workshop ini, siswa mendapat wawasan tentang dunia kerja, tips membuat CV yang menarik, dan persiapan menghadapi wawancara kerja.',
                'gambar' => 'https://via.placeholder.com/800x400.png?text=Workshop+Karir',
                'created_at' => now()->subDays(15)
            ],
        ];

        $beritaItem = collect($allBerita)->firstWhere('id', $id);

        // If the article is not found, show a 404 error page.
        if (!$beritaItem) {
            abort(404);
        }

        // Pass the single article data to the 'berita.show' view
        return view('berita.show', compact('beritaItem'));
    }
}