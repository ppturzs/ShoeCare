<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Layanan;
use App\Models\Proses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;

class PesananController extends Controller
{
    public function index()
    {
        $pelanggan  = Auth::guard('pelanggan')->user();
        $transaksis = $pelanggan->transaksi()
            ->with('detailTransaksi.layanan', 'proses', 'rating')
            ->latest()
            ->paginate(10);
        $layanans = Layanan::all();

        return view('user.pesanan.index', compact('transaksis', 'layanans'));
    }

    public function create()
    {
        $layanans = Layanan::all();
        return view('user.pesanan.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_pengiriman'      => 'required|in:jemput,langsung',
            'alamat_pengiriman'     => 'required_if:jenis_pengiriman,jemput|nullable|string',
            'jadwal_pengiriman'     => 'required_if:jenis_pengiriman,jemput|nullable|date',
            'detail'                => 'required|array|min:1',
            'detail.*.id_layanan'   => 'required|exists:layanan,id_layanan',
            'detail.*.jenis_sepatu' => 'required|string',
            'detail.*.catatan'      => 'nullable|string',
        ]);

        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        DB::beginTransaction();

        try {
            $pelanggan = Auth::guard('pelanggan')->user();

            // =========================
            // HITUNG TOTAL SERVER SIDE
            // =========================
            $totalBayar  = 0;
            $detailItems = [];

            foreach ($request->detail as $item) {
                $layanan    = Layanan::findOrFail($item['id_layanan']);
                $hargaBahan = 0;

                $jenis = strtolower($item['jenis_sepatu'] ?? '');
                if ($jenis == 'leather') $hargaBahan = 15000;
                if ($jenis == 'suede')   $hargaBahan = 10000;
                if ($jenis == 'mesh')    $hargaBahan = 10000;

                $subtotal     = $layanan->harga + $hargaBahan;
                $totalBayar  += $subtotal;

                $detailItems[] = [
                    'layanan'      => $layanan,
                    'jenis_sepatu' => $item['jenis_sepatu'],
                    'catatan'      => $item['catatan'] ?? null,
                    'subtotal'     => $subtotal,
                    'id_layanan'   => $item['id_layanan'],
                ];
            }

            // Tambah ongkir
            $ongkir      = (int) ($request->ongkir ?? 0);
            $totalBayar += $ongkir;

            if ($totalBayar <= 0) {
                throw new \Exception('Total bayar tidak valid, minimal Rp 1.');
            }

            // =========================
            // SIMPAN TRANSAKSI
            // =========================
            $transaksi = Transaksi::create([
                'id_pelanggan'      => $pelanggan->id_pelanggan,
                'id_pengelola'      => 1,
                'tgl_transaksi'     => now()->toDateString(),
                'total_bayar'       => $totalBayar,
                'status_pembayaran' => 'Belum Bayar',
                'status'            => 'Diproses',
                'jenis_pengiriman'  => $request->jenis_pengiriman,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'jadwal_pengiriman' => $request->jadwal_pengiriman,
            ]);

            // =========================
            // SIMPAN DETAIL TRANSAKSI
            // =========================
            $midtransItems = [];
            foreach ($detailItems as $item) {
                $transaksi->detailTransaksi()->create([
                    'id_layanan'   => $item['id_layanan'],
                    'jenis_sepatu' => $item['jenis_sepatu'],
                    'catatan'      => $item['catatan'],
                    'subtotal'     => $item['subtotal'],
                ]);

                $midtransItems[] = [
                    'id'       => $item['id_layanan'],
                    'price'    => (int) $item['subtotal'],
                    'quantity' => 1,
                    'name'     => $item['layanan']->nama_layanan . ' (' . $item['jenis_sepatu'] . ')',
                ];
            }

            // Tambah ongkir ke item Midtrans
            if ($ongkir > 0) {
                $midtransItems[] = [
                    'id'       => 'ONGKIR',
                    'price'    => $ongkir,
                    'quantity' => 1,
                    'name'     => 'Ongkos Kirim',
                ];
            }

            // =========================
            // AUTO ASSIGN TEKNISI
            // =========================
            $teknisiAcak = DB::table('teknisi')->inRandomOrder()->first();

            // =========================
            // SIMPAN KE TABEL PROSES
            // =========================
            Proses::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_teknisi'   => $teknisiAcak ? $teknisiAcak->id_teknisi : null,
                'status'       => 'Antrian',
            ]);

            // =========================
            // MIDTRANS SNAP TOKEN
            // =========================
            $params = [
                'transaction_details' => [
                    'order_id'     => 'TRX-' . $transaksi->id_transaksi . '-' . time(),
                    'gross_amount' => (int) $totalBayar,
                ],
                'customer_details' => [
                    'first_name' => $pelanggan->nama,
                    'email'      => $pelanggan->email,
                    'phone'      => $pelanggan->no_telp ?? '-',
                ],
                'item_details' => $midtransItems,
            ];

            $snapToken = Snap::getSnapToken($params);

            $transaksi->update(['snap_token' => $snapToken]);

            DB::commit();

            return redirect()->route('user.pesanan.show', $transaksi->id_transaksi);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with(
                'error',
                'Gagal membuat pesanan: ' . $e->getMessage()
            );
        }
    }

    public function show($id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        $transaksi = $pelanggan->transaksi()
            ->with('detailTransaksi.layanan', 'proses', 'rating')
            ->findOrFail($id);

        return view('user.pesanan.show', compact('transaksi'));
    }

    public function batal(Request $request, $id)
    {
        $request->validate([
            'alasan_batal' => 'required|string',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();
        $transaksi = $pelanggan->transaksi()->findOrFail($id);

        if ($transaksi->status !== 'Diproses') {
            return back()->with(
                'error',
                'Pesanan tidak bisa dibatalkan karena sudah selesai atau dibatalkan.'
            );
        }

        $transaksi->update([
            'status'       => 'Dibatalkan',
            'alasan_batal' => $request->alasan_batal,
        ]);

        return redirect()->route('user.pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}