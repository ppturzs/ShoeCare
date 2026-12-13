<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Proses;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? Carbon::now()->month);
        $tahun = (int) ($request->tahun ?? Carbon::now()->year);

        $totalPendapatan = Transaksi::whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->where('status_pembayaran', 'Lunas')
            ->sum('total_bayar');

        $totalPendapatanBulanLalu = Transaksi::whereMonth('tgl_transaksi', Carbon::now()->subMonth()->month)
            ->whereYear('tgl_transaksi', Carbon::now()->subMonth()->year)
            ->where('status_pembayaran', 'Lunas')
            ->sum('total_bayar');

        $totalTransaksi = Transaksi::whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->count();

        $transaksiLunas = Transaksi::whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->where('status_pembayaran', 'Lunas')
            ->count();

        $transaksiBelumBayar = Transaksi::whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->where('status_pembayaran', 'Belum Bayar')
            ->count();

        $transaksis = Transaksi::with('pelanggan')
            ->whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10);

        // REVISI: Menggabungkan Antrian, Pencucian, Penjemuran menjadi Diproses
        $prosesDiproses  = Proses::where('status', 'Diproses')->count();
        
        $prosesSelesai   = Proses::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->where('status', 'Selesai')
            ->count();

        return view('laporan.index', compact(
            'bulan', 'tahun',
            'totalPendapatan', 'totalPendapatanBulanLalu',
            'totalTransaksi', 'transaksiLunas', 'transaksiBelumBayar',
            'transaksis',
            // Variabel disesuaikan dengan view
            'prosesDiproses', 'prosesSelesai'
        ));
    }

    public function exportPdf(Request $request)
    {
        $bulan = (int) ($request->bulan ?? Carbon::now()->month);
        $tahun = (int) ($request->tahun ?? Carbon::now()->year);

        $transaksis = Transaksi::with('pelanggan', 'detailTransaksi.layanan')
            ->whereMonth('tgl_transaksi', $bulan)
            ->whereYear('tgl_transaksi', $tahun)
            ->latest()
            ->get();

        $totalPendapatan     = $transaksis->where('status_pembayaran', 'Lunas')->sum('total_bayar');
        $totalTransaksi      = $transaksis->count();
        $transaksiLunas      = $transaksis->where('status_pembayaran', 'Lunas')->count();
        $transaksiBelumBayar = $transaksis->where('status_pembayaran', 'Belum Bayar')->count();
        $namaBulan           = Carbon::create()->month($bulan)->translatedFormat('F');

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'transaksis', 'totalPendapatan', 'totalTransaksi',
            'transaksiLunas', 'transaksiBelumBayar',
            'bulan', 'tahun', 'namaBulan'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("laporan-{$namaBulan}-{$tahun}.pdf");
    }
}