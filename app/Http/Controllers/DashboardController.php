<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Halaman utama setelah login
     */
    public function index()
    {
        $user = Auth::user();

        // Arahkan otomatis ke dashboard sesuai role
        switch ($user->role) {
            case 'keuangan':
                return redirect()->route('dashboard.keuangan');
            case 'payment':
                return redirect()->route('dashboard.payment');
            case 'pengaju':
            default:
                return redirect()->route('dashboard.pengaju');
        }
    }

    /**
     * Halaman dashboard keuangan
     */
    public function keuangan()
    {
        $users = User::all();
        return view('Dashboard.keuangan', compact('users'));
    }

    /**
     * Halaman dashboard pengaju
     */
    public function pengaju()
    {
        return view('Dashboard.pengaju');
    }

    /**
     * Halaman dashboard payment
     */
    public function payment()
    {
        return view('Dashboard.payment');
    }

    /**
     * Fungsi untuk menyetujui user
     */
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'approve';
        $user->save();

        return back()->with('success', 'User disetujui!');
    }

    /**
     * Fungsi untuk menolak user
     */
    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'reject';
        $user->save();

        return back()->with('success', 'User ditolak!');
    }
}
