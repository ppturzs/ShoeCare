<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    private function setupMidtrans()
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized  = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds        = config('midtrans.is_3ds');
    }

    // ===== USER — Bayar pesanan =====
    public function userPay($id)
    {
        $this->setupMidtrans();

        $pelanggan = Auth::guard('pelanggan')->user();
        $transaksi = $pelanggan->transaksi()->findOrFail($id);

        if ($transaksi->status_pembayaran === 'Lunas') {
            return back()->with('error', 'Pesanan ini sudah dibayar.');
        }

        $params = [
            'transaction_details' => [
                'order_id'     => 'TRX-' . $transaksi->id_transaksi . '-' . time(),
                'gross_amount' => (int) $transaksi->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $pelanggan->nama,
                'email'      => $pelanggan->email,
                'phone'      => $pelanggan->no_telp ?? '',
            ],
            'item_details' => $transaksi->detailTransaksi->map(function ($d) {
                return [
                    'id'       => $d->id_detail,
                    'price'    => (int) $d->subtotal,
                    'quantity' => 1,
                    'name'     => $d->layanan->nama_layanan ?? 'Layanan',
                ];
            })->toArray(),
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return view('user.pesanan.payment', compact('transaksi', 'snapToken'));
    }

    // ===== ADMIN — Bayar pesanan pelanggan langsung =====
    public function adminPay($id)
    {
        $this->setupMidtrans();

        $transaksi = Transaksi::with(['pelanggan', 'detailTransaksi.layanan'])->findOrFail($id);

        if ($transaksi->status_pembayaran === 'Lunas') {
            return back()->with('error', 'Transaksi ini sudah lunas.');
        }

        $params = [
            'transaction_details' => [
                'order_id'     => 'TRX-' . $transaksi->id_transaksi . '-' . time(),
                'gross_amount' => (int) $transaksi->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $transaksi->pelanggan->nama ?? 'Pelanggan',
                'email'      => $transaksi->pelanggan->email ?? 'pelanggan@shoecare.com',
                'phone'      => $transaksi->pelanggan->no_telp ?? '',
            ],
            'item_details' => $transaksi->detailTransaksi->map(function ($d) {
                return [
                    'id'       => $d->id_detail,
                    'price'    => (int) $d->subtotal,
                    'quantity' => 1,
                    'name'     => $d->layanan->nama_layanan ?? 'Layanan',
                ];
            })->toArray(),
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return view('transaksi.payment', compact('transaksi', 'snapToken'));
    }

    // ===== Tandai Lunas Manual (Admin) =====
    public function adminMarkLunas($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status_pembayaran' => 'Lunas']);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}