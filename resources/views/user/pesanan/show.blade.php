<x-user-layout title="Detail Pesanan">

    <div class="max-w-2xl mx-auto px-4 py-8 space-y-6">

        {{-- Header --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('user.pesanan.index') }}"
               class="flex items-center justify-center w-8 h-8 rounded-lg bg-surface-container border border-outline/20 text-on-surface-variant hover:text-white transition">
                ←
            </a>
            <h2 class="font-epilogue text-xl font-bold text-white">Detail Pesanan #{{ $transaksi->id_transaksi }}</h2>
        </div>

        {{-- Info Pesanan --}}
        <div class="bg-surface-container rounded-2xl border border-outline/20 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-epilogue font-bold text-white">Informasi Pesanan</h3>
                @if($transaksi->status == 'selesai')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/30">Selesai</span>
                @elseif($transaksi->status == 'dibatalkan')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400 border border-red-500/30">Dibatalkan</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-secondary/20 text-secondary-container border border-secondary/30">Aktif</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Tanggal</p>
                    <p class="font-semibold text-white">{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d M Y') }}</p>
                </div>
                <div class="bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Total Harga</p>
                    <p class="font-semibold text-secondary-container">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
                </div>
                <div class="bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Pembayaran</p>
                    @if($transaksi->status_pembayaran === 'Lunas')
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-400 border border-green-500/30">Lunas</span>
                    @else
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-400 border border-red-500/30">Belum Bayar</span>
                    @endif
                </div>
                <div class="bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Pengiriman</p>
                    <p class="font-semibold text-white">{{ ucfirst($transaksi->jenis_pengiriman) }}</p>
                </div>
                @if($transaksi->alamat_pengiriman)
                <div class="col-span-2 bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Alamat</p>
                    <p class="font-semibold text-white">{{ $transaksi->alamat_pengiriman }}</p>
                </div>
                @endif
                @if($transaksi->jadwal_pengiriman)
                <div class="col-span-2 bg-surface rounded-xl p-4 border border-outline/10">
                    <p class="text-on-surface-variant text-xs mb-1">Jadwal</p>
                    <p class="font-semibold text-white">{{ \Carbon\Carbon::parse($transaksi->jadwal_pengiriman)->format('d M Y H:i') }}</p>
                </div>
                @endif
                @if($transaksi->alasan_batal)
                <div class="col-span-2 bg-red-500/10 rounded-xl p-4 border border-red-500/20">
                    <p class="text-red-400 text-xs mb-1">Alasan Pembatalan</p>
                    <p class="font-semibold text-red-300">{{ $transaksi->alasan_batal }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Status Proses --}}
        @if($transaksi->proses)
        <div class="bg-surface-container rounded-2xl border border-outline/20 p-6">
            <h3 class="font-epilogue font-bold text-white mb-6">Status Pengerjaan</h3>
            @php
                $steps = ['Diproses', 'Selesai'];
                $current = array_search($transaksi->proses->status, $steps);
                if ($current === false) $current = 0;
            @endphp
            <div class="flex items-center">
                @foreach($steps as $i => $step)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold border-2 transition
                        {{ $i <= $current
                            ? 'bg-secondary border-secondary-container text-white'
                            : 'bg-surface border-outline/30 text-on-surface-variant' }}">
                        {{ $i + 1 }}
                    </div>
                    <p class="text-xs mt-2 text-center font-medium
                        {{ $i <= $current ? 'text-secondary-container' : 'text-on-surface-variant' }}">
                        {{ $step }}
                    </p>
                </div>
                @if($i < count($steps) - 1)
                <div class="flex-1 h-0.5 mb-5 {{ $i < $current ? 'bg-secondary-container' : 'bg-outline/30' }}"></div>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- Detail Sepatu --}}
        <div class="bg-surface-container rounded-2xl border border-outline/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-outline/20">
                <h3 class="font-epilogue font-bold text-white">Detail Sepatu</h3>
            </div>
            @foreach($transaksi->detailTransaksi as $detail)
            <div class="px-6 py-4 border-b border-outline/10 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-white text-sm">{{ $detail->layanan->nama_layanan ?? '-' }}</p>
                    <p class="text-on-surface-variant text-xs mt-0.5">
                        {{ $detail->jenis_sepatu }}
                        {{ $detail->catatan ? '• '.$detail->catatan : '' }}
                    </p>
                </div>
                <p class="font-bold text-secondary-container text-sm">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
            </div>
            @endforeach
        </div>

        {{-- RATING --}}
