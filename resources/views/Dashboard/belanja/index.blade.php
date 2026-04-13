<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengajuan Belanja Rutin') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-6xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <a href="{{ route('belanja.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">+ Tambah Pengajuan</a>

            @if(session('success'))
                <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <table class="w-full mt-6 border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Nama Barang</th>
                        <th class="border px-4 py-2">Jumlah</th>
                        <th class="border px-4 py-2">Satuan</th>
                        <th class="border px-4 py-2">Kategori</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td class="border px-4 py-2">{{ $item->nama_barang }}</td>
                            <td class="border px-4 py-2">{{ $item->jumlah }}</td>
                            <td class="border px-4 py-2">{{ $item->satuan }}</td>
                            <td class="border px-4 py-2">{{ $item->kategori }}</td>
                            <td class="border px-4 py-2">{{ $item->status }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('belanja.edit', $item->id) }}" class="text-blue-600">Edit</a> |
                                <form action="{{ route('belanja.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
