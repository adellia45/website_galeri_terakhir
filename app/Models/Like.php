<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'foto_id',
        'ip_address',
    ];

    /**
     * Get the photo that owns the like.
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }
}