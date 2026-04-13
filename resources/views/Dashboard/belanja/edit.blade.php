<!-- resources/views/Dashboard/belanja/edit.blade.php -->

<x-app-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-2xl font-semibold mb-6">Edit Pengajuan Belanja</h1>

        <!-- Menampilkan pesan error validasi -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('belanja.update', $belanja->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-1" for="nama_barang">Nama Barang:</label>
                <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $belanja->nama_barang) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1" for="jumlah">Jumlah:</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $belanja->jumlah) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1" for="satuan">Satuan:</label>
                <input type="text" id="satuan" name="satuan" value="{{ old('satuan', $belanja->satuan) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1" for="kategori">Kategori:</label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $belanja->kategori) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-1" for="keterangan">Keterangan:</label>
                <textarea id="keterangan" name="keterangan"
                          class="w-full border border-gray-300 rounded px-3 py-2">{{ old('keterangan', $belanja->keterangan) }}</textarea>
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Update
            </button>
        </form>
    </div>
</x-app-layout>
