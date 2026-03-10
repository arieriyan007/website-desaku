@extends('layouts.app')

@section('content')

{{-- Hero --}}
{{-- <div class="max-w-7xl mx-auto px-4 py-10">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Daftar Desa Kota Banjarbaru
    </h1>

    <div class="grid md:grid-cols-3 gap-6">
        @foreach ( $desa as $d )
            <div class="bg-white shadow-md raounded-xl p-6 hover:shadow-xl transition">
                <h2 class="text-xl font-semibold mb-2">
                    {{ $d->nama_desa }}
                </h2>

                <p class="text-gray-600 text-sm mb-2">
                    Kecamatan: {{ $d->kecamatan }}
                </p>

                <a href="{{ route('desa.show', $d->slug) }}" 
                    class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    Lihat Detail
                </a>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $desa->links() }}
    </div>

</div>
@endsection --}}

<section class="bg-gradient-to-r from-green-700 to-emerald-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text--4xl md:text-5xl font-bold mb-4">
            Portal Informasi Desa di Banjarbaru
        </h1>
        <p class="text-lg opacity-90">
            Menampilkan potensi dan keunggulan setiap desa secara digital
        </p>

        <div class="mt-8">
            <span class="bg-white text-green-700 px-6 py-3 rounded-full font-semibold shadow-lg">
                Total Desa : {{ $desa->total() }}
            </span>
        </div>

    </div>
</section>

{{-- List Desa --}}
<section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">

        <div class="grid md:grid-cols-3 gap-8">
            @foreach ($desa as $d)
            <div class="bg-white rounded-2xl shadow-md p-6 transform transiton duration-300 hover:-translate-y-2 hover:shadow-2xl">

                <h2 class="text-2xl font-semibold mb-3 text-gray-800">
                    {{ $d->nama_desa }}
                </h2>

                <p class="text-gray-500 mb-2">
                    Kecamatan : {{ $d->kecamatan }}
                </p>

                <p class="text-gray-500 mb-6">
                    {{ number_format($d->jumlah_penduduk) }} Penduduk
                </p>

                <a href="{{ route('desa.show', $d->slug) }}" 
                    class="inline-block bg-green-600 text-white px-5 py-2 rounded-xl
                    transition duration-300 hover:bg-green-700 hover:scale-105">
                    Lihat Detail ->
                </a>

            </div>
                
            @endforeach
        </div>

        <div class="mt-10">
            {{ $desa->links() }}
        </div>

    </div>

</section>