<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGalleries = \App\Models\Gallery::count();
        $totalFotos = \App\Models\Foto::count();
        $totalPages = \App\Models\Page::count();
        $totalAgendas = \App\Models\Agenda::count();

        return view('admin.dashboard', compact(
            'totalGalleries',
            'totalFotos',
            'totalPages',
            'totalAgendas'
        ));
    }
}