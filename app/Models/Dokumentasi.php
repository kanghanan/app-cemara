<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dokumentasi extends Model
{
    use HasFactory;

    /**
     * Nama tabel eksplisit (karena Laravel default-nya 'dokumentasis')
     */
    protected $table = 'dokumentasis';

    /**
     * Atribut yang bisa diisi massal
     */
    protected $fillable = [
        'notulen_id',
        'path',     // path file foto
        'nama_file',
        //'caption',  // opsional: deskripsi foto
    ];

    /**
     * Relasi: dokumentasi milik satu notulen
     */
    /*public function notulen()
    {
        return $this->belongsTo(Notulen::class);
    }*/
    public function notulen()
    {
        return $this->belongsTo(Notulen::class, 'notulen_id');
    }

    //Accessor untuk URL gambar
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
    //Scope untuk filter dokumentasi per notulen
    public function scopeUntukNotulen($query, $notulenId)
    {
        return $query->where('notulen_id', $notulenId);
    }

}
