<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBelanja;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $pengajuan = PengajuanBelanja::where('status', 'approved_finance')->get();
        return view('payment.index', compact('pengajuan'));
    }

    public function markPaid($id)
    {
        $pengajuan = PengajuanBelanja::findOrFail($id);
        $pengajuan->status = 'paid';
        $pengajuan->save();

        return redirect()->back()->with('success', 'Dana sudah diberikan ke pengaju.');
    }
}
