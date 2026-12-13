<x-admin-layout header="Detail Proses Pengerjaan">
    <div class="space-y-6">
        <div class="flex items-center">
            <a href="{{ route('proses.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Info Utama -->
            <div class="rounded-xl bg-white p-6 shadow">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Transaksi</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">ID Transaksi</p>
                        <p class="text-sm font-bold text-indigo-600">#{{ $proses->transaksi->id_transaksi }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Nama Pelanggan</p>
                        <p class="text-sm font-medium text-gray-900">{{ $proses->transaksi->pelanggan->nama }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Status Pengerjaan</p>
                        <span class="inline-block mt-1 rounded-full px-3 py-1 text-xs font-bold 
                            {{ strtolower($proses->status) == 'diproses' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                            {{ strtoupper($proses->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Detail Item Sepatu -->
            <div class="lg:col-span-2 rounded-xl bg-white shadow overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900">Daftar Item Sepatu</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Jenis Sepatu</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Layanan</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($proses->transaksi->detailTransaksi as $detail)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $detail->jenis_sepatu }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $detail->layanan->nama_layanan }}
                                @if($detail->catatan)
                                    <p class="text-xs text-gray-400 italic">Ket: {{ $detail->catatan }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-indigo-50">
                        <tr>
                            <th colspan="2" class="px-6 py-4 text-right text-sm font-bold text-gray-700">Total Bayar</th>
                            <th class="px-6 py-4 text-right text-lg font-black text-indigo-700">
                                Rp{{ number_format($proses->transaksi->total_bayar, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>