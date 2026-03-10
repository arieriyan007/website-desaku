<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    // plurel kita ubah ke bahasa indonesia
    protected $table = 'galeri';

    protected $fillable = [
        'desa_id',
        'foto',
        'keterangan'
    ];


    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }
}
