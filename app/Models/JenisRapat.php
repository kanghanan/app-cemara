<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisRapat extends Model
{
    use SoftDeletes;

    // Nama tabel eksplisit (opsional jika sesuai konvensi)
    protected $table = 'jenis_rapats';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    // Format tanggal (opsional jika ingin custom)
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}