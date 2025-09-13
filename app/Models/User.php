<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Atribut yang bisa diisi massal
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'seksi',
    ];

    // Atribut yang disembunyikan saat serialisasi

    protected $hidden = [
        'password',
        'remember_token',
    ];

    //Atribut yang perlu di-cast
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi: satu user bisa memiliki banyak notulen
    public function notulen()
    {
        return $this->hasMany(Notulen::class);
    }

    // Untuk foto
    public function getFotoUrlAttribute()
    {
        return $this->foto_path
            ? Storage::url($this->foto_path)
            : asset('images/default-avatar.png');
    }

}