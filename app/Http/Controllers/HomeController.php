<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Agenda;
use App\Models\Page; // Tambahkan ini
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // AMBIL DATA HALAMAN DARI DATABASE
        $pages = Page::all();

        // Ambil data galeri
        $galleries = Gallery::with('fotos')->latest()->get();

        $agendas = Agenda::orderBy('tanggal_agenda', 'asc')->limit(3)->get();

        return view('home', compact('galleries', 'pages', 'agendas'));
}
}