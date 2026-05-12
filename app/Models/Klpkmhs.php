<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klpkmhs extends Model
{
    protected $fillable = ['nama_klp','kategori','anggota'];
    protected $casts = ['anggota' => 'array'];
    public function anggotaMahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'nim', 'anggota');
    }
}
