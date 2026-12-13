<x-admin-layout header="Manajemen Layanan">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Manajemen Layanan
            </h2>
            <a href="{{ route('layanan.create') }}"
               class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 transition">
                + Tambah Layanan
            </a>
        </div>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-xl bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama Layanan</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Harga</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Estimasi</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-600">Deskripsi</th>
                            <th class="px-6 py-3 text-center font-semibold text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($layanans as $layanan)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $layanan->nama_layanan }}</td>
                            <td class="px-6 py-4 text-gray-700">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $layanan->estimasi_hari }} Hari</td>
                            <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $layanan->deskripsi ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('layanan.edit', $layanan) }}"
                                       class="rounded bg-yellow-400 px-3 py-1 text-xs font-semibold text-white hover:bg-yellow-500 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('layanan.destroy', $layanan) }}" method="POST"
                                          onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                Belum ada data layanan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                @if($layanans->hasPages())
                    <div class="border-t border-gray-100 px-6 py-4">
                        {{ $layanans->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-admin-layout>