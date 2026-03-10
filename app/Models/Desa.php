<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Desa extends Model
{
    use HasFactory;

    protected $table = 'desa';

    protected $fillable = [
        'nama_desa',
        'slug',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'luas_wilayah',
        'jumlah_penduduk',
        'deskripsi',
        'foto',
        'latitude',
        'longitude'
    ];

    public function keunggulan()
    {
        return $this->hasMany(Keunggulan::class);
    }

    public function umkm()
    {
        return $this->hasMany(Umkm::class);
    }

    public function berita()
    {
        return $this->hasMany(Berita::class);
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class);
    }
}
