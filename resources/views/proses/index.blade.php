<x-admin-layout header="Proses Pengerjaan">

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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Teknisi</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($proses as $p)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">
                            {{ $p->transaksi->pelanggan->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            {{ $p->teknisi->nama ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            {{-- DROPDOWN STATUS OTOMATIS (Anti Nabrak Panah & Kebal Case Sensitive) --}}
                            <form action="{{ route('proses.update', $p->id_proses) }}" method="POST" class="m-0">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()"
                                        class="cursor-pointer rounded-md py-1.5 pl-3 pr-8 text-xs font-bold transition focus:outline-none shadow-sm
                                        {{ strtolower(trim($p->status)) == 'diproses' ? 'bg-yellow-100 text-yellow-700 border border-yellow-300 hover:bg-yellow-200' : '' }}
                                        {{ strtolower(trim($p->status)) == 'selesai' ? 'bg-green-100 text-green-700 border border-green-300 hover:bg-green-200' : '' }}
                                        {{ !in_array(strtolower(trim($p->status)), ['diproses', 'selesai']) ? 'bg-gray-100 text-gray-700 border border-gray-300' : '' }}">
                                    
                                    <option value="Diproses" {{ strtolower(trim($p->status)) == 'diproses' ? 'selected' : '' }}>⏳ Diproses</option>
                                    <option value="Selesai" {{ strtolower(trim($p->status)) == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                    
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- TOMBOL DETAIL (Warna Ungu) --}}
                                <a href="{{ route('proses.show', $p->id_proses) }}"
   class="rounded-md bg-indigo-500 px-4 py-1.5 text-xs font-semibold text-white hover:bg-indigo-600 shadow-sm transition">
   Detail
</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data proses pengerjaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($proses->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $proses->links() }}
                </div>
            @endif
        </div>

    </div>

</x-admin-layout>