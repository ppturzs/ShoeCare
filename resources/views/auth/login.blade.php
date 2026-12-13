<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoeCare — Login Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0f2d52] min-h-screen flex items-center justify-center">

<div class="w-full max-w-5xl mx-auto px-4 flex items-center justify-center min-h-screen">
    <div class="w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl shadow-2xl overflow-hidden">

        {{-- SISI KIRI --}}
        <div class="hidden lg:flex flex-col justify-between bg-[#0f2d52] p-12">
            <div>
                <div class="flex items-center gap-3 mb-12">
                    <img src="{{ asset('Logo_fix2.png') }}" alt="Logo" class="h-16 w-auto object-contain">
                    <div>
                        <p class="text-white font-bold text-2xl leading-none">ShoeCare</p>
                        <p class="text-blue-300 text-sm">Admin Panel</p>
                    </div>
                </div>

                <h1 class="text-white text-3xl font-bold leading-tight mb-4">
                    Sistem Informasi<br>Jasa Cuci Sepatu
                </h1>
                <p class="text-blue-300 text-sm leading-relaxed">
                    Kelola transaksi, pelanggan, teknisi, dan proses pengerjaan dengan mudah dan efisien.
                </p>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-800 text-xl">🧾</div>
                    <div>
                        <p class="text-white text-sm font-medium">Manajemen Transaksi</p>
                        <p class="text-blue-300 text-xs">Kelola semua pesanan masuk</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-800 text-xl">⚙️</div>
                    <div>
                        <p class="text-white text-sm font-medium">Proses Pengerjaan</p>
                        <p class="text-blue-300 text-xs">Pantau status cuci sepatu</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-800 text-xl">📈</div>
                    <div>
                        <p class="text-white text-sm font-medium">Laporan Keuangan</p>
                        <p class="text-blue-300 text-xs">Monitor pendapatan bulanan</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SISI KANAN --}}
        <div class="flex flex-col justify-center p-8 lg:p-12">

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">Selamat Datang!</h2>
                <p class="text-gray-500 text-sm mt-1">Masuk ke panel admin ShoeCare</p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2d52] focus:ring-[#0f2d52] text-sm px-4 py-3 @error('email') border-red-400 @enderror"
                           placeholder="admin@shoecare.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2d52] focus:ring-[#0f2d52] text-sm px-4 py-3"
                           placeholder="••••••••">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#0f2d52] focus:ring-[#0f2d52]">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-[#0f2d52] hover:underline">
                            Lupa password?
                        </a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-[#0f2d52] text-white py-3 rounded-lg text-sm font-semibold hover:bg-blue-800 transition">
                    Masuk
                </button>
            </form>

            <p class="text-center text-xs text-gray-400 mt-8">
                © {{ date('Y') }} ShoeCare. All rights reserved.
            </p>
        </div>

    </div>
</div>

</body>
</html>