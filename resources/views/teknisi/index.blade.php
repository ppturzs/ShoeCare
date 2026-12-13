<x-admin-layout header="Manajemen Teknisi">

    <div class="space-y-4">

        @if(session('success'))
            <div class="rounded-md bg-green-50 p-4 text-sm text-green-700 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('teknisi.create') }}"
               class="inline-flex items-center gap-2 rounded-md bg-[#0f2d52] px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                + Tambah Teknisi
            </a>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">#</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600">No. HP</th>
                        <th class="px-6 py-3 text-center font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($teknisis as $teknisi)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $teknisi->nama }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $teknisi->no_hp }}</td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('teknisi.destroy', $teknisi->id_teknisi) }}" method="POST"
                                  onsubmit="return confirm('Hapus teknisi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded bg-red-500 px-3 py-1 text-xs font-semibold text-white hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                            Belum ada data teknisi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            @if($teknisis->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $teknisis->links() }}
                </div>
            @endif
        </div>

    </div>

</x-admin-layout>