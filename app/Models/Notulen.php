<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notulen extends Model
{
    use HasFactory;

    // Atribut yang bisa diisi massal
    protected $fillable = [
        'rapat_id',
        'user_id',
        'seksi',
        'deskripsi',
        'hari',
        'tanggal',
        'pemimpin_rapat',
        'peserta_rapat',
        'tempat_rapat',
        'jenis_rapat_id',
        'tema_rapat',
        'narasumber',
        'isi',
    ];

    // Relasi: satu notulen bisa memiliki banyak dokumentasi (foto)
    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class);
    }

    // Relasi: notulen dimiliki oleh satu user (notulis)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: notulen terkait dengan satu rapat
    public function rapat()
    {
        return $this->belongsTo(Rapat::class);
    }

    // Relasi: notulen terkait dengan satu jenis rapat
    public function jenisRapat()
    {
        return $this->belongsTo(JenisRapat::class);
    }
}
