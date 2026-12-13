<x-admin-layout header="Dashboard Admin ShoeCare">

    <div class="space-y-6">

        {{-- CARD STATISTIK --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 text-xl">🧾</div>
                <div>
                    <p class="text-sm text-gray-500">Total Transaksi</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalTransaksi }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-600 text-xl">👤</div>
                <div>
                    <p class="text-sm text-gray-500">Total Pelanggan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalPelanggan }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 text-yellow-600 text-xl">👟</div>
                <div>
                    <p class="text-sm text-gray-500">Total Layanan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalLayanan }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-500 text-xl">💰</div>
                <div>
                    <p class="text-sm text-gray-500">Pendapatan</p>
                    <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

            {{-- TABEL TRANSAKSI TERBARU --}}
            <div class="lg:col-span-2 rounded-xl bg-white shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Transaksi Terbaru</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-gray-600 font-semibold">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-gray-600 font-semibold">Total</th>
                            <th class="px-6 py-3 text-left text-gray-600 font-semibold">Status</th>
                            <th class="px-6 py-3 text-left text-gray-600 font-semibold">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transaksiTerbaru as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td class="px-6 py-3 text-gray-700">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-3">
                                @if($t->status_pembayaran == 'Lunas')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Lunas</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-500">{{ $t->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- STATUS PEMBAYARAN --}}
            <div class="rounded-xl bg-white shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-700">Status Pembayaran</h3>
                </div>
                <div class="p-6 space-y-4">
                    @php
                        $statusList = [
                            'Belum Bayar' => ['label' => 'Belum Bayar', 'color' => 'bg-red-400'],
                            'Lunas'       => ['label' => 'Lunas',       'color' => 'bg-green-400'],
                        ];
                        $total = $statusPembayaran->sum() ?: 1;
                    @endphp

                    @foreach($statusList as $key => $val)
                    @php $jumlah = $statusPembayaran[$key] ?? 0; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $val['label'] }}</span>
                            <span class="font-semibold text-gray-800">{{ $jumlah }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $val['color'] }} h-2 rounded-full transition-all"
                                 style="width: {{ ($jumlah / $total) * 100 }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

</x-admin-layout>