<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'judul' => 'Tentang SMKN 4 Bogor',
            'konten' => '
                <h5>Profil Singkat</h5>
                <p>SMKN 4 Bogor adalah lembaga pendidikan vokasi yang berkomitmen untuk mencetak lulusan yang siap kerja, berkarakter, dan berdaya saing global.</p>

                <h5>Warga Sekolah</h5>
                <ul>
                    <li>Jumlah Siswa: 1.200+</li>
                    <li>Jumlah Guru: 80+</li>
                    <li>Jumlah Bangunan: 3 Unit</li>
                </ul>

                <h5>Keunggulan</h5>
                <p>Kurikulum relevan industri, kerja sama dengan dunia usaha, dan pembinaan soft skill yang terintegrasi.</p>

                <h5>Visi</h5>
                <p>Terwujudnya peserta didik yang beriman, bertaqwa, cerdas, terampil, mandiri, dan berwawasan global.</p>

                <h5>Misi</h5>
                <p>Menyelenggarakan pendidikan dan pelatihan vokasi yang berkualitas untuk menghasilkan sumber daya manusia yang profesional dan berdaya saing.</p>

                <h5>Program Unggulan</h5>
                <p>Pengembangan Perangkat Lunak dan Gim (PPLG), Teknik Jaringan Komputer dan Telekomunikasi (TJKT), Teknik Kendaraan Ringan (TKRO), dan Teknik Permesinan (TPFL).</p>

                <h5>Prestasi</h5>
                <p>Juara 1 Lomba Kompetensi Siswa (LKS) Tingkat Nasional bidang IT Network System Administration.</p>

                <h5>Ekstrakurikuler</h5>
                <p>PMR (Palang Merah Remaja), Pramuka, Paskibra, Rohis (Rohani Islam), Pencak Silat, Voli, Basket, dan Futsal.</p>

                <h5>Komunitas & Tim Kreatif</h5>
                <p>Komunitas Kalistenik dan Tim Kreatif DMV (Design, Multimedia, & Video).</p>
            ',
        ]);
    }
}