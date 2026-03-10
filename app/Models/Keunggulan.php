<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keunggulan extends Model
{
    use HasFactory;

    protected $table = 'keunggulan';

    protected $fillable = [
        'desa_id',
        'nama',
        'slug',
        'kategori',
        'deskripsi',
        'foto',
        'lokasi_maps'
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }
}
