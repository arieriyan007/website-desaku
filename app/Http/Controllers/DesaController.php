<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Desa;

class DesaController extends Controller
{
    public function index()
    {
        $desa = Desa::latest()->paginate(6);

        return view('desa.index', compact('desa'));
    }

    public function show($slug)
    {
        $desa = Desa::where('slug', $slug)
            ->with('keunggulan','umkm','berita','galeri')
            ->firstOrFail();

        
        return view('desa.show', compact('desa'));
    }
}
