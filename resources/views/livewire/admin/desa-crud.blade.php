<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">
        CRUD Desa
    </h1>

    @if (session()->has('message'))
        <div class="bg-green-200 p-3 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- FORM -->
    <div class="bg-white p-6 rounded shadow mb-6">

        <input type="text" wire:model="nama_desa" placeholder="Nama Desa" class="border p-2 w-full mb-2">

        <input type="text" wire:model="kecamatan" placeholder="Kecamatan" class="border p-2 w-full mb-2">

        <input type="text" wire:model="kabupaten" placeholder="Kabupaten" class="border p-2 w-full mb-2">

        <input type="text" wire:model="provinsi" placeholder="Provinsi" class="border p-2 w-full mb-2">

        <input type="number" wire:model="jumlah_penduduk" placeholder="Jumlah Penduduk" class="border p-2 w-full mb-2">

        <textarea wire:model="deskripsi" placeholder="Deskripsi Desa" class="border p-2 w-full mb-2"></textarea>

        <button wire:click="store" class="bg-green-600 text-white px-4 py-2 rounded">
            Simpan
        </button>

        <button wire:click="update" class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </div>

    <!-- TABLE -->
    <table class="w-full bg-white shadow rounded">

        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Nama Desa</th>
                <th class="p-2">Kecamatan</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($desas as $desa)
            <tr class="border-t">
                <td class="p-2">{{ $desa->nama_desa }}</td>
                <td class="p-2">{{ $desa->kecamatan }}</td>

                <td class="p-2 space-x-2">
                    <button wire:click="edit({{ $desa->id }})" class="bg-yellow-500 text-white px-2 py-1 rounded">
                        Edit
                    </button>

                    <button wire:click="delete({{ $desa->id }})" class="bg-red-600 text-white px-2 py-1 rounded">
                        Hapus
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>