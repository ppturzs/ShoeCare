{{-- Transaksi --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Transaksi</label>
    <select name="id_transaksi"
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('id_transaksi') border-red-400 @enderror">
        <option value="">-- Pilih Transaksi --</option>
        @foreach($transaksis as $t)
            <option value="{{ $t->id_transaksi }}"
                {{ old('id_transaksi', $proses->id_transaksi ?? '') == $t->id_transaksi ? 'selected' : '' }}>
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
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('id_teknisi') border-red-400 @enderror">
        <option value="">-- Pilih Teknisi --</option>
        @foreach($teknisis as $t)
            <option value="{{ $t->id_teknisi }}"
                {{ old('id_teknisi', $proses->id_teknisi ?? '') == $t->id_teknisi ? 'selected' : '' }}>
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
        <option value="Antrian"    {{ old('status', $proses->status ?? '') == 'Antrian'    ? 'selected' : '' }}>Antrian</option>
        <option value="Pencucian"  {{ old('status', $proses->status ?? '') == 'Pencucian'  ? 'selected' : '' }}>Pencucian</option>
        <option value="Penjemuran" {{ old('status', $proses->status ?? '') == 'Penjemuran' ? 'selected' : '' }}>Penjemuran</option>
        <option value="Selesai"    {{ old('status', $proses->status ?? '') == 'Selesai'    ? 'selected' : '' }}>Selesai</option>
    </select>
</div>