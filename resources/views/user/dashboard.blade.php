<x-user-layout title="Dashboard">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="mb-8">
            <h2 class="font-epilogue text-2xl font-bold text-white">Halo, {{ $pelanggan->nama }}! 👋</h2>
            <p class="text-on-surface-variant text-sm mt-1">Selamat datang kembali di ShoeCare.</p>
        </div>

        {{-- Statistik --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 mb-8">
            <div class="bg-surface-container rounded-2xl p-5 border border-outline/20 text-center">
                <p class="font-epilogue text-3xl font-bold text-white">{{ $totalPesanan }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Total Pesanan</p>
            </div>
            <div class="bg-surface-container rounded-2xl p-5 border border-outline/20 text-center">
                <p class="font-epilogue text-3xl font-bold text-secondary-container">{{ $pesananAktif }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Sedang Aktif</p>
            </div>
            <div class="bg-surface-container rounded-2xl p-5 border border-outline/20 text-center">
                <p class="font-epilogue text-3xl font-bold text-green-400">{{ $pesananSelesai }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Selesai</p>
            </div>
            <div class="bg-surface-container rounded-2xl p-5 border border-outline/20 text-center">
                <p class="font-epilogue text-3xl font-bold text-red-400">{{ $pesananDibatal }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Dibatalkan</p>
            </div>
        </div>

        {{-- Aksi Cepat --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <a href="{{ route('user.pesanan.create') }}"
               class="bg-secondary rounded-2xl p-5 flex items-center gap-4 hover:bg-secondary/90 transition group">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-white">add_shopping_cart</span>
                </div>
                <div>
                    <p class="font-semibold text-white text-sm">Buat Pesanan</p>
                    <p class="text-white/70 text-xs">Pesan layanan baru</p>
                </div>
            </a>
            <a href="{{ route('user.pesanan.index') }}"
               class="bg-surface-container rounded-2xl p-5 flex items-center gap-4 border border-outline/20 hover:border-secondary/40 transition">
                <div class="w-10 h-10 rounded-xl bg-secondary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary-container">receipt_long</span>
                </div>
                <div>
                    <p class="font-semibold text-white text-sm">Riwayat Pesanan</p>
                    <p class="text-on-surface-variant text-xs">Lihat semua pesanan</p>
                </div>
            </a>
            <a href="{{ route('user.beranda') }}#layanan"
               class="bg-surface-container rounded-2xl p-5 flex items-center gap-4 border border-outline/20 hover:border-secondary/40 transition">
                <div class="w-10 h-10 rounded-xl bg-secondary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-secondary-container">cleaning_services</span>
                </div>
                <div>
                    <p class="font-semibold text-white text-sm">Daftar Layanan</p>
                    <p class="text-on-surface-variant text-xs">Lihat semua layanan</p>
                </div>
            </a>
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="bg-surface-container rounded-2xl border border-outline/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-outline/20 flex items-center justify-between">
                <h3 class="font-epilogue font-bold text-white">Pesanan Terbaru</h3>
                <a href="{{ route('user.pesanan.index') }}" class="text-sm text-secondary-container hover:underline flex items-center gap-1">
                    Lihat Semua
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            @forelse($transaksis->take(5) as $t)
            <div class="px-6 py-4 border-b border-outline/10 flex items-center justify-between hover:bg-surface-container-high/50 transition">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-secondary/20 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-secondary-container text-[20px]">styler</span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">#{{ $t->id_transaksi }} — {{ \Carbon\Carbon::parse($t->tgl_transaksi)->format('d M Y') }}</p>
                        <p class="text-xs text-on-surface-variant mt-0.5">
                            {{ $t->detailTransaksi->count() }} layanan •
                            Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if($t->status == 'selesai')
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/30">Selesai</span>
                    @elseif($t->status == 'dibatalkan')
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400 border border-red-500/30">Dibatalkan</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-secondary/20 text-secondary-container border border-secondary/30">Aktif</span>
                    @endif
                    <a href="{{ route('user.pesanan.show', $t->id_transaksi) }}"
                       class="text-xs text-secondary-container hover:underline">Detail</a>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <span class="material-symbols-outlined text-4xl text-outline mb-3 block">inventory_2</span>
                <p class="text-on-surface-variant text-sm mb-4">Belum ada pesanan.</p>
                <a href="{{ route('user.pesanan.create') }}"
                   class="inline-flex items-center gap-2 bg-secondary text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-secondary/90 transition">
                    Buat Pesanan Pertama
                </a>
            </div>
            @endforelse
        </div>

    </div>

</x-user-layout>