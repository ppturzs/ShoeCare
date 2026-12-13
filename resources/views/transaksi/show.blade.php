<x-admin-layout header="Detail Transaksi">

    <div class="max-w-4xl mx-auto space-y-6">

        {{-- Info Transaksi --}}
        <div class="rounded-xl bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Informasi Transaksi</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Pelanggan</p>
                    <p class="font-medium text-gray-800">{{ $transaksi->pelanggan->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal</p>
                    <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Total Harga</p>
                    <p class="font-medium text-gray-800">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Jenis Pengiriman</p>
                    <p class="font-medium text-gray-800">{{ ucfirst($transaksi->jenis_pengiriman ?? '-') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Status Pembayaran</p>
                    @if($transaksi->status_pembayaran === 'Lunas')
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Lunas</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Belum Bayar</span>
                    @endif
                </div>
                <div>
                    <p class="text-gray-500">Status Pengerjaan</p>
                    @if($transaksi->status == 'Selesai')
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Selesai</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Diproses</span>
                    @endif
                </div>
                @if($transaksi->alamat_pengiriman)
                <div class="col-span-2">
                    <p class="text-gray-500">Alamat Pengiriman</p>
                    <p class="font-medium text-gray-800">{{ $transaksi->alamat_pengiriman }}</p>
                </div>
                @endif
                @if($transaksi->alasan_batal)
                <div class="col-span-2">
                    <p class="text-gray-500">Alasan Batal</p>
                    <p class="font-medium text-red-600">{{ $transaksi->alasan_batal }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Detail Sepatu --}}
        <div class="rounded-xl bg-white shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700">Detail Sepatu</h3>
            </div>
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Layanan</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Jenis Sepatu</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Catatan</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($transaksi->detailTransaksi as $detail)
                    <tr>
                        <td class="px-6 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3 text-gray-800">{{ $detail->layanan->nama_layanan ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-700">{{ $detail->jenis_sepatu ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-500">{{ $detail->catatan ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-700">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('transaksi.index') }}"
           class="inline-block rounded-md bg-gray-100 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
            ← Kembali
        </a>

    </div>

</x-admin-layout>