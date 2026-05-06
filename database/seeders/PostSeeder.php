<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Kategori;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // Cari ID kategori "Agenda Sekolah" dan "Informasi Terkini"
        $agendaId = Kategori::where('judul', 'Agenda Sekolah')->first()->id;
        $infoId = Kategori::where('judul', 'Informasi Terkini')->first()->id;

        $posts = [
            [
                'judul' => 'Contoh Agenda 1',
                'konten' => 'Ini adalah konten untuk contoh agenda pertama.',
                'kategoris_id' => $agendaId,
            ],
            [
                'judul' => 'Contoh Informasi 1',
                'konten' => 'Ini adalah konten untuk contoh informasi pertama.',
                'kategoris_id' => $infoId,
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}