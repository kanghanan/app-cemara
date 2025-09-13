<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapat extends Model
{
    protected $fillable = ['tanggal', 'waktu', 'tempat', 'jenis', 'agenda', 'penanggung_jawab', 'seksi'];
}
