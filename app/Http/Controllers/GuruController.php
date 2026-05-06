<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuruController extends Controller
{
    /**
     * Display a listing of the teachers and staff.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // In a real application, this data would come from a database.
        // For now, we'll use a simple array of objects to represent the teachers and staff.
        
        $guruDanStaff = [
            (object) [
                'nama' => 'Dr. Budi Santoso, S.Pd., M.Pd.',
                'nip' => '1980123456789012',
                'jabatan' => 'Kepala Sekolah',
                'mapel' => '-',
                'foto' => 'https://via.placeholder.com/150'
            ],
            (object) [
                'nama' => 'Siti Aminah, S.Pd.',
                'nip' => '1985234567890123',
                'jabatan' => 'Wakil Kepala Sekolah',
                'mapel' => 'Matematika',
                'foto' => 'https://via.placeholder.com/150'
            ],
            (object) [
                'nama' => 'Ahmad Fauzi, S.Kom.',
                'nip' => '1990345678901234',
                'jabatan' => 'Guru',
                'mapel' => 'Pengembangan Perangkat Lunak',
                'foto' => 'https://via.placeholder.com/150'
            ],
            (object) [
                'nama' => 'Rina Wijaya, S.T.',
                'nip' => '1992456789012345',
                'jabatan' => 'Guru',
                'mapel' => 'Teknik Elektronika Industri',
                'foto' => 'https://via.placeholder.com/150'
            ],
            (object) [
                'nama' => 'Dedi Kurniawan',
                'nip' => '-',
                'jabatan' => 'Staff Tata Usaha',
                'mapel' => '-',
                'foto' => 'https://via.placeholder.com/150'
            ],
        ];

        // Pass the data to the 'guru' view
        return view('guru', compact('guruDanStaff'));
    }
}