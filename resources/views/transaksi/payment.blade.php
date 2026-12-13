<x-admin-layout header="Pembayaran Transaksi">

    <div class="max-w-lg mx-auto space-y-6">

        <div class="rounded-xl bg-white p-6 shadow">
            <h3 class="font-semibold text-gray-700 mb-4">Ringkasan Transaksi</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Pelanggan</span>
                    <span class="font-medium">{{ $transaksi->pelanggan->nama ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">ID Transaksi</span>
                    <span class="font-medium">#{{ $transaksi->id_transaksi }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total</span>
                    <span class="font-bold text-lg text-[#0f2d52]">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Tombol Bayar via Midtrans --}}
        <button id="pay-button"
                class="w-full bg-[#0f2d52] text-white py-3 rounded-lg font-semibold hover:bg-blue-800 transition flex items-center justify-center gap-2">
            💳 Bayar via Midtrans
        </button>

        {{-- Tombol Tandai Lunas Manual --}}
        <form action="{{ route('transaksi.lunas', $transaksi->id_transaksi) }}" method="POST"
              onsubmit="return confirm('Tandai transaksi ini sebagai lunas?')">
            @csrf
            <button type="submit"
                    class="w-full bg-green-500 text-white py-3 rounded-lg font-semibold hover:bg-green-600 transition flex items-center justify-center gap-2">
                ✅ Tandai Lunas Manual (Tunai)
            </button>
        </form>

        <a href="{{ route('transaksi.index') }}"
           class="block text-center text-sm text-gray-500 hover:text-gray-700 transition">
            ← Kembali
        </a>

    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    window.location.href = '{{ route("transaksi.index") }}';
                },
                onPending: function(result) {
                    window.location.href = '{{ route("transaksi.index") }}';
                },
                onError: function(result) {
                    alert('Pembayaran gagal!');
                }
            });
        });
    </script>

</x-admin-layout>