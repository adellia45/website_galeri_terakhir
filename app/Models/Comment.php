<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = []; // Or specify fillable fields

    /**
     * Get the foto that owns the comment.
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class);
    }
}