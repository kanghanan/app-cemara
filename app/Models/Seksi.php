<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seksi extends Model
{
    use HasFactory;

    protected $table = 'seksi';

    protected $fillable = ['nama', 'keterangan'];

    // Relasi jika notulen terhubung ke seksi
    public function notulens()
    {
        return $this->hasMany(Notulen::class);
    }
}