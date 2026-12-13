<x-admin-layout header="Laporan">

    <div class="space-y-6">

        {{-- Filter Bulan & Tahun (dan Tombol Cetak) --}}
        <div class="rounded-xl bg-white p-6 shadow flex flex-col md:flex-row justify-between items-end gap-4">
            
            {{-- FORM FILTER --}}
            <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                    <select name="bulan" class="rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                    <select name="tahun" class="rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="rounded-md border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Semua</option>
                        <option value="aktif"      {{ request('status') == 'aktif'      ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai"    {{ request('status') == 'selesai'    ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                
                <button type="submit"
                        class="rounded-md bg-[#0f2d52] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                    Filter
                </button>
            </form>

            {{-- TOMBOL CETAK PDF (Pakai Link GET biar aman dari Nested Form) --}}
            <a href="{{ route('laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                class="inline-flex items-center gap-2 rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition">
            📄 Export PDF
            </a>

        </div>

        {{-- 1. RINGKASAN KEUANGAN --}}
        <div>
            <h2 class="text-base font-semibold text-gray-700 mb-3">Ringkasan Keuangan</h2>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-2xl">💰</div>
                    <div>
                        <p class="text-xs text-gray-500">Total Pendapatan</p>
                        <p class="text-xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        @php $selisih = $totalPendapatan - $totalPendapatanBulanLalu; @endphp
                        <p class="text-xs {{ $selisih >= 0 ? 'text-green-600' : 'text-red-500' }}">
                            {{ $selisih >= 0 ? '▲' : '▼' }} Rp {{ number_format(abs($selisih), 0, ',', '.') }} vs bulan lalu
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-2xl">🧾</div>
                    <div>
                        <p class="text-xs text-gray-500">Total Transaksi</p>
                        <p class="text-xl font-bold text-gray-800">{{ $totalTransaksi }}</p>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-2xl">✅</div>
                    <div>
                        <p class="text-xs text-gray-500">Lunas</p>
                        <p class="text-xl font-bold text-gray-800">{{ $transaksiLunas }}</p>
                    </div>
                </div>

                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-2xl">⏳</div>
                    <div>
                        <p class="text-xs text-gray-500">Belum Bayar</p>
                        <p class="text-xl font-bold text-gray-800">{{ $transaksiBelumBayar }}</p>
                    </div>
                </div>

            </div>
        </div>

        {{-- 2. TRANSAKSI BULAN INI --}}
        <div>
            <h2 class="text-base font-semibold text-gray-700 mb-3">
                Transaksi Bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
            </h2>
            <div class="overflow-hidden rounded-xl bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Pelanggan</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Total</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Pembayaran</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($transaksis as $t)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($t->tgl_transaksi)->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-gray-700">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($t->status_pembayaran === 'Lunas')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Lunas</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Belum Bayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($t->status == 'selesai')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Selesai</span>
                                @elseif($t->status == 'dibatalkan')
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Dibatalkan</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Aktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">Belum ada transaksi bulan ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($transaksis->hasPages())
                    <div class="border-t border-gray-100 px-6 py-4">
                        {{ $transaksis->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>

        {{-- 5. PROSES PENGERJAAN (Revisi: Cuma Sisa 2 Status) --}}
        <div>
            <h2 class="text-base font-semibold text-gray-700 mb-3">Status Proses Pengerjaan</h2>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- KARTU 1: DIPROSES --}}
                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4 border-l-4 border-yellow-400">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-yellow-100 text-3xl">
                        ⏳
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Sepatu Sedang Diproses</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-2xl font-bold text-gray-800">{{ $prosesDiproses ?? 0 }}</p>
                            <span class="text-xs text-gray-400">Pasang</span>
                        </div>
                    </div>
                </div>

                {{-- KARTU 2: SELESAI --}}
                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4 border-l-4 border-green-500">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-3xl">
                        ✅
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Selesai Bulan Ini</p>
                        <div class="flex items-baseline gap-2">
                            <p class="text-2xl font-bold text-gray-800">{{ $prosesSelesai ?? 0 }}</p>
                            <span class="text-xs text-gray-400">Pasang</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

                <div class="rounded-xl bg-white p-6 shadow flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-2xl">✅</div>
                    <div>
                        <p class="text-xs text-gray-500">Selesai Bulan Ini</p>
                        <p class="text-xl font-bold text-gray-800">{{ $prosesSelesai }}</p>
                    </div>
                </div>

            </div>
        </div>

    </div>

</x-admin-layout>