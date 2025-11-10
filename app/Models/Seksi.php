<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seksi extends Model
{
    use HasFactory;

    protected $table = 'seksi';

    protected $fillable = ['nama', 'deskripsi', 'kasi', 'nip'];

    public function notulens()
    {
        return $this->hasMany(Notulen::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function getLabelAttribute()
    {
        return $this->nama . ' - ' . ($this->deskripsi ?? '');
    }
}
