<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'judul_rapat',
        'agenda',
        'tanggal',
        'waktu',
        'tempat',
        'jenis_rapat_id',
        'seksi_id',
        'penanggung_jawab',
    ];

    // Relasi ke tabel jenis_rapats
    public function jenisRapat()
    {
        return $this->belongsTo(JenisRapat::class, 'jenis_rapat_id');   
    }

    // Relasi ke tabel seksi
    public function seksi()
    {
        return $this->belongsTo(Seksi::class);
    }
}
