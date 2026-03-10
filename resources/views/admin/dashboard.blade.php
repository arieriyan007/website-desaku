@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-8">
        Dashboard Admin
    </h1>

    <div class="grid md:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold">Total Desa</h2>
            <p class="text-3xl text-green-600 mt-2">
                {{ \App\Models\Desa::count() }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold">Keunggulan</h2>
            <p class="text-3xl text-green-600 mt-2">
                {{ \App\Models\Keunggulan::count() }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold">UMKM</h2>
            <p class="text-3xl text-green-600 mt-2">
                {{ \App\Models\Umkm::count() }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-xl font-semibold">Berita</h2>
            <p class="text-3xl text-green-600 mt-2">
                {{ \App\Models\Berita::count() }}
            </p>
        </div>

       
    </div>

</div>

<livewire:admin.desa-crud/>

@endsection