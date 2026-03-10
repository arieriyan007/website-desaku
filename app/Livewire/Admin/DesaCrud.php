<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Desa;
use Illuminate\Support\Str;

class DesaCrud extends Component
{
    public $nama_desa, $kecamatan, $kabupaten, $provinsi, $deskripsi, $jumlah_penduduk;
    public $desa_id;

    public function render()
    {
        return view('livewire.admin.desa-crud', [
            'desas' => Desa::latest()->get()
        ]);
    }

    public function store()
    {
        $this->validate([
            'nama_desa' => 'required'
        ]);

        Desa::create([
            'nama_desa' => $this->nama_desa,
            'slug' => Str::slug($this->nama_desa),
            'kecamatan' => $this->kecamatan,
            'kabupaten' => $this->kabupaten,
            'provinsi' => $this->provinsi,
            'deskripsi' => $this->deskripsi,
            'jumlah_penduduk' => $this->jumlah_penduduk
        ]);

        $this->reset();

        session()->flash('message', 'Desa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $desa = Desa::find($id);

        $this->desa_id = $desa->id;
        $this->nama_desa = $desa->nama_desa;
        $this->kecamatan = $desa->kecamatan;
        $this->kabupaten = $desa->kabupaten;
        $this->provinsi = $desa->provinsi;
        $this->deskripsi = $desa->deskripsi;
        $this->jumlah_penduduk = $desa->jumlah_penduduk;
    }

    public function update()
    {
        $desa = Desa::find($this->desa_id);

        $desa->update([
            'nama_desa' => $this->nama_desa,
            'kecamatan' => $this->kecamatan,
            'kabupaten' => $this->kabupaten,
            'provinsi' => $this->provinsi,
            'deskripsi' => $this->deskripsi,
            'jumlah_penduduk' => $this->jumlah_penduduk
        ]);

        $this->reset();

        session()->flash('message', 'Desa berhasil diupdate');
    }

    public function delete($id)
    {
        Desa::find($id)->delete();
    }
}