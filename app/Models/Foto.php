<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;
    protected $table = 'fotos'; // Sesuaikan nama tabel
    protected $fillable = [
        'judul_foto',
        'file', // nama file gambar
        'keterangan',
        'gallery_id', // Tambahkan ini ke fillable
    ];

    protected $guarded = [];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }
    
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}