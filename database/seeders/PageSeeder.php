<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Profile::create([
            'judul' => 'Tentang Kami',
            'konten' => '
                <h2>Visi</h2>
                <p>SMKN 4 Bogor adalah lembaga pendidikan kejuruan negeri yang berkomitmen untuk mencetak lulusan yang siap kerja, berkarakter, dan berdaya saing global. Kami menawarkan berbagai program kejuruan yang relevan dengan kebutuhan industri saat ini.
                </p>
                <h5>Visi</h5>
                <p>Menjadi sekolah unggulan yang menghasilkan lulusan yang berkarakter, kompeten, dan berdaya saing global.
                </p>
                <h5>Misi</h5>
                <p>Menyelenggarakan pendidikan dan pelatihan vokasi yang berkualitas untuk menghasilkan sumber daya manusia yang profesional dan berdaya saing global.
                </p>
                <h5>Program Unggulan</h5>
                <p>Pengembangan Perangkat Lunak dan Gim (PPLG), Teknik Jaringan Komputer dan Telekomunikasi (TJKT), Teknik Kendaraan Ringan (TKRO), dan Teknik Pemesinan (TPFL).
                </p>
                <h5>Prestasi</h5>
                <p>Juara 1 Lomba Kompetensi Siswa (LKS) Tingkat Nasional bidang IT Network System Administration.
                </p>
            ',
        ]);

        \App\Models\Profile::create([
            'judul' => 'Sejarah Singkat',
            'konten' => '
                <h2>Sejarah Singkat</h2>
                <p>SMKN 4 Bogor telah melalui perjalanan panjang sejak awal didirikan...
                </p>
                <p>Perjalanan panjang ini mencakup berbagai perubahan dan peningkatanan dari masa ke masa sekarang, menjadikan sekolah yang lebih maju dan adaptif dengan perkembangan zaman.
                </p>
            ',
        ]);

        \App\Models\Profile::create([
            'judul' => 'Visi dan Misi',
            'konten' => '
                <h5>Visi</h5>
                <p>Terwujudnya peserta didik adalah mencetak lulusan yang beriman, bertaqwa, cerdas, terampil, mandiri, dan berwawasan global.
                </p>
                <h5>Misi</h5>
                <p>Mewujudkan visi dan misi sekolah untuk mencapai tujuan yang telah ditetapkan.
                </p>
            ',
        ]);

        \App\Models\Profile::create([
            'judul' => 'Keunggulan',
            'konten' => '
                <h5>Keunggulan</h5>
                <p>Kurikulum relevan industri, kerja sama dengan dunia usaha, dan pembinaan soft skill yang terintegrasi.
                </p>
            ',
        ]);

        \App\Models\Profile::create([
            'judul' => 'Prestasi',
            'konten' => '
                <h5>Prestasi</h5>
                <p>SMKN 4 Bogor meraih berbagai prestasi membanggga.
                </p>
            ',
        ]);
    }
}