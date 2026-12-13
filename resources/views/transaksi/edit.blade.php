<x-admin-layout header="Edit Transaksi">

    <div class="max-w-2xl mx-auto">
        <div class="rounded-xl bg-white p-8 shadow space-y-6">

            <div class="rounded-lg bg-gray-50 p-4 text-sm text-gray-600 space-y-1">
                <p><span class="font-medium">Pelanggan:</span> {{ $transaksi->pelanggan->nama ?? '-' }}</p>
                <p><span class="font-medium">Tanggal:</span> {{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d M Y') }}</p>
                <p><span class="font-medium">Total:</span> Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
            </div>

            <form action="{{ route('transaksi.update', $transaksi) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Status Pembayaran --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="Belum Bayar" {{ $transaksi->status_pembayaran == 'Belum Bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="Lunas" {{ $transaksi->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>

                {{-- Status Transaksi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Transaksi</label>
                    <select name="status" id="status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                            onchange="toggleAlasan()">
                        <option value="aktif"      {{ $transaksi->status == 'aktif'      ? 'selected' : '' }}>Aktif</option>
                        <option value="selesai"    {{ $transaksi->status == 'selesai'    ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $transaksi->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                {{-- Alasan Batal --}}
                <div id="alasan-batal-section" class="{{ $transaksi->status == 'dibatalkan' ? '' : 'hidden' }}">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                    <textarea name="alasan_batal" rows="3"
                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                              placeholder="Masukkan alasan pembatalan...">{{ $transaksi->alasan_batal }}</textarea>
                    @error('alasan_batal')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-md bg-[#0f2d52] px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                        Perbarui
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
        function toggleAlasan() {
            const status = document.getElementById('status').value;
            const alasanSection = document.getElementById('alasan-batal-section');
            if (status === 'dibatalkan') {
                alasanSection.classList.remove('hidden');
            } else {
                alasanSection.classList.add('hidden');
            }
        }
    </script>

</x-admin-layout>