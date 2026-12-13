<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Selesai</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .header { background: #001f3f; padding: 32px; text-align: center; }
        .header h1 { color: #6cf8bb; font-size: 24px; margin: 0; }
        .header p { color: #d8dadc; font-size: 14px; margin: 8px 0 0; }
        .body { padding: 32px; }
        .body h2 { color: #001f3f; font-size: 18px; margin-bottom: 8px; }
        .body p { color: #444; font-size: 14px; line-height: 1.6; margin: 0 0 16px; }
        .badge { display: inline-block; background: #e6faf3; color: #006c49; border: 1px solid #6cf8bb; border-radius: 20px; padding: 6px 16px; font-size: 13px; font-weight: bold; margin-bottom: 24px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .table th { background: #f8f9fa; color: #555; font-size: 12px; text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee; }
        .table td { font-size: 13px; color: #333; padding: 10px 12px; border-bottom: 1px solid #f0f0f0; }
        .total-row td { font-weight: bold; color: #001f3f; background: #f0faf6; }
        .info-box { background: #f8f9fa; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .info-box p { margin: 4px 0; font-size: 13px; color: #555; }
        .info-box span { color: #001f3f; font-weight: bold; }
        .footer { background: #f8f9fa; padding: 24px 32px; text-align: center; border-top: 1px solid #eee; }
        .footer p { color: #888; font-size: 12px; margin: 4px 0; }
        .footer strong { color: #001f3f; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ShoeCare 👟</h1>
            <p>Layanan Cuci Sepatu Profesional</p>
        </div>

        <div class="body">
            <h2>Halo, {{ $transaksi->pelanggan->nama }}!</h2>
            <p>Kabar baik! Sepatu kamu sudah selesai dicuci dan siap untuk diambil.</p>

            <div class="badge">✅ Pesanan Selesai</div>

            <div class="info-box">
                <p>No. Transaksi : <span>#TRX-{{ str_pad($transaksi->id_transaksi, 4, '0', STR_PAD_LEFT) }}</span></p>
                <p>Tanggal       : <span>{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d M Y') }}</span></p>
                <p>Pengiriman    : <span>{{ ucfirst($transaksi->jenis_pengiriman) }}</span></p>
                <p>Pembayaran    : <span>{{ $transaksi->status_pembayaran }}</span></p>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Layanan</th>
                        <th>Jenis Sepatu</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->detailTransaksi as $i => $detail)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $detail->layanan->nama_layanan ?? '-' }}</td>
                        <td>{{ $detail->jenis_sepatu }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="3">Total Bayar</td>
                        <td>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <p>Terima kasih telah mempercayakan perawatan sepatu kamu kepada <strong>ShoeCare</strong>. Kami siap melayani kamu kembali!</p>
        </div>

        <div class="footer">
            <p><strong>ShoeCare</strong> — Laundry Sepatu Profesional</p>
            <p>Email ini dikirim otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>