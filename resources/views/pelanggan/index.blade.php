<x-admin-layout header="Manajemen Pelanggan">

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
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Email</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">No. Telp</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Alamat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pelanggans as $pelanggan)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $pelanggan->nama }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $pelanggan->email }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $pelanggan->no_telp ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $pelanggan->alamat ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($pelanggans->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $pelanggans->links() }}
                </div>
            @endif
        </div>

    </div>

</x-admin-layout>