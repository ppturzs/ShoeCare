<?php

namespace App\Http\Controllers;

use App\Models\Proses;
use App\Models\Transaksi;
use App\Models\Teknisi;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class ProsesController extends Controller
{
    public function index()
    {
        $proses = Proses::with(['transaksi.pelanggan', 'teknisi'])
            ->latest()
            ->paginate(10);
        return view('proses.index', compact('proses'));
    }

    public function create()
    {
        $transaksis = Transaksi::with('pelanggan')->get();
        $teknisis   = Teknisi::all();
        return view('proses.create', compact('transaksis', 'teknisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|exists:transaksi,id_transaksi',
            'id_teknisi'   => 'required|exists:teknisi,id_teknisi',
            'status'       => 'required|in:Diproses,Selesai',
        ]);

        Proses::create($request->all());

        return redirect()->route('proses.index')
            ->with('success', 'Proses berhasil ditambahkan.');
    }

    public function edit(Proses $proses)
    {
        $transaksis = Transaksi::with('pelanggan')->get();
        $teknisis   = Teknisi::all();
        return view('proses.edit', compact('proses', 'transaksis', 'teknisis'));
    }

    public function update(Request $request, Proses $proses)
    {
        // Jika hanya update status (dari dropdown di index)
        if ($request->has('status') && !$request->has('id_transaksi')) {
            $request->validate([
                'status' => 'required|in:Diproses,Selesai',
            ]);

            $proses->update(['status' => $request->status]);

            $transaksi = Transaksi::find($proses->id_transaksi);
            if ($transaksi) {
                $transaksi->status = $request->status === 'Selesai' ? 'Selesai' : 'Diproses';
                $transaksi->save();

                if ($request->status === 'Selesai') {
                    $this->kirimNotifikasiSelesai($transaksi);
                }
            }

            return redirect()->route('proses.index')
                ->with('success', 'Status berhasil diperbarui.');
        }

        // Jika dari form Edit lengkap
        $request->validate([
            'id_transaksi' => 'required|exists:transaksi,id_transaksi',
            'id_teknisi'   => 'required|exists:teknisi,id_teknisi',
            'status'       => 'required|in:Diproses,Selesai',
        ]);

        $proses->update($request->all());

        $transaksi = Transaksi::find($proses->id_transaksi);
        if ($transaksi) {
            $transaksi->status = $request->status === 'Selesai' ? 'Selesai' : 'Diproses';
            $transaksi->save();

            if ($request->status === 'Selesai') {
                $this->kirimNotifikasiSelesai($transaksi);
            }
        }

        return redirect()->route('proses.index')
            ->with('success', 'Proses berhasil diperbarui.');
    }

    public function show($id)
    {
        $proses = Proses::with([
            'transaksi.pelanggan',
            'transaksi.detailTransaksi.layanan',
            'teknisi'
        ])->findOrFail($id);

        return view('proses.show', compact('proses'));
    }

    public function destroy(Proses $proses)
    {
        $proses->delete();

        return redirect()->route('proses.index')
            ->with('success', 'Proses berhasil dihapus.');
    }

    private function kirimNotifikasiSelesai(Transaksi $transaksi): void
    {
        try {
            $transaksi->load('pelanggan', 'detailTransaksi.layanan');
            WhatsappService::kirimPesananSelesai($transaksi);
        } catch (\Exception $e) {
            \Log::warning('Gagal kirim WA: ' . $e->getMessage());
        }
    }
}