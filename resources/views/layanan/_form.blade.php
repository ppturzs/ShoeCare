{{-- Nama Layanan --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
    <input type="text" name="nama_layanan"
           value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('nama_layanan') border-red-400 @enderror"
           placeholder="Contoh: Cuci Reguler">
    @error('nama_layanan')
        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>

{{-- Harga --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
    <input type="number" name="harga" min="0"
           value="{{ old('harga', $layanan->harga ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('harga') border-red-400 @enderror"
           placeholder="25000">
    @error('harga')
        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>

{{-- Estimasi Hari --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Estimasi Pengerjaan (Hari)</label>
    <input type="number" name="estimasi_hari" min="1"
           value="{{ old('estimasi_hari', $layanan->estimasi_hari ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('estimasi_hari') border-red-400 @enderror"
           placeholder="3">
    @error('estimasi_hari')
        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
    @enderror
</div>

{{-- Deskripsi --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-gray-400">(opsional)</span></label>
    <textarea name="deskripsi" rows="3"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
              placeholder="Deskripsi singkat tentang layanan ini...">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
</div>