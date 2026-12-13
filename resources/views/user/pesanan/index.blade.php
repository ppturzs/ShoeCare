<x-user-layout title="Riwayat Pesanan">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="font-epilogue text-2xl font-bold text-white">Lacak & Riwayat Pesanan</h2>
                <p class="text-sm text-on-surface-variant mt-1">Pantau status pengerjaan sepatu kamu di sini.</p>
            </div>
            {{-- Tombol Buat Pesanan pindah ke sini --}}
            <a href="{{ route('user.pesanan.create') }}" 
               class="bg-secondary hover:bg-secondary/90 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                Pesanan Baru
            </a>
        </div>

        <div class="bg-surface-container border border-outline/20 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-outline/10 text-sm">
                    <thead class="bg-surface-container-high/50">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-on-surface-variant">ID Pesanan</th>
                            <th class="px-6 py-4 text-left font-semibold text-on-surface-variant">Tanggal</th>
                            <th class="px-6 py-4 text-left font-semibold text-on-surface-variant">Layanan (Total)</th>
                            <th class="px-6 py-4 text-center font-semibold text-on-surface-variant">Status Laundry</th>
                            <th class="px-6 py-4 text-center font-semibold text-on-surface-variant">Pembayaran</th>
                            <th class="px-6 py-4 text-right font-semibold text-on-surface-variant">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline/10">
                        @forelse($transaksis as $t)
                        <tr class="hover:bg-surface-container-high/30 transition">
                            
                            {{-- ID --}}
                            <td class="px-6 py-4 font-medium text-white">
                                #TRX-{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            
                            {{-- Tanggal --}}
                            <td class="px-6 py-4 text-on-surface-variant">
                                {{ \Carbon\Carbon::parse($t->tgl_transaksi)->format('d M Y') }}
                            </td>
                            
                            {{-- Layanan & Harga --}}
                            <td class="px-6 py-4">
                                <div class="font-bold text-secondary-container">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">
                                    {{ $t->detailTransaksi->count() }} pasang sepatu
                                </div>
                            </td>

                            {{-- Status Laundry --}}
                            <td class="px-6 py-4 text-center">
                                @if($t->status == 'Selesai')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/30">
                                        ✅ Selesai
                                    </span>
                                    {{-- Tambahkan di dalam card setelah badge status --}}
@if($t->status == 'Selesai')
    @if($t->rating)
        <span class="text-xs text-yellow-400">
            @for($i = 1; $i <= 5; $i++)
                {{ $i <= $t->rating->bintang ? '★' : '☆' }}
            @endfor
        </span>
    @else
        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
            Belum Dirating
        </span>
    @endif
@endif
                                @elseif($t->status == 'Diproses')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-500/20 text-yellow-400 border border-yellow-500/30">
                                        ⏳ Diproses
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400 border border-red-500/30">
                                        ❌ Dibatalkan
                                    </span>
                                @endif
                            </td>

                            {{-- Status Pembayaran --}}
                            <td class="px-6 py-4 text-center">
                                @if($t->status_pembayaran == 'Lunas')
                                    <span class="inline-flex items-center gap-1 text-sm font-bold text-green-400">
                                        <span class="material-symbols-outlined text-[18px]">verified</span> Lunas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-sm font-bold text-red-400">
                                        <span class="material-symbols-outlined text-[18px]">warning</span> Belum Bayar
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('user.pesanan.show', $t->id_transaksi) }}" 
                                       class="text-sm font-semibold text-blue-400 hover:text-blue-300 bg-blue-500/10 px-3 py-1.5 rounded-lg transition">
                                        Detail
                                    </a>
                                    
                                    {{-- TOMBOL BAYAR SEKARANG --}}
                                    @if($t->status_pembayaran == 'Belum Bayar' && $t->status != 'dibatalkan')
                                        <a href="{{ route('user.pesanan.bayar', $t->id_transaksi) }}" 
   class="text-sm font-semibold text-white bg-green-600 hover:bg-green-700 px-3 py-1.5 rounded-lg transition shadow-md flex items-center gap-1">
    <span class="material-symbols-outlined text-[16px]">payments</span> Bayar
</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-outline">
                                    <span class="material-symbols-outlined text-4xl mb-2">inbox</span>
                                    <p class="text-sm">Kamu belum memiliki riwayat pesanan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($transaksis->hasPages())
                <div class="px-6 py-4 border-t border-outline/20">
                    {{ $transaksis->links() }}
                </div>
            @endif
        </div>

    </div>

</x-user-layout>