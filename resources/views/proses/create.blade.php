<x-admin-layout header="Tambah Proses Pengerjaan">

    <div class="max-w-2xl mx-auto">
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

            <form action="{{ route('proses.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Transaksi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transaksi</label>
                    <select name="id_transaksi"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Transaksi --</option>
                        @foreach($transaksis as $t)
                            <option value="{{ $t->id_transaksi }}" {{ old('id_transaksi') == $t->id_transaksi ? 'selected' : '' }}>
                                #{{ $t->id_transaksi }} - {{ $t->pelanggan->nama ?? '-' }} ({{ $t->tgl_transaksi }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_transaksi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Teknisi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Teknisi</label>
                    <select name="id_teknisi"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">-- Pilih Teknisi --</option>
                        @foreach($teknisis as $t)
                            <option value="{{ $t->id_teknisi }}" {{ old('id_teknisi') == $t->id_teknisi ? 'selected' : '' }}>
                                {{ $t->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_teknisi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="Antrian"    {{ old('status') == 'Antrian'    ? 'selected' : '' }}>Antrian</option>
                        <option value="Pencucian"  {{ old('status') == 'Pencucian'  ? 'selected' : '' }}>Pencucian</option>
                        <option value="Penjemuran" {{ old('status') == 'Penjemuran' ? 'selected' : '' }}>Penjemuran</option>
                        <option value="Selesai"    {{ old('status') == 'Selesai'    ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="rounded-md bg-[#0f2d52] px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800 transition">
                        Simpan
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