{{-- Nama --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Teknisi</label>
    <input type="text" name="nama"
           value="{{ old('nama', $teknisi->nama ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('nama') border-red-400 @enderror"
           placeholder="Nama lengkap teknisi">
    @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>

{{-- No HP --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
    <input type="text" name="no_hp"
           value="{{ old('no_hp', $teknisi->no_hp ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm @error('no_hp') border-red-400 @enderror"
           placeholder="08xxxxxxxxxx">
    @error('no_hp')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>