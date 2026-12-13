<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan ShoeCare</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a1a1a; background: #fff; }

        /* HEADER */
        .header { background: #0f2d52; color: white; padding: 20px 30px; display: flex; align-items: center; justify-content: space-between; }
        .header-left { display: flex; align-items: center; gap: 15px; }
        .header-logo { width: 50px; height: 50px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .header-title h1 { font-size: 20px; font-weight: bold; }
        .header-title p { font-size: 11px; opacity: 0.8; margin-top: 2px; }
        .header-right { text-align: right; font-size: 10px; opacity: 0.9; }

        /* SUBHEADER */
        .subheader { background: #e8f0fe; padding: 10px 30px; border-bottom: 2px solid #0f2d52; }
        .subheader h2 { font-size: 13px; color: #0f2d52; font-weight: bold; }
        .subheader p { font-size: 10px; color: #555; margin-top: 2px; }

        /* SUMMARY CARDS */
        .summary { padding: 15px 30px; display: flex; gap: 12px; }
        .card { flex: 1; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 15px; background: #f9f9f9; }
        .card-label { font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; }
        .card-value { font-size: 16px; font-weight: bold; color: #0f2d52; margin-top: 4px; }
        .card-value.green { color: #16a34a; }
        .card-value.red { color: #dc2626; }

        /* TABLE */
        .table-section { padding: 0 30px 20px; }
        .table-section h3 { font-size: 12px; font-weight: bold; color: #0f2d52; margin-bottom: 8px; border-left: 3px solid #0f2d52; padding-left: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead tr { background: #0f2d52; color: white; }
        thead th { padding: 8px 10px; text-align: left; font-weight: 600; }
        tbody tr:nth-child(even) { background: #f5f7ff; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e8e8e8; vertical-align: top; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-green { background: #dcfce7; color: #16a34a; }
        .badge-red { background: #fee2e2; color: #dc2626; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }

        /* FOOTER */
        .footer { margin-top: 20px; padding: 12px 30px; border-top: 1px solid #e0e0e0; display: flex; justify-content: space-between; font-size: 9px; color: #888; }
        .total-row { background: #0f2d52 !important; color: white; font-weight: bold; }
        .total-row td { color: white !important; border: none !important; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-left">
            <div class="header-logo">👟</div>
            <div class="header-title">
                <h1>ShoeCare</h1>
                <p>Sistem Informasi Jasa Cuci Sepatu</p>
            </div>
        </div>
        <div class="header-right">
            <p>Laporan Bulanan</p>
            <p style="font-size:13px; font-weight:bold; margin-top:4px;">{{ $namaBulan }} {{ $tahun }}</p>
            <p style="margin-top:4px;">Dicetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
        </div>
    </div>

    {{-- SUBHEADER --}}
    <div class="subheader">
        <h2>Laporan Transaksi Bulanan — {{ $namaBulan }} {{ $tahun }}</h2>
        <p>Ringkasan seluruh transaksi dan pendapatan periode {{ $namaBulan }} {{ $tahun }}</p>
    </div>

    {{-- SUMMARY --}}
    <div class="summary">
        <div class="card">
            <div class="card-label">Total Transaksi</div>
            <div class="card-value">{{ $totalTransaksi }}</div>
        </div>
        <div class="card">
            <div class="card-label">Total Pendapatan</div>
            <div class="card-value green">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="card-label">Transaksi Lunas</div>
            <div class="card-value green">{{ $transaksiLunas }}</div>
        </div>
        <div class="card">
            <div class="card-label">Belum Bayar</div>
            <div class="card-value red">{{ $transaksiBelumBayar }}</div>
        </div>
    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="table-section">
        <h3>Detail Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Pengiriman</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($t->tgl_transaksi)->format('d M Y') }}</td>
                    <td>
                        @foreach($t->detailTransaksi as $d)
                            <div>{{ $d->layanan->nama_layanan ?? '-' }}</div>
                        @endforeach
                    </td>
                    <td>{{ ucfirst($t->jenis_pengiriman ?? '-') }}</td>
                    <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                    <td>
                        @if($t->status_pembayaran === 'Lunas')
                            <span class="badge badge-green">Lunas</span>
                        @else
                            <span class="badge badge-red">Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if($t->status == 'Selesai')
                            <span class="badge badge-green">Selesai</span>
                        @else
                            <span class="badge badge-blue">Diproses</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding: 20px; color:#888;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
                @endforelse

                {{-- Total Row --}}
                @if($transaksis->count() > 0)
                <tr class="total-row">
                    <td colspan="5" style="text-align:right; font-weight:bold;">Total Pendapatan (Lunas)</td>
                    <td colspan="3">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <div>© {{ date('Y') }} ShoeCare — Sistem Informasi Jasa Cuci Sepatu</div>
        <div>Laporan ini digenerate otomatis oleh sistem</div>
    </div>

</body>
</html>