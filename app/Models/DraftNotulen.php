<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftNotulen extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul_rapat',
        'tema_rapat',
        'isi',
        'payload',
    ];

    /**
     * Relasi: draft milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
