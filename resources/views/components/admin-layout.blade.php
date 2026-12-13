@props(['header' => 'Dashboard'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ShoeCare Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0f2d52] flex flex-col">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-blue-800">
            <img src="{{ asset('logo_fix1.png') }}" alt="Logo ShoeCare" class="h-10 w-auto object-contain">
            <div>
                <p class="text-white font-bold text-lg leading-none">ShoeCare</p>
                <p class="text-blue-300 text-xs">Admin Panel</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('dashboard') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>📊</span> Dashboard
            </a>

            <a href="{{ route('layanan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('layanan.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>👟</span> Layanan
            </a>

            <a href="{{ route('teknisi.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('teknisi.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>🔧</span> Teknisi
            </a>

            {{-- }}<a href="{{ route('jenis-sepatu.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('jenis-sepatu.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>👞</span> Jenis Sepatu
            </a>

            {{-- OPERASIONAL --}}
            <p class="text-blue-400 text-xs font-semibold uppercase tracking-wider px-3 pt-4 pb-2">Operasional</p>

            <a href="{{ route('transaksi.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('transaksi.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>🧾</span> Transaksi
            </a>

            <a href="{{ route('pelanggan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('pelanggan.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>👤</span> Pelanggan
            </a>

            <a href="{{ route('proses.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('proses.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>⚙️</span> Proses Pengerjaan
            </a>

            <a href="{{ route('laporan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('laporan.*') ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-800' }}">
                <span>📈</span> Laporan
            </a>

        </nav>

        {{-- User Info --}}
        <div class="px-4 py-4 border-t border-blue-800">
            <div class="flex items-center gap-3 mb-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-500 text-white font-bold text-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ Auth::user()->name }}</p>
                    <p class="text-blue-300 text-xs truncate">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs text-blue-300 hover:bg-blue-800 hover:text-white transition">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 ml-64 flex flex-col min-h-screen">
        <header class="sticky top-0 z-40 bg-white border-b border-gray-200 px-6 py-4 shadow-sm">
            <h1 class="text-lg font-semibold text-gray-800">{{ $header }}</h1>
        </header>
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>