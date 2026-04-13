<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PengajuanBelanja;
use Illuminate\Support\Facades\Auth;

class BelanjaController extends Controller
{
    public function index()
    {
        $data = PengajuanBelanja::where('user_id', Auth::id())->get();
        return view('Dashboard.belanja.index', compact('data'));
    }

    public function create()
    {
        return view('Dashboard.belanja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'jumlah' => 'required|integer',
            'satuan' => 'nullable|string',
            'kategori' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        PengajuanBelanja::create([
            'user_id' => Auth::id(),
            'nama_pengajuan' => 'Belanja ' . now()->format('d M Y'),
            'nama_barang' => $request->nama_barang,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('belanja.index')->with('success', 'Pengajuan belanja berhasil ditambahkan!');
    }

    public function edit(PengajuanBelanja $belanja)
    {
        return view('Dashboard.belanja.edit', compact('belanja'));
    }

   public function update(Request $request, PengajuanBelanja $belanja)
{
    $request->validate([
        'nama_barang' => 'required|string|max:255',
        'jumlah' => 'required|integer',
        'satuan' => 'nullable|string',
        'kategori' => 'nullable|string',
        'keterangan' => 'nullable|string',
    ]);

    // update data
    $belanja->update([
        'nama_barang' => $request->nama_barang,
        'jumlah' => $request->jumlah,
        'satuan' => $request->satuan,
        'kategori' => $request->kategori,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('belanja.index')->with('success', 'Pengajuan belanja berhasil diupdate!');
}

    public function destroy(PengajuanBelanja $belanja)
    {
        $belanja->delete();
        return redirect()->route('belanja.index')->with('success', 'Data belanja berhasil dihapus!');
    }
}
