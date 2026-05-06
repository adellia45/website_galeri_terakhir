<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $fillable = [
        'judul',
        'konten',
        'tanggal_agenda',
        'tempat',
    ];
    protected $casts = [
        'tanggal_agenda' => 'datetime', // <-- TAMBAHKAN BARIS INI
    ];
}