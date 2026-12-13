<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoeCare — Daftar</title>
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
                        "secondary": "#2790d2",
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
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtiyPzja_EanEAu5N96KFT0ZGZMckAIYJQ2izTabZXyGJ6OdS1lzWGNslRwBiSob5CeX1c3yR2Ca1xOCWCFdlNqXtrj-tCRy9xkI0hfdnmGijGdaRTkuYxWtfiofusQDNyInQ77aTKyYavkzOzNt_XG5Cs5dr_ptaTrHapMjq05wmcaqfPipYqJzFgv6CEMENbQeIRk-_n1R6Gs_Tt-sJKfZftk3Regk9Dim0Y0qD12xia3RpgqJI0441GIXMyUjR1rTlr81kdtQ"
                 alt="Sepatu Bersih"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <h2 class="font-epilogue text-3xl font-bold text-white leading-tight mb-2">
                    Perawatan Sepatu<br>Premium.
                </h2>
                <p class="text-white/70 text-sm">Bergabunglah dengan ShoeCare dan berikan sepatu kesayangan Anda perawatan yang layak mereka dapatkan.</p>
            </div>
        </div>

        {{-- SISI KANAN — Form --}}
        <div class="flex flex-col justify-center p-8 lg:p-12 bg-surface-container overflow-y-auto max-h-screen">

            <div class="mb-6">
                <div class="flex items-center gap-2 mb-6">
                    <span class="font-epilogue text-xl font-bold text-white">ShoeCare</span>
                </div>
                <h1 class="font-epilogue text-2xl font-bold text-white mb-1">Buat Akun Baru</h1>
                <p class="text-on-surface-variant text-sm">Lengkapi data diri Anda untuk mulai menggunakan layanan kami.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-500/10 border border-red-500/30 p-4 text-sm text-red-400">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pelanggan.register.post') }}" class="space-y-4">
                @csrf

                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">person</span>
                        <input type="text" name="nama" value="{{ old('nama') }}" required
                               class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                               placeholder="Masukkan nama lengkap Anda">
                    </div>
                </div>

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

                {{-- No Telp --}}
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Nomor Telepon</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">phone</span>
                        <input type="text" name="no_telp" value="{{ old('no_telp') }}"
                               class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                               placeholder="081234567890">
                    </div>
                </div>

                {{-- Password & Konfirmasi --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                            <input type="password" name="password" required
                                   class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                                   placeholder="Min. 6 karakter">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-1.5">Konfirmasi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                            <input type="password" name="password_confirmation" required
                                   class="w-full bg-surface border border-outline/50 rounded-lg pl-10 pr-4 py-3 text-sm text-white placeholder-outline focus:outline-none focus:border-secondary-container focus:ring-1 focus:ring-secondary-container transition"
                                   placeholder="Ulangi">
                        </div>
                    </div>
                </div>

                {{-- Syarat --}}
                <div class="flex items-start gap-2">
                    <input type="checkbox" required
                           class="mt-0.5 rounded border-outline bg-surface text-secondary-container focus:ring-secondary-container">
                    <label class="text-xs text-on-surface-variant">
                        Saya setuju dengan <a href="#" class="text-secondary-container hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-secondary-container hover:underline">Kebijakan Privasi</a>.
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full bg-secondary text-white py-3 rounded-lg text-sm font-semibold hover:bg-secondary/90 transition flex items-center justify-center gap-2">
                    Daftar
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </form>

            <p class="text-center text-sm text-on-surface-variant mt-4">
                Sudah punya akun?
                <a href="{{ route('pelanggan.login') }}" class="text-secondary-container font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>

    </div>
</div>

</body>
</html>