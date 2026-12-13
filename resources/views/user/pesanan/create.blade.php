<x-user-layout title="Buat Pesanan">

<div class="max-w-2xl mx-auto px-4 py-8">
    <h2 class="font-epilogue text-2xl font-bold text-white mb-6">Buat Pesanan Baru</h2>

    <div class="bg-[#0f2d52] rounded-2xl border border-white/10 p-6 shadow-xl">

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-500/10 border border-red-500/30 p-4 text-sm text-red-400">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.pesanan.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- SECTION 1: Jenis Pengiriman --}}
            <div>
                <label class="block text-sm font-semibold text-white/80 mb-3">
                    Jenis Pengiriman
                </label>
                <div class="grid grid-cols-2 gap-3">

                    {{-- Langsung --}}
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_pengiriman" value="langsung"
                               class="sr-only peer"
                               {{ old('jenis_pengiriman', 'langsung') == 'langsung' ? 'checked' : '' }}>
                        <div class="rounded-xl border-2 border-white/20 bg-white/5 p-4 text-center
                                    peer-checked:border-green-400 peer-checked:bg-green-400/10
                                    hover:border-white/40 transition-all duration-200">
                            <div class="text-3xl mb-2">🏪</div>
                            <p class="text-sm font-semibold text-white">Langsung</p>
                            <p class="text-xs text-white/50 mt-0.5">Antar sendiri ke toko</p>
                        </div>
                    </label>

                    {{-- Dijemput --}}
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_pengiriman" value="jemput"
                               class="sr-only peer"
                               {{ old('jenis_pengiriman') == 'jemput' ? 'checked' : '' }}>
                        <div class="rounded-xl border-2 border-white/20 bg-white/5 p-4 text-center
                                    peer-checked:border-green-400 peer-checked:bg-green-400/10
                                    hover:border-white/40 transition-all duration-200">
                            <div class="text-3xl mb-2">📦</div>
                            <p class="text-sm font-semibold text-white">Dijemput</p>
                            <p class="text-xs text-white/50 mt-0.5">Kurir jemput ke lokasi</p>
                        </div>
                    </label>

                </div>

                {{-- Dropdown Kecamatan --}}
                <div id="kecamatan-section"
                     class="{{ old('jenis_pengiriman') == 'jemput' ? '' : 'hidden' }} mt-4 space-y-3">

                    <div>
                        <label class="block text-sm font-semibold text-white/80 mb-1.5">
                            Pilih Kecamatan Pengiriman
                        </label>
                        <select name="kecamatan" id="kecamatan-select"
                                class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3
                                       text-white text-sm focus:outline-none focus:border-green-400
                                       focus:ring-1 focus:ring-green-400 transition">
                            <option value="" class="bg-[#0f2d52]">-- Pilih Kecamatan --</option>
                            @isset($kecamatans)
                                @foreach($kecamatans as $kec)
                                    <option value="{{ $kec->id }}"
                                            data-ongkir="{{ $kec->ongkir }}"
                                            class="bg-[#0f2d52]"
                                            {{ old('kecamatan') == $kec->id ? 'selected' : '' }}>
                                        {{ $kec->nama }} — Rp {{ number_format($kec->ongkir, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            @else
                                {{-- Dummy data kalau $kecamatans belum ada --}}
                                <option value="1" data-ongkir="5000" class="bg-[#0f2d52]">Jatiasih — Rp 5.000</option>
                                <option value="2" data-ongkir="10000" class="bg-[#0f2d52]">Rawalumbu — Rp 10.000</option>
                                <option value="3" data-ongkir="7000" class="bg-[#0f2d52]">Galaxy — Rp 7.000</option>
                                <option value="4" data-ongkir="8000" class="bg-[#0f2d52]">Pekayon — Rp 8.000</option>
                                <option value="5" data-ongkir="10000" class="bg-[#0f2d52]">Bantargebang — Rp 10.000</option>
                                <option value="6" data-ongkir="12000" class="bg-[#0f2d52]">Setu — Rp 12.000</option>
                                <option value="7" data-ongkir="15000" class="bg-[#0f2d52]">Jatimulya — Rp 15.000</option>
                            @endisset
                        </select>
                        <p class="text-xs text-white/40 mt-1.5">
                            ⚠️ Layanan jemput hanya tersedia untuk 5 daerah di atas. Di luar daerah tersebut, pilih <span class="text-white/60 font-semibold">Langsung</span> ke toko.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-white/80 mb-1.5">
                            Alamat Lengkap
                        </label>
                        <textarea name="alamat_pengiriman" rows="2"
                                  class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3
                                         text-white text-sm placeholder-white/30
                                         focus:outline-none focus:border-green-400 focus:ring-1 focus:ring-green-400 transition"
                                  placeholder="Masukkan alamat lengkap penjemputan...">{{ old('alamat_pengiriman') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-white/80 mb-1.5">
                            Jadwal Penjemputan
                        </label>
                        <input type="datetime-local" name="jadwal_pengiriman"
                               value="{{ old('jadwal_pengiriman') }}"
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3
                                      text-white text-sm focus:outline-none focus:border-green-400
                                      focus:ring-1 focus:ring-green-400 transition
                                      [color-scheme:dark]">
                    </div>

                </div>
            </div>

            {{-- DIVIDER --}}
            <div class="border-t border-white/10"></div>

            {{-- SECTION 2: Detail Sepatu --}}
            <div>
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-semibold text-white/80">
                        Detail Sepatu
                    </label>
                    <button type="button" onclick="tambahBaris()"
                            class="flex items-center gap-1.5 bg-white/10 hover:bg-white/20
                                   border border-white/20 text-white px-3 py-1.5 rounded-lg
                                   text-xs font-semibold transition">
                        + Tambah Sepatu
                    </button>
                </div>

                <div id="detail-container" class="space-y-4">
                    {{-- Baris pertama --}}
                    <div class="detail-baris bg-white/5 rounded-xl border border-white/10 p-4 relative">
                        <button type="button" onclick="hapusBaris(this)"
                                class="absolute top-3 right-3 w-6 h-6 flex items-center justify-center
                                       bg-red-500/20 hover:bg-red-500/40 text-red-400 rounded-full
                                       text-xs transition">✕</button>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                            {{-- Layanan --}}
                            <div>
                                <label class="text-xs font-semibold text-white/60 mb-1.5 block">Layanan</label>
                                <select name="detail[0][id_layanan]"
                                        class="layanan-select w-full bg-[#0a2240] border border-white/20
                                               rounded-lg px-3 py-2.5 text-white text-sm
                                               focus:outline-none focus:border-green-400 transition"
                                        onchange="hitungTotal()">
                                    <option value="" data-harga="0" class="bg-[#0a2240]">-- Pilih Layanan --</option>
                                    @foreach($layanans as $l)
                                        <option value="{{ $l->id_layanan }}"
                                                data-harga="{{ $l->harga }}"
                                                class="bg-[#0a2240]">
                                            {{ $l->nama_layanan }} — Rp {{ number_format($l->harga, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Jenis Sepatu --}}
                            <div>
                                <label class="text-xs font-semibold text-white/60 mb-1.5 block">Jenis Sepatu</label>
                                <select name="detail[0][jenis_sepatu]"
                                        class="jenis-select w-full bg-[#0a2240] border border-white/20
                                               rounded-lg px-3 py-2.5 text-white text-sm
                                               focus:outline-none focus:border-green-400 transition"
                                        onchange="hitungTotal()">
                                    <option value="" data-harga="0" class="bg-[#0a2240]">-- Pilih Jenis --</option>
                                    @isset($jenis_sepatus)
                                        @foreach($jenis_sepatus as $j)
                                            <option value="{{ $j->nama_jenis }}"
                                                    data-harga="{{ $j->harga_tambahan ?? 0 }}"
                                                    class="bg-[#0a2240]">
                                                {{ $j->nama_jenis }}
                                                @if(isset($j->harga_tambahan) && $j->harga_tambahan > 0)
                                                    +Rp {{ number_format($j->harga_tambahan, 0, ',', '.') }}
                                                @endif
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="Canvas" data-harga="5000" class="bg-[#0a2240]">Canvas +Rp 5.000</option>
                                        <option value="Leather" data-harga="10000" class="bg-[#0a2240]">Leather +Rp 10.000</option>
                                        <option value="Suede" data-harga="20000" class="bg-[#0a2240]">Suede +Rp 20.000</option>
                                        <option value="Mesh" data-harga="10000" class="bg-[#0a2240]">mesh +Rp 10.000</option>
                                    @endisset
                                </select>
                            </div>
                        </div>

                        {{-- Catatan full width --}}
                        <div>
                            <label class="text-xs font-semibold text-white/60 mb-1.5 block">Catatan</label>
                            <textarea name="detail[0][catatan]" rows="2"
                                      class="w-full bg-[#0a2240] border border-white/20 rounded-lg
                                             px-3 py-2.5 text-white text-sm placeholder-white/30
                                             focus:outline-none focus:border-green-400 transition"
                                      placeholder="Contoh: sol kanan sobek, noda di bagian depan..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DIVIDER --}}
            <div class="border-t border-white/10"></div>

            {{-- SECTION 3: Rincian Total Bayar --}}
            <div class="bg-white/5 rounded-xl border border-white/10 p-4 space-y-2.5">
                <h3 class="text-sm font-bold text-white mb-3">Rincian Pembayaran</h3>

                <div class="flex justify-between text-sm">
                    <span class="text-white/60">Harga Layanan</span>
                    <span class="text-white font-medium" id="display-harga-layanan">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-white/60">Biaya Bahan Sepatu</span>
                    <span class="text-white font-medium" id="display-harga-bahan">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-white/60">Ongkos Kirim</span>
                    <span class="text-white font-medium" id="display-ongkir">Rp 0</span>
                </div>

                <div class="border-t border-white/20 pt-2.5 flex justify-between">
                    <span class="text-white font-bold">Total Bayar</span>
                    <span class="text-green-400 font-bold text-lg" id="display-total">Rp 0</span>
                </div>
            </div>

            {{-- Hidden input total --}}
            <input type="hidden" name="total_bayar" id="input-total" value="0">
            <input type="hidden" name="ongkir" id="input-ongkir" value="0">

            {{-- SUBMIT --}}
            <button type="submit"
                    class="w-full bg-green-700 hover:bg-green-800 text-white py-3.5 rounded-xl
                           text-sm font-bold transition flex items-center justify-center gap-2">
                🛒 Buat Pesanan
            </button>

        </form>
    </div>
</div>

<script>
    let index = 1;

    // Data dari Laravel
    const layanans = @json($layanans);

    @isset($jenis_sepatu)
    const jenisSepatu = @json($jenis_sepatu);
    @else
    const jenisSepatus = [
        { nama_jenis: 'Canvas',  harga_tambahan: 0 },
        { nama_jenis: 'Leather', harga_tambahan: 15000 },
        { nama_jenis: 'Suede',   harga_tambahan: 10000 },
        { nama_jenis: 'Rubber',  harga_tambahan: 0 },
    ];
    @endisset

    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    // Hitung Total Real-time
    function hitungTotal() {
        let totalLayanan = 0;
        let totalBahan   = 0;

        // Loop semua baris detail
        document.querySelectorAll('.detail-baris').forEach(baris => {
            const layananSelect = baris.querySelector('.layanan-select');
            const jenisSelect   = baris.querySelector('.jenis-select');

            if (layananSelect) {
                const selectedLayanan = layananSelect.options[layananSelect.selectedIndex];
                totalLayanan += parseInt(selectedLayanan.dataset.harga || 0);
            }
            if (jenisSelect) {
                const selectedJenis = jenisSelect.options[jenisSelect.selectedIndex];
                totalBahan += parseInt(selectedJenis.dataset.harga || 0);
            }
        });

        // Ongkir dari kecamatan
        let ongkir = 0;
        const kecSelect = document.getElementById('kecamatan-select');
        if (kecSelect && kecSelect.value) {
            const selectedKec = kecSelect.options[kecSelect.selectedIndex];
            ongkir = parseInt(selectedKec.dataset.ongkir || 0);
        }

        const total = totalLayanan + totalBahan + ongkir;

        // Update tampilan
        document.getElementById('display-harga-layanan').textContent = formatRupiah(totalLayanan);
        document.getElementById('display-harga-bahan').textContent   = formatRupiah(totalBahan);
        document.getElementById('display-ongkir').textContent        = formatRupiah(ongkir);
        document.getElementById('display-total').textContent         = formatRupiah(total);

        // Update hidden input
        document.getElementById('input-total').value  = total;
        document.getElementById('input-ongkir').value = ongkir;
    }

    // Toggle kecamatan section
    document.querySelectorAll('input[name="jenis_pengiriman"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const section = document.getElementById('kecamatan-section');
            if (this.value === 'jemput') {
                section.classList.remove('hidden');
            } else {
                section.classList.add('hidden');
                // Reset ongkir kalau langsung
                document.getElementById('kecamatan-select').value = '';
                hitungTotal();
            }
        });
    });

    // Listener kecamatan
    document.getElementById('kecamatan-select')?.addEventListener('change', hitungTotal);

    // Generate options HTML
    function getLayananOptions() {
        let opts = '<option value="" data-harga="0" class="bg-[#0a2240]">-- Pilih Layanan --</option>';
        layanans.forEach(l => {
            opts += `<option value="${l.id_layanan}" data-harga="${l.harga}" class="bg-[#0a2240]">
                ${l.nama_layanan} — Rp ${parseInt(l.harga).toLocaleString('id-ID')}
            </option>`;
        });
        return opts;
    }

    function getJenisOptions() {
        let opts = '<option value="" data-harga="0" class="bg-[#0a2240]">-- Pilih Jenis --</option>';
        jenisSepatus.forEach(j => {
            const harga = j.harga_tambahan || 0;
            const label = harga > 0 ? ` +Rp ${parseInt(harga).toLocaleString('id-ID')}` : '';
            opts += `<option value="${j.nama_jenis}" data-harga="${harga}" class="bg-[#0a2240]">
                ${j.nama_jenis}${label}
            </option>`;
        });
        return opts;
    }

    // Tambah baris sepatu
    function tambahBaris() {
        const container = document.getElementById('detail-container');
        const div = document.createElement('div');
        div.className = 'detail-baris bg-white/5 rounded-xl border border-white/10 p-4 relative';
        div.innerHTML = `
            <button type="button" onclick="hapusBaris(this)"
                    class="absolute top-3 right-3 w-6 h-6 flex items-center justify-center
                           bg-red-500/20 hover:bg-red-500/40 text-red-400 rounded-full text-xs transition">✕</button>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                <div>
                    <label class="text-xs font-semibold text-white/60 mb-1.5 block">Layanan</label>
                    <select name="detail[${index}][id_layanan]"
                            class="layanan-select w-full bg-[#0a2240] border border-white/20
                                   rounded-lg px-3 py-2.5 text-white text-sm
                                   focus:outline-none focus:border-green-400 transition"
                            onchange="hitungTotal()">
                        ${getLayananOptions()}
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-white/60 mb-1.5 block">Jenis Sepatu</label>
                    <select name="detail[${index}][jenis_sepatu]"
                            class="jenis-select w-full bg-[#0a2240] border border-white/20
                                   rounded-lg px-3 py-2.5 text-white text-sm
                                   focus:outline-none focus:border-green-400 transition"
                            onchange="hitungTotal()">
                        ${getJenisOptions()}
                    </select>
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-white/60 mb-1.5 block">Catatan</label>
                <textarea name="detail[${index}][catatan]" rows="2"
                          class="w-full bg-[#0a2240] border border-white/20 rounded-lg
                                 px-3 py-2.5 text-white text-sm placeholder-white/30
                                 focus:outline-none focus:border-green-400 transition"
                          placeholder="Contoh: sol kanan sobek, noda di bagian depan..."></textarea>
            </div>
        `;
        container.appendChild(div);
        index++;
        hitungTotal();
    }

    // Hapus baris
    function hapusBaris(btn) {
        const baris = btn.closest('.detail-baris');
        const container = document.getElementById('detail-container');
        if (container.querySelectorAll('.detail-baris').length > 1) {
            baris.remove();
            hitungTotal();
        } else {
            alert('Minimal harus ada 1 detail sepatu!');
        }
    }

    // Inisialisasi hitung saat halaman load
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>

</x-user-layout>