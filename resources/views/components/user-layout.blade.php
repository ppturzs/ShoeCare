@props(['title' => 'ShoeCare'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShoeCare — {{ $title }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Epilogue:wght@600;700;800&display=swap" rel="stylesheet"/>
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
                        "secondary": "#006c49",
                        "secondary-container": "#6cf8bb",
                        "on-secondary-container": "#00714d",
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
        body { font-family: 'Manrope', sans-serif; background-color: #00152a; color: white; }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="bg-surface/80 backdrop-blur-md border-b border-outline/20 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <a href="{{ route('user.beranda') }}" class="font-epilogue text-xl font-bold text-white">
                    ShoeCare
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('user.beranda') }}"
                       class="text-sm font-medium transition {{ request()->routeIs('user.beranda') ? 'text-secondary-container' : 'text-on-surface-variant hover:text-white' }}">
                        Beranda
                    </a>
                    <a href="{{ route('user.beranda') }}#layanan"
                       class="text-sm font-medium text-on-surface-variant hover:text-white transition">
                        Layanan
                    </a>
                    @auth('pelanggan')
                    <a href="{{ route('user.pesanan.index') }}"
                       class="text-sm font-medium transition {{ request()->routeIs('user.pesanan.index') ? 'text-secondary-container' : 'text-on-surface-variant hover:text-white' }}">
                        Lacak Pesanan
                    </a>
                    <a href="{{ route('user.dashboard') }}"
                       class="text-sm font-medium transition {{ request()->routeIs('user.dashboard') ? 'text-secondary-container' : 'text-on-surface-variant hover:text-white' }}">
                        Profil
                    </a>
                    @endauth
                </div>

                {{-- Desktop Right --}}
                <div class="hidden md:flex items-center gap-3">
                    @auth('pelanggan')
                    <div class="flex items-center gap-3">
                        <a href="{{ route('user.pesanan.create') }}"
                           class="rounded-lg bg-secondary px-4 py-2 text-sm font-semibold text-white hover:bg-secondary/90 transition">
                            Pesan Sekarang
                        </a>
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-secondary text-white font-bold text-sm">
                            {{ strtoupper(substr(Auth::guard('pelanggan')->user()->nama, 0, 1)) }}
                        </div>
                        <span class="text-white text-sm">{{ Auth::guard('pelanggan')->user()->nama }}</span>
                        <form method="POST" action="{{ route('pelanggan.logout') }}">
                            @csrf
                            <button type="submit" class="text-on-surface-variant hover:text-white text-sm transition">Logout</button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('pelanggan.login') }}"
                       class="text-sm font-medium text-on-surface-variant hover:text-white transition">
                        Masuk
                    </a>
                    <a href="{{ route('user.pesanan.create') }}"
                       class="rounded-lg bg-secondary px-4 py-2 text-sm font-semibold text-white hover:bg-secondary/90 transition">
                        Pesan Sekarang
                    </a>
                    @endauth
                </div>

                <button onclick="toggleMenu()" class="md:hidden text-white">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-surface border-t border-outline/20 px-4 py-4 space-y-3">
            <a href="{{ route('user.beranda') }}" class="block text-sm text-on-surface-variant hover:text-white">Beranda</a>
            <a href="{{ route('user.beranda') }}#layanan" class="block text-sm text-on-surface-variant hover:text-white">Layanan</a>
            @auth('pelanggan')
            <a href="{{ route('user.pesanan.create') }}" class="block text-sm text-secondary-container font-semibold">Pesan Sekarang</a>
            <a href="{{ route('user.pesanan.index') }}" class="block text-sm text-on-surface-variant hover:text-white">Lacak Pesanan</a>
            <a href="{{ route('user.dashboard') }}" class="block text-sm text-on-surface-variant hover:text-white">Profil</a>
            <form method="POST" action="{{ route('pelanggan.logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-400 hover:text-white">Logout</button>
            </form>
            @else
            <a href="{{ route('pelanggan.login') }}" class="block text-sm text-on-surface-variant hover:text-white">Masuk</a>
            <a href="{{ route('pelanggan.register') }}" class="block text-sm text-secondary-container font-semibold">Daftar</a>
            @endauth
        </div>
    </nav>

    {{-- CONTENT --}}
    <main>
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-4 pt-4">
                <div class="rounded-lg bg-secondary/20 border border-secondary/30 p-4 text-sm text-secondary-container">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-6xl mx-auto px-4 pt-4">
                <div class="rounded-lg bg-red-500/20 border border-red-500/30 p-4 text-sm text-red-400">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-surface border-t border-outline/20 mt-16">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <span class="font-epilogue text-xl font-bold text-white">ShoeCare</span>
                <div class="flex items-center gap-6 text-sm text-on-surface-variant">
                    <a href="#" class="hover:text-white transition">Syarat Ketentuan</a>
                    <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition">Hubungi Kami</a>
                    <a href="#" class="hover:text-white transition">FAQ</a>
                </div>
            </div>
            <p class="text-center text-xs text-outline mt-6">© {{ date('Y') }} ShoeCare Laundry Profesional. Hak cipta dilindungi undang-undang.</p>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
    </script>

</body>
</html>