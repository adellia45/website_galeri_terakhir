<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // You can define contact information here or fetch it from a database/config file
        $kontakInfo = (object) [
            'alamat' => 'Raya Tjuir, Kp. Buatan RT.02/RW.08, Kel. Muara Sari, Bogor',
            'telepon' => '+62 812-3456-78910',
            'email' => 'info@smkn4bogor.sch.id',
            'jam_operasional' => 'Senin - Jumat: 07:00 - 16:00'
        ];

        return view('kontak', compact('kontakInfo'));
    }

    /**
     * Handle the incoming contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function send(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        // In a real application, you would send an email or save the message to the database here.
        // For this example, we'll just redirect back with a success message.

        return redirect()->route('kontak')->with('success', 'Pesan Anda telah berhasil dikirim! Kami akan segera menghubungi Anda.');
    }
}