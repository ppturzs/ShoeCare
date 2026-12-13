<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WhatsappService
{
    public static function kirimPesananSelesai($transaksi): void
    {
        if (!$transaksi->pelanggan || !$transaksi->pelanggan->no_telp) return;

        $nomorWa = $transaksi->pelanggan->no_telp;
        $noTrx   = '#TRX-' . str_pad($transaksi->id_transaksi, 4, '0', STR_PAD_LEFT);

        $pesan = "Halo, {$transaksi->pelanggan->nama}! 👟\n\n"
               . "Kabar baik! Pesanan kamu *{$noTrx}* sudah selesai dicuci dan siap diambil.\n\n"
               . "Total Bayar: Rp " . number_format($transaksi->total_bayar, 0, ',', '.') . "\n\n"
               . "Terima kasih telah mempercayakan perawatan sepatu kamu kepada *ShoeCare*! 🙌";

        Http::withHeaders([
            'Authorization' => env('FONNTE_TOKEN'),
        ])->post('https://api.fonnte.com/send', [
            'target'  => $nomorWa,
            'message' => $pesan,
        ]);
    }
}