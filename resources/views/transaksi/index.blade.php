<x-admin-layout header="Manajemen Transaksi">

    <div class="space-y-4">

        @if(session('success'))
            <div class="rounded-md bg-green-50 p-4 text-sm text-green-700 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Pelanggan</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Tanggal</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Total</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Pembayaran</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Aksi</th>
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
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('transaksi.show', $t) }}"
                                   class="rounded-md bg-indigo-500 px-4 py-1.5 text-xs font-semibold text-white hover:bg-indigo-600 shadow-sm transition">
                                    Detail
                                </a>
                                
                                {{-- Dropdown Status Otomatis ala Badge --}}
                                <form action="{{ route('transaksi.update', $t) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()"
                                            class="cursor-pointer appearance-none rounded-md px-3 py-1.5 text-xs font-bold transition focus:outline-none text-center shadow-sm
                                            {{ $t->status == 'Diproses' ? 'bg-yellow-100 text-yellow-700 border border-yellow-300 hover:bg-yellow-200' : '' }}
                                            {{ $t->status == 'Selesai' ? 'bg-green-100 text-green-700 border border-green-300 hover:bg-green-200' : '' }}
                                            {{ !in_array($t->status, ['Diproses', 'Selesai']) ? 'bg-gray-100 text-gray-700 border border-gray-300' : '' }}">
                                        
                                        <option value="Diproses" {{ $t->status == 'Diproses' ? 'selected' : '' }}>⏳ Diproses</option>
                                        <option value="Selesai"  {{ $t->status == 'Selesai'  ? 'selected' : '' }}>✅ Selesai</option>
                                        
                                    </select>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400">Belum ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($transaksis->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $transaksis->links() }}
                </div>
            @endif
        </div>

    </div>

</x-admin-layout>