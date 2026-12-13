<x-admin-layout header="Tambah Transaksi">

    <div class="max-w-4xl mx-auto">
        <div class="rounded-xl bg-white p-8 shadow">

            @if($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Pelanggan --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
                    <select name="id_pelanggan"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggans as $p)
                            <option value="{{ $p->id_pelanggan }}" {{ old('id_pelanggan') == $p->id_pelanggan ? 'selected' : '' }}>
                                {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tgl_transaksi"
                           value="{{ old('tgl_transaksi', date('Y-m-d')) }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    @error('tgl_transaksi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Status Pembayaran --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="Belum Bayar" {{ old('status_pembayaran') == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>

                {{-- Detail Transaksi --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-medium text-gray-700">Detail Sepatu</label>
                        <button type="button" onclick="tambahBaris()"
                                class="rounded bg-[#0f2d52] px-3 py-1 text-xs font-semibold text-white hover:bg-blue-800 transition">
                            + Tambah Sepatu
                        </button>
                    </div>

                    <div id="detail-container" class="space-y-3">
                        <div class="detail-baris grid grid-cols-3 gap-3 p-4 border border-gray-200 rounded-lg relative">
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Layanan</label>
                                <select name="detail[0][id_layanan]"
                                        class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="">-- Pilih --</option>
                                    @foreach($layanans as $l)
                                        <option value="{{ $l->id_layanan }}" data-harga="{{ $l->harga }}">
                                            {{ $l->nama_layanan }} - Rp {{ number_format($l->harga, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 mb-1 block">Jenis Sepatu</label>
                                <input type="text" name="detail[0][id_jenis]"
                                       class="w-full rounded-md border-gray-300 shadow-sm text-sm"
                                       placeholder="Contoh: Sneakers, Boots...">
                            </div>
                            <div class="relative">
                                <label class="text-xs text-gray-500 mb-1 block">Catatan Tambahan</label>
                                <input type="text" name="detail[0][catatan]"
                                       class="w-full rounded-md border-gray-300 shadow-sm text-sm"
                                       placeholder="Contoh: Bagian sol kotor...">
                                <button type="button" onclick="this.closest('.detail-baris').remove()"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center hover:bg-red-600">
                                    ✕
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-md bg-[#0f2d52] px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                        Simpan Transaksi
                    </button>
                    <a href="{{ route('transaksi.index') }}"
                       class="rounded-md bg-gray-100 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let index = 1;
        const layanans = @json($layanans);

        function tambahBaris() {
            const container = document.getElementById('detail-container');

            const layananOptions = layanans.map(l =>
                `<option value="${l.id_layanan}" data-harga="${l.harga}">
                    ${l.nama_layanan} - Rp ${Number(l.harga).toLocaleString('id-ID')}
                </option>`
            ).join('');

            const div = document.createElement('div');
            div.className = 'detail-baris grid grid-cols-3 gap-3 p-4 border border-gray-200 rounded-lg relative';
            div.innerHTML = `
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Layanan</label>
                    <select name="detail[${index}][id_layanan]"
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">-- Pilih --</option>
                        ${layananOptions}
                    </select>
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Jenis Sepatu</label>
                    <input type="text" name="detail[${index}][id_jenis]"
                           class="w-full rounded-md border-gray-300 shadow-sm text-sm"
                           placeholder="Contoh: Sneakers, Boots...">
                </div>
                <div class="relative">
                    <label class="text-xs text-gray-500 mb-1 block">Catatan Tambahan</label>
                    <input type="text" name="detail[${index}][catatan]"
                           class="w-full rounded-md border-gray-300 shadow-sm text-sm"
                           placeholder="Contoh: Bagian sol kotor...">
                    <button type="button" onclick="this.closest('.detail-baris').remove()"
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center hover:bg-red-600">
                        ✕
                    </button>
                </div>
            `;
            container.appendChild(div);
            index++;
        }
    </script>

</x-admin-layout>