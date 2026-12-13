<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pelanggan  = Auth::guard('pelanggan')->user();
        $transaksis = $pelanggan->transaksi()
            ->with('detailTransaksi.layanan', 'proses')
            ->latest()
            ->get();

        $totalPesanan   = $transaksis->count();
        $pesananAktif   = $transaksis->where('status', 'aktif')->count();
        $pesananSelesai = $transaksis->where('status', 'selesai')->count();
        $pesananDibatal = $transaksis->where('status', 'dibatalkan')->count();

        return view('user.dashboard', compact(
            'pelanggan',
            'transaksis',
            'totalPesanan',
            'pesananAktif',
            'pesananSelesai',
            'pesananDibatal'
        ));
    }
}