<x-user-layout title="Pembayaran">

    <div class="max-w-lg mx-auto px-4 py-8">
        <h2 class="font-epilogue text-2xl font-bold text-white mb-6">Pembayaran</h2>

        <div class="bg-surface-container rounded-2xl border border-outline/20 p-6 mb-6">
            <h3 class="font-semibold text-white mb-4">Ringkasan Pesanan</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">ID Pesanan</span>
                    <span class="text-white font-medium">#{{ $transaksi->id_transaksi }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-on-surface-variant">Total</span>
                    <span class="text-secondary-container font-bold text-base">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <button id="pay-button"
                class="w-full bg-secondary text-white py-3 rounded-xl text-sm font-semibold hover:bg-secondary/90 transition flex items-center justify-center gap-2">
            💳 Bayar Sekarang
        </button>

        <a href="{{ route('user.pesanan.show', $transaksi->id_transaksi) }}"
           class="block text-center text-sm text-on-surface-variant mt-4 hover:text-white transition">
            ← Kembali ke Detail Pesanan
        </a>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    window.location.href = '{{ route("user.pesanan.index") }}';
                },
                onPending: function(result) {
                    window.location.href = '{{ route("user.pesanan.index") }}';
                },
                onError: function(result) {
                    alert('Pembayaran gagal! Silakan coba lagi.');
                },
                onClose: function() {
                    console.log('Payment popup closed');
                }
            });
        });
    </script>

</x-user-layout>