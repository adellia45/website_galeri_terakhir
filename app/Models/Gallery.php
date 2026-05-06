<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function kategori() // <-- Ubah dari post()
    {
        return $this->belongsTo(Kategori::class); // <-- Ubah dari Post::class
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }
}