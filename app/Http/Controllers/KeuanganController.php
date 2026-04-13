<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBelanja;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index()
    {
        // tampilkan semua pengajuan yang masih pending
        $pengajuan = PengajuanBelanja::where('status', 'pending')->get();
        return view('keuangan.index', compact('pengajuan'));
    }

    public function approve($id)
    {
        $pengajuan = PengajuanBelanja::findOrFail($id);
        $pengajuan->status = 'approved_finance';
        $pengajuan->save();

        return redirect()->back()->with('success', 'Pengajuan disetujui oleh keuangan.');
    }

    public function reject($id)
    {
        $pengajuan = PengajuanBelanja::findOrFail($id);
        $pengajuan->status = 'rejected';
        $pengajuan->save();

        return redirect()->back()->with('error', 'Pengajuan ditolak.');
    }
}
