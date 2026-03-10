<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    // membuat protected $tabel agar tabel gk menggunakan plural dalam bahasa inggris (s)
    protected $table = 'berita';

    protected $fillable = [
        'desa_id',
        'judul',
        'slug',
        'isi',
        'foto',
        'published_at'
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }
}
