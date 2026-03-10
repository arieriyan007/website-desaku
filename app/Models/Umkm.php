<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';

    protected $fillable = [
        'desa_id',
        'nama',
        'jenis_usaha',
        'deskripsi',
        'kontak',
        'foto'
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }
}
