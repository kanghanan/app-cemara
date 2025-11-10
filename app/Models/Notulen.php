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
        'seksi_id',
        'deskripsi',
        'hari',
        'tanggal',
        'pemimpin_rapat',
        'peserta_rapat',
        'tempat_rapat',
        'jenis_rapat_id',
        'tema_rapat',
        'judul_rapat',       // pastikan ini ditambahkan juga
        'narasumber',
        'isi',
        'jam_mulai',
        'jam_selesai',
        'nama_notulis',
    ];

    // Relasi: satu notulen bisa memiliki banyak dokumentasi (foto)
    public function dokumentasi()
    {
        //return $this->hasMany(Dokumentasi::class, 'notulen_id');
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

    // Relasi: notulen terkait dengan satu seksi/gara
    public function seksi()
    {
        return $this->belongsTo(Seksi::class, 'seksi_id');
    }

    public function scopeTerlihatOleh($query, $user)
    {
        $role = $user->role;
        $userSeksi = $user->seksi;

        if ($role === 'seksi' && $userSeksi) {
            $query->whereHas('seksi', function ($q) use ($userSeksi) {
                $q->where('nama', $userSeksi)->orWhere('nama', 'Umum');
            });
        }
        return $query;
    }
}
