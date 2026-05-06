<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    /**
     * Display a listing of the extracurricular activities.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Data Ekstrakurikuler
        $dataEkstrakurikuler = [
            (object) [
                'nama' => 'PMR (Palang Merah Remaja)',
                'penjelasan' => 'Organisasi yang membekali siswa dengan keterampilan pertolongan pertama dan kepalangmerahan, serta menumbuhkan rasa peduli terhadap sesama.',
                'pembina' => 'Ibu Siti Aminah, S.Kep.',
                'jumlah_anggota' => 45,
                'jadwal' => 'Rabu, 14:00 - 16:00 WIB',
                'ikon' => 'fas fa-first-aid'
            ],
            (object) [
                'nama' => 'PASKIBRA',
                'penjelasan' => 'Kegiatan untuk melatih kedisiplinan, ketangguhan, dan rasa cinta tanah air melalui baris-berbaris dan pengibaran bendera.',
                'pembina' => 'Bapak Hendra Wijaya, S.Pd.',
                'jumlah_anggota' => 50,
                'jadwal' => 'Sabtu, 07:00 - 10:00 WIB',
                'ikon' => 'fas fa-flag'
            ],
            (object) [
                'nama' => 'PRAMUKA',
                'penjelasan' => 'Kegiatan pendidikan kepramukaan untuk menanamkan karakter disiplin, mandiri, dan cinta alam.',
                'pembina' => 'Bapak Ahmad Fauzi, S.Pd.',
                'jumlah_anggota' => 85,
                'jadwal' => 'Sabtu, 07:00 - 10:00 WIB',
                'ikon' => 'fas fa-user-friends'
            ],
            (object) [
                'nama' => 'ROHIS (Rohani Islam)',
                'penjelasan' => 'Wadah untuk meningkatkan keimanan dan ketaqwaan siswa Muslim melalui kegiatan keagamaan dan sosial.',
                'pembina' => 'Bapak Umar Hasan, S.Ag.',
                'jumlah_anggota' => 120,
                'jadwal' => 'Jumat, 13:00 - 14:30 WIB',
                'ikon' => 'fas fa-mosque'
            ],
            (object) [
                'nama' => 'SILAT',
                'penjelasan' => 'Seni bela diri tradisional Indonesia yang melatih kekuatan fisik, mental, dan disiplin.',
                'pelatih' => 'Bapak Dedi Kusnadi',
                'jumlah_anggota' => 30,
                'jadwal' => 'Selasa & Kamis, 15:30 - 17:00 WIB',
                'ikon' => 'fas fa-fist-raised'
            ],
            (object) [
                'nama' => 'Voli',
                'penjelasan' => 'Mengembangkan bakat olahraga voli serta menjunjung tinggi sportivitas dan kerjasama tim.',
                'pelatih' => 'Ibu Ratna Sari, S.Or.',
                'jumlah_anggota' => 24,
                'jadwal' => 'Senin & Rabu, 15:30 - 17:00 WIB',
                'ikon' => 'fas fa-volleyball-ball'
            ],
            (object) [
                'nama' => 'Basket',
                'penjelasan' => 'Mengembangkan bakat olahraga basket serta menjunjung tinggi sportivitas dan kerjasama tim.',
                'pelatih' => 'Bapak Budi Santoso, S.Or.',
                'jumlah_anggota' => 22,
                'jadwal' => 'Selasa & Kamis, 15:30 - 17:00 WIB',
                'ikon' => 'fas fa-basketball-ball'
            ],
            (object) [
                'nama' => 'Futsal',
                'penjelasan' => 'Mengembangkan bakat olahraga sepak bola futsal serta menjunjung tinggi sportivitas.',
                'pelatih' => 'Bapak Joko Prasetyo',
                'jumlah_anggota' => 26,
                'jadwal' => 'Senin & Jumat, 15:30 - 17:00 WIB',
                'ikon' => 'fas fa-futbol'
            ],
            (object) [
                'nama' => 'PADUS (Paduan Suara)',
                'penjelasan' => 'Wadah bagi siswa yang memiliki bakat menyanyi untuk mengembangkan vokal dan perform di berbagai acara.',
                'pembina' => 'Ibu Dewi Lestari, S.Pd.',
                'jumlah_anggota' => 40,
                'jadwal' => 'Selasa, 14:00 - 16:00 WIB',
                'ikon' => 'fas fa-music'
            ],
            (object) [
                'nama' => 'Seni Tari',
                'penjelasan' => 'Mengajarkan berbagai macam tarian tradisional dan modern untuk melestarikan budaya dan mengekspresikan diri.',
                'pembina' => 'Ibu Sarah Azhari, S.Sn.',
                'jumlah_anggota' => 35,
                'jadwal' => 'Kamis, 14:00 - 16:00 WIB',
                'ikon' => 'fas fa-theater-masks'
            ],
        ];

        // Data Organisasi
        $dataOrganisasi = [
            (object) [
                'nama' => 'OSIS (Organisasi Siswa Intra Sekolah)',
                'penjelasan' => 'Organisasi resmi siswa yang menjadi wadah untuk menampung aspirasi dan meningkatkan kemampuan kepemimpinan siswa.',
                'pembina' => 'Bapak Agus Purnomo, S.Pd.',
                'jumlah_anggota' => 45,
                'jadwal' => 'Rapat rutin setiap Jumat, 13:00 - 14:30 WIB',
                'ikon' => 'fas fa-users'
            ],
            (object) [
                'nama' => 'MPK (Majelis Perwakilan Kelas)',
                'penjelasan' => 'Badan legislatif siswa yang bertugas mengawasi kinerja OSIS dan menyalurkan aspirasi dari seluruh kelas.',
                'pembina' => 'Ibu Nurhasanah, S.Pd.',
                'jumlah_anggota' => 27,
                'jadwal' => 'Rapat rutin setiap dua minggu sekali',
                'ikon' => 'fas fa-gavel'
            ],
        ];

        // Data Komunitas
        $dataKomunitas = [
            (object) [
                'nama' => 'Kalistenik',
                'penjelasan' => 'Komunitas siswa yang rutin melakukan latihan fisik untuk menjaga kesehatan dan kebugaran tubuh.',
                'pelatih' => 'Bapak Riko Hermawan',
                'jumlah_anggota' => 60,
                'jadwal' => 'Senin, Rabu, Jumat, 06:30 - 07:15 WIB',
                'ikon' => 'fas fa-dumbbell'
            ],
            (object) [
                'nama' => 'Tim Kreatif',
                'penjelasan' => 'Wadah bagi siswa yang kreatif untuk menuangkan ide dalam bentuk desain, media, dan visual.',
                'pembina' => 'Bapak Rina Wijaya, S.T.',
                'jumlah_anggota' => 25,
                'jadwal' => 'Workshop setiap Sabtu, 09:00 - 12:00 WIB',
                'ikon' => 'fas fa-palette'
            ],
        ];

        // Kirim semua data ke view
        return view('ekstrakurikuler', [
            'ekstrakurikuler' => $dataEkstrakurikuler,
            'organisasi' => $dataOrganisasi,
            'komunitas' => $dataKomunitas
        ]);
    }
}