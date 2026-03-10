<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Desa;
use App\Models\Keunggulan;
use App\Models\Umkm;
use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Support\Str;

class DesaBanjarbaruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataDesa = [
            [
                'nama_desa' => 'Landasan Ulin Utara',
                'kecamatan' => 'Landasan Ulun',
                'kabupaten' => 'Banjarbaru',
                'provinsi' => 'Kalimantan Selatan'
            ],
            [
                'nama_desa' => 'Guntung Manggis',
                'kecamatan' => 'Landasan Ulun',
                'kabupaten' => 'Banjarbaru',
                'provinsi' => 'Kalimantan Selatan'
            ],
            [
                'nama_desa' => 'Loktabat Utara',
                'kecamatan' => 'Landasan Ulun',
                'kabupaten' => 'Banjarbaru',
                'provinsi' => 'Kalimantan Selatan'
            ],
            [
                'nama_desa' => 'Syamsudin Noor',
                'kecamatan' => 'Landasan Ulun',
                'kabupaten' => 'Banjarbaru',
                'provinsi' => 'Kalimantan Selatan'
            ],

        ];

        foreach ($dataDesa as $d) {
            $desa = Desa::create([
                'nama_desa' => $d['nama_desa'],
                'slug' => Str::slug($d['nama_desa'] . '-' . uniqid()),
                'kecamatan' => $d['kecamatan'],
                'kabupaten' => 'Banjarbaru',
                'provinsi' => 'Kalimantan Selatan',
                'jumlah_penduduk' => rand(3000, 8000),
                'deskripsi' => 'Kelurahan ini memiliki potensi unggulan di bidang wisata, UMKM, dan budaya lokal Banjar. '
            ]);

            // Keunggulan
            $keunggulanList = [
                'Wisata Danau Seran',
                'Sentral Sasirangan',
                'Perkebunan Karet',
                'Festival Budaya Banjar'
            ];

            for ($i = 0; $i < 3; $i++) {
                $namaKeunggulan = $keunggulanList[array_rand($keunggulanList)];

                Keunggulan::create([
                    'desa_id' => $desa->id,
                    'nama' => $namaKeunggulan,
                    'slug' => Str::slug($namaKeunggulan . '-' . uniqid()),
                    'kategory' => collect(['wisata', 'pertanian', 'umkm', 'budaya'])->random(),
                    'deskripsi' => 'Keunggulan-keunggulan dari ' . $desa->nama_desa
                ]);
            }

            // Umkm
             for ($i = 1; $i <= 2; $i++) {
                Umkm::create([
                    'desa_id' => $desa->id,
                    'nama' => 'UMKM Kuliner ' . $i,
                    'jenis_usaha' => 'Kuliner Khas Banjar',
                    'deskripsi' => 'Menjual produk khas seperti Soto Banjar dan Kue Bingka.',
                    'kontak' => '08' . rand(111111111, 999999999),
                ]);
            }

            // Berita
            for ($i = 1; $i <= 2; $i++) {
                $judul = 'Kegiatan Desa ' . $i . ' ' . $desa->nama_desa;

                Berita::create([
                    'desa_id' => $desa->id,
                    'judul' => $judul,
                    'slug' => Str::slug($judul . '-' . uniqid()),
                    'isi' => 'Kegiatan terbaru yang dilaksanakan di ' . $desa->nama_desa,
                    'published_at' => now(),
                ]);
            }

            //Galeri
             for ($i = 1; $i <= 3; $i++) {
                Galeri::create([
                    'desa_id' => $desa->id,
                    'foto' => 'default.jpg',
                    'keterangan' => 'Kegiatan masyarakat ' . $desa->nama_desa,
                ]);
            }
            
        }
    }
}
