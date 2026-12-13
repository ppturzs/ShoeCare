<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $serverKey    = config('midtrans.server_key');
        $hashed       = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        // Verifikasi signature
        if ($hashed !== $request->signature_key) {
            Log::warning('Midtrans: Invalid signature', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId           = $request->order_id;
        $transactionStatus = $request->transaction_status;
        $fraudStatus       = $request->fraud_status;

        // Ambil id_transaksi dari order_id (format: TRX-{id_transaksi})
        $idTransaksi = str_replace('TRX-', '', $orderId);
        $transaksi   = Transaksi::find($idTransaksi);

        if (!$transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $transaksi->update(['status_pembayaran' => 'Lunas']);
            }
        } elseif ($transactionStatus == 'settlement') {
            $transaksi->update(['status_pembayaran' => 'Lunas']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $transaksi->update(['status_pembayaran' => 'Belum Bayar']);
        } elseif ($transactionStatus == 'pending') {
            $transaksi->update(['status_pembayaran' => 'Belum Bayar']);
        }

        return response()->json(['message' => 'OK']);
    }
}