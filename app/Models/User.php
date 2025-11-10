<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Kolom yang bisa diisi massal
     */
    protected $fillable = [
        'name',
        'username',
        'role',
        'seksi_id',
        'nip',
        'password',
        'foto_path',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: satu user bisa memiliki banyak notulen
     */
    public function notulen()
    {
        return $this->hasMany(Notulen::class);
    }

    /**
     * Relasi: satu user milik satu seksi
     */
    public function seksi()
    {
        return $this->belongsTo(Seksi::class);
    }

    /**
     * Accessor: URL foto profil
     */
    public function getFotoUrlAttribute()
    {
        return $this->foto_path
            ? Storage::url($this->foto_path)
            : asset('images/default-avatar.png');
    }

    /**
     * Accessor: nama kepala seksi dari relasi seksi
     */
    public function getNamaKasiAttribute()
    {
        return $this->seksi->kasi ?? '-';
    }

    /**
     * Accessor: NIP kepala seksi dari relasi seksi
     */
    public function getNipKasiAttribute()
    {
        return $this->seksi->nip ?? '-';
    }

    /**
     * Accessor: nama seksi
     */
    public function getNamaSeksiAttribute()
    {
        return $this->seksi->nama ?? '-';
    }
}
