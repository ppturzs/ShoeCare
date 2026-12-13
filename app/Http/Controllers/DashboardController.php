<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Proses;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTransaksi  = Transaksi::count();
        $totalPelanggan  = Pelanggan::count();
        $totalLayanan    = Layanan::count();
        $totalPendapatan = Transaksi::where('status_pembayaran', 'Lunas')->sum('total_bayar');

        $statusPembayaran = Transaksi::selectRaw('status_pembayaran, count(*) as total')
            ->groupBy('status_pembayaran')
            ->pluck('total', 'status_pembayaran');
        $transaksiTerbaru = Transaksi::with('pelanggan')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalTransaksi',
            'totalPelanggan',
            'totalLayanan',
            'totalPendapatan',
            'statusPembayaran',
            'transaksiTerbaru'
        ));
    }
}