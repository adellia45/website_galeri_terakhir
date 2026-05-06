<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'konten',
        'kategoris_id',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategoris_id');
    }

    /**
     * Get the galleries for the post.
     */
    public function galeries()
    {
        return $this->hasMany(Gallery::class, 'post_id');
    }
}