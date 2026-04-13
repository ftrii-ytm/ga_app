<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pengajuan Belanja') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-3xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('belanja.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" class="w-full border p-2 rounded" required>
                </div>

                <div class="mb-4">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="w-full border p-2 rounded">
                </div>

                <div class="mb-4">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="w-full border p-2 rounded">
                </div>

                <div class="mb-4">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="w-full border p-2 rounded"></textarea>
                </div>

                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan</button>
                <a href="{{ route('belanja.index') }}" class="ml-2 text-gray-700">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
