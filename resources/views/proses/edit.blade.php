<x-admin-layout header="Edit Proses Pengerjaan">

    <div class="max-w-2xl mx-auto">
        <div class="rounded-xl bg-white p-8 shadow">

            <form action="{{ route('proses.update', $proses) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Transaksi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transaksi</label>
                    <select name="id_transaksi"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Transaksi --</option>
                        @foreach($transaksis as $t)
                            <option value="{{ $t->id_transaksi }}" {{ $proses->id_transaksi == $t->id_transaksi ? 'selected' : '' }}>
                                #{{ $t->id_transaksi }} - {{ $t->pelanggan->nama ?? '-' }} ({{ $t->tgl_transaksi }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Teknisi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teknisi</label>
                    <select name="id_teknisi"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($teknisis as $t)
                            <option value="{{ $t->id_teknisi }}" {{ $proses->id_teknisi == $t->id_teknisi ? 'selected' : '' }}>
                                {{ $t->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="Antrian"    {{ $proses->status == 'Antrian'    ? 'selected' : '' }}>Antrian</option>
                        <option value="Pencucian"  {{ $proses->status == 'Pencucian'  ? 'selected' : '' }}>Pencucian</option>
                        <option value="Penjemuran" {{ $proses->status == 'Penjemuran' ? 'selected' : '' }}>Penjemuran</option>
                        <option value="Selesai"    {{ $proses->status == 'Selesai'    ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-md bg-[#0f2d52] px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                        Perbarui
                    </button>
                    <a href="{{ route('proses.index') }}"
                       class="rounded-md bg-gray-100 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>