<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
    <input type="text" name="nama"
           value="{{ old('nama', $pelanggan->nama ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
           placeholder="Nama lengkap pelanggan">
    @error('nama')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
    <input type="email" name="email"
           value="{{ old('email', $pelanggan->email ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
           placeholder="email@example.com">
    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">
        Password
        @isset($pelanggan)
            <span class="text-gray-400 font-normal">(kosongkan jika tidak ingin mengubah)</span>
        @endisset
    </label>
    <input type="password" name="password"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
           placeholder="Minimal 6 karakter">
    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-gray-400">(opsional)</span></label>
    <input type="text" name="no_telp"
           value="{{ old('no_telp', $pelanggan->no_telp ?? '') }}"
           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
           placeholder="08xxxxxxxxxx">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-gray-400">(opsional)</span></label>
    <textarea name="alamat" rows="3"
              class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
              placeholder="Alamat lengkap pelanggan...">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
</div>