@if($transaksi->status == 'Selesai')
    <div class="bg-surface-container rounded-2xl border border-outline/20 p-6">
        <h3 class="font-epilogue font-bold text-white mb-4">Rating Layanan</h3>

        @if($transaksi->rating)
            {{-- Sudah dirating --}}
            <div class="text-center py-4">
                <p class="text-on-surface-variant text-sm mb-3">Rating Anda</p>
                <div class="flex items-center justify-center gap-1 mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="text-3xl {{ $i <= $transaksi->rating->bintang ? 'text-yellow-400' : 'text-outline/30' }}">★</span>
                    @endfor
                </div>
                <p class="text-secondary-container text-sm font-semibold">{{ $transaksi->rating->bintang }}/5 Bintang</p>
            </div>
        @else
            {{-- Belum dirating --}}
            <p class="text-on-surface-variant text-sm mb-4">Bagaimana layanan kami? Berikan rating untuk pesanan ini.</p>

            <form action="{{ route('user.pesanan.rating', $transaksi->id_transaksi) }}" method="POST">
                @csrf

                {{-- Star Rating Input --}}
                <div class="flex items-center justify-center gap-2 mb-5" id="star-container">
                    @for($i = 5; $i >= 1; $i--)
                    <input type="radio" name="bintang" id="star{{ $i }}" value="{{ $i }}"
                           class="sr-only peer/star{{ $i }}"
                           {{ old('bintang') == $i ? 'checked' : '' }}>
                    @endfor

                    @for($i = 5; $i >= 1; $i--)
                    <label for="star{{ $i }}"
                           class="star-label text-4xl cursor-pointer text-outline/30
                                  hover:text-yellow-400 transition-all duration-150"
                           data-value="{{ $i }}">
                        ★
                    </label>
                    @endfor
                </div>

                <p class="text-center text-on-surface-variant text-xs mb-4" id="rating-text">Pilih bintang di atas</p>

                @error('bintang')
                    <p class="text-center text-red-400 text-xs mb-3">{{ $message }}</p>
                @enderror

                <button type="submit" id="submit-rating"
                        class="w-full bg-secondary text-white py-3 rounded-xl text-sm font-semibold
                               hover:bg-secondary/90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    ⭐ Kirim Rating
                </button>
            </form>

            <script>
                const labels = ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Bagus', 'Sangat Bagus!'];
                const stars  = document.querySelectorAll('.star-label');
                const ratingText = document.getElementById('rating-text');
                let selectedRating = 0;

                // Reverse karena HTML dibalik
                const starsArray = Array.from(stars).reverse();

                starsArray.forEach((star, index) => {
                    const value = index + 1;

                    star.addEventListener('mouseover', () => {
                        starsArray.forEach((s, i) => {
                            s.style.color = i < value ? '#facc15' : '';
                            s.style.color = i < value ? '#facc15' : 'rgba(118,119,125,0.3)';
                        });
                        ratingText.textContent = labels[value];
                    });

                    star.addEventListener('mouseout', () => {
                        starsArray.forEach((s, i) => {
                            s.style.color = i < selectedRating ? '#facc15' : 'rgba(118,119,125,0.3)';
                        });
                        ratingText.textContent = selectedRating ? labels[selectedRating] : 'Pilih bintang di atas';
                    });

                    star.addEventListener('click', () => {
                        selectedRating = value;
                        starsArray.forEach((s, i) => {
                            s.style.color = i < selectedRating ? '#facc15' : 'rgba(118,119,125,0.3)';
                        });
                        ratingText.textContent = labels[selectedRating];
                    });
                });
            </script>
        @endif
    </div>
@endif

        {{-- Tombol Aksi --}}
        <div class="flex gap-3">
            @if($transaksi->status == 'aktif' && $transaksi->status_pembayaran == 'Belum Bayar')
            <a href="{{ route('user.pesanan.bayar', $transaksi->id_transaksi) }}"
               class="flex-1 bg-secondary text-white py-3 rounded-xl text-sm font-semibold hover:bg-secondary/90 transition text-center flex items-center justify-center gap-2">
                💳 Bayar Sekarang
            </a>
            @endif
            @if($transaksi->status == 'aktif')
            <button onclick="showBatalModal({{ $transaksi->id_transaksi }})"
                    class="flex-1 bg-red-500/20 text-red-400 border border-red-500/30 py-3 rounded-xl text-sm font-semibold hover:bg-red-500/30 transition">
                Batalkan
            </button>
            @endif
            <a href="{{ route('user.pesanan.index') }}"
               class="bg-surface-container border border-outline/20 text-on-surface-variant px-5 py-3 rounded-xl text-sm font-semibold hover:text-white transition">
                ← Kembali
            </a>
        </div>

    </div>

    {{-- Modal Batal --}}
    <div id="modal-batal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center px-4">
        <div class="bg-surface-container rounded-2xl border border-outline/20 p-6 w-full max-w-md">
            <h3 class="font-epilogue font-bold text-white mb-2">Batalkan Pesanan</h3>
            <p class="text-on-surface-variant text-sm mb-4">Masukkan alasan pembatalan.</p>
            <form id="form-batal" method="POST">
                @csrf
                <textarea name="alasan_batal" rows="3" required
                          class="w-full bg-surface border border-outline/50 rounded-xl px-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container transition mb-4"
                          placeholder="Contoh: Salah pilih layanan..."></textarea>
                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 bg-red-500 py-2.5 rounded-xl text-sm font-semibold text-white hover:bg-red-600 transition">
                        Batalkan Pesanan
                    </button>
                    <button type="button" onclick="hideBatalModal()"
                            class="flex-1 bg-surface border border-outline/30 py-2.5 rounded-xl text-sm font-semibold text-on-surface-variant hover:text-white transition">
                        Kembali
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showBatalModal(id) {
            document.getElementById('form-batal').action = `/user/pesanan/${id}/batal`;
            document.getElementById('modal-batal').classList.remove('hidden');
        }
        function hideBatalModal() {
            document.getElementById('modal-batal').classList.add('hidden');
        }
    </script>

</x-user-layout>