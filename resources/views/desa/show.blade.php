@extends('layouts.app')

@section('content')

{{-- Hero Desa --}}
<section class="bg-gradient-to-r from-green-700 to-emerald-500 text-white py-16">
    <div class="max-w-6xl mx-auto px-4">
        <div class="bg-white/10 backdrop-blur-md p-10 rounded-2xl shadow-2xl">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6 tracking-tight 
               transition duration-700 hover:scale-105 text-center">
                {{ $desa->nama_desa }}
            </h1>
            <p class="text-lg md:text-xl opacity-90 mb-4 text-center tracking-wide">
                Kecamatan {{ $desa->kecamatan }}, {{ $desa->kabupaten }}
            </p>
            <p class="max-w-2xl mx-auto text-white/90 leading-relaxed">
                {{ $desa->deskripsi }}
            </p>
            <!-- Divider modern -->
        <div class="w-24 h-1 bg-white/70 mx-auto mt-8 rounded-full"></div>
        </div>
    </div>
</section>

{{-- statistik --}}
<section class="bg-white py-10 shadow">
    <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-4 gap-6 text-center">

        <div class="">
            <h2 class="text-2xl font-bold text-green-600">
                {{ number_format($desa->jumlah_penduduk) }}
            </h2>
            <p class="text-gray-500">Penduduk</p>
        </div>

        <div class="">
            <h2 class="text-2xl font-bold text-green-600">
                {{ $desa->keunggulan->count() }}
            </h2>
            <p class="text-gray-500">Keunggulan</p>
        </div>

        <div class="">
            <h2 class="text-2xl font-bold text-green-600">
                {{ $desa->umkm->count() }}
            </h2>
            <p class="text-gray-500">UMKM</p>
        </div>

        <div class="">
            <h2 class="text-2xl font-bold text-green-600">
                {{ $desa->berita->count() }}
            </h2>
            <p class="text-gray-500">Berita</p>
        </div>

    </div>
</section>

{{-- keunggulan --}}
<section class="py-16 bg-gray-100">
    <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
            <h2 class="text-3xl font-bold transition duration-500 hover:scale-120">
                Keunggulan Desa
            </h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($desa->keunggulan as $dk)
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h3 class="text-xl font-semobold mb-2">
                    {{ $dk->nama }}
                </h3>
                <p class="text-sm text-green-600 mb-2">
                    {{ ucfirst($dk->kategori) }}
                </p>
                <p class="text-gray-600">{{ $dk->deskripsi }}</p>
            </div>
                
            @endforeach
        </div>
    </div>
</section>

{{-- umkm --}}
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
   <div class="text-center mb-12">
            <h2 class="text-3xl font-bold transition duration-500 hover:scale-120">
                UMKM
            </h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mt-3 rounded-full"></div>
        </div>

        <div class="grid mb:grid-cols-3 gap-6">
            @foreach ($desa->umkm as $du)
                <div class="bg-gray-100 p-6 rounded-xl shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-2">
                        {{ $du->nama }}
                    </h3>
                    <p class="text-sm text-green-600 mb-2">
                        {{ $du->jenis_usaha }}
                    </p>
                    <p class="text-gray-600">
                        {{ $du->deskripsi }}
                    </p>
                    <p class="mt-3 text-sm">
                        {{ $du->kontak }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- berita --}}
<section class="py-16 bg-gray-100">
    <div class="max-w-6xl mx-auto px-4">
    <div class="text-center mb-12">
            <h2 class="text-3xl font-bold transition duration-500 hover:scale-120">
                Berita Desa
            </h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mt-3 rounded-full"></div>
        </div>
        
        <div class="space-y-6">
            @foreach($desa->berita as $db)
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold mb-2">
                        {{ $db->judul }}
                    </h3>
                    <p class="text-sm text-gray-500 mb-3">
                        {{ \Carbon\Carbon::parse($db->published_at)->format('d M Y') }}
                    </p>
                    <p class="text-gray-600">
                        {{ Str::limit($db->isi, 150) }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Galeri --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
   <div x-data="{ open: false, img: '' }">
      <div class="text-center mb-12">
            <h2 class="text-3xl font-bold transition duration-500 hover:scale-120">
                Galeri Desa
            </h2>
            <div class="w-20 h-1 bg-green-600 mx-auto mt-3 rounded-full"></div>
        </div>

    <div class="grid md:grid-cols-4 gap-6">
        @foreach ($desa->galeri as $dg)
            <div @click="open = true; img='{{ asset('images/default.jpg') }}'"
                 class="relative group overflow-hidden rounded-2xl shadow-lg cursor-pointer">

                <img src="{{ asset('images/default.jpg') }}"
                     class="w-full h-48 object-cover transform transition duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-black/50 opacity-0 
                            group-hover:opacity-100 transition duration-500 
                            flex items-center justify-center">
                    <span class="text-white text-lg font-semibold">
                        Lihat Foto
                    </span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal -->
    <div x-show="open"
         class="fixed inset-0 bg-black/80 flex items-center justify-center z-50"
         @click="open = false">

        <img :src="img" class="max-w-3xl rounded-xl shadow-2xl">
    </div>

</div>
    </div>
</section>