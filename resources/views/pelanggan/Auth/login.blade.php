<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoeCare — Masuk</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600&family=Epilogue:wght@600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "primary": "#001f3f",
                        "surface": "#001f3f",
                        "surface-container": "#002244",
                        "surface-container-high": "#002a54",
                        "surface-container-low": "#001a33",
                        "background": "#00152a",
                        "on-surface": "#ffffff",
                        "on-surface-variant": "#d8dadc",
                        "secondary": "#0997f0",
                        "secondary-container": "#0997f0",
                        "on-secondary-container": "#0997f0",
                        "outline": "#76777d",
                        "outline-variant": "#c6c6cd",
                    },
                    fontFamily: {
                        'manrope': ['Manrope', 'sans-serif'],
                        'epilogue': ['Epilogue', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body { font-family: 'Manrope', sans-serif; }
    </style>
</head>
<body class="bg-background min-h-screen flex items-center justify-center px-4 py-8">

<div class="w-full max-w-5xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 bg-surface rounded-2xl shadow-2xl overflow-hidden border border-surface-container-high">

        {{-- SISI KIRI — Gambar --}}
        <div class="hidden lg:block relative">
            <img src="{{ asset('login_sepatu.jpg') }}"
                 alt="Sepatu Bersih"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <h2 class="font-epilogue text-3xl font-bold text-white leading-tight mb-2">
                    Selamat Datang<br>Kembali.
                </h2>
                <p class="text-white/70 text-sm">Masuk untuk melanjutkan perawatan sepatu premium Anda.</p>
            </div>
        </div>

        {{-- SISI KANAN — Form --}}
        <div class="flex flex-col justify-center p-8 lg:p-12 bg-surface-container">

            <div class="mb-8">
                <div class="flex items-center gap-2 mb-6">
                    <span class="font-epilogue text-xl font-bold text-white">ShoeCare</span>
                </div>
                <h1 class="font-epilogue text-2xl font-bold text-white mb-1">Masuk ke Akun</h1>
                <p class="text-on-surface-variant text-sm">Kelola pesanan cuci sepatu Anda</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/30 p-4 text-sm text-red-400">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('pelanggan.login.post') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">mail</span>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                               placeholder="contoh@email.com">
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                        <input type="password" name="password" required
                               class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                               placeholder="Masukkan kata sandi">
                    </div>
                </div>

                {{-- Remember --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-outline bg-surface text-secondary-container focus:ring-secondary-container">
                        Ingat saya
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-secondary text-white py-3 rounded-lg text-sm font-semibold hover:bg-secondary/90 transition flex items-center justify-center gap-2">
                    Masuk
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            {{-- Google Login --}}
            <a href="{{ route('pelanggan.google') }}"
               class="mt-4 w-full flex items-center justify-center gap-3 bg-white text-gray-700 py-3 rounded-lg text-sm font-semibold hover:bg-gray-50 transition">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Masuk dengan Google
            </a>

            <p class="text-center text-sm text-on-surface-variant mt-6">
                Belum punya akun?
                <a href="{{ route('pelanggan.register') }}" class="text-secondary-container font-semibold hover:underline">Daftar sekarang</a>
            </p>

            <p class="text-center text-xs text-outline mt-8">
                © {{ date('Y') }} ShoeCare. All rights reserved.
            </p>
        </div>

    </div>
</div>

</body>
</html>