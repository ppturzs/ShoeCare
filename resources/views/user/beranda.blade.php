<x-user-layout title="Beranda">

    {{-- HERO --}}
    <section class="relative min-h-[85vh] flex items-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBl5iXxDy5ODdnomxfFJot_RIaqGJ9VxMHGKCAResI_AvcSOlXXtm2Mohh_kYn7FlCeZkxHBKsHa9dwNMnHbE94efH2aSJBf2LCK3TWV2Kp8OlPxuSHnWJlkWC9G8nWdURV5R3FKXKqf8ajTD7S5roG6FSYn61H2nPSW1YAvs38oBm4TV-SDiQEnSnROaXrBWKejzXHNHDjLRU7aTJsp0PMzbHmfDg6THOnE8pXDRhNx2qimp7_zq4pQ5iQYNSpZCnl6IxAjY82Lw"
                 alt="Hero" class="w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 bg-secondary/20 text-secondary-container text-xs font-semibold px-3 py-1.5 rounded-full mb-6 border border-secondary/30">
                    <span class="material-symbols-outlined text-[14px]">verified</span>
                    Layanan Cuci Sepatu Profesional #1
                </span>

                <h1 class="font-epilogue text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                    Sepatu Bersih,<br>
                    <span class="text-secondary-container">Hidup Lebih</span><br>
                    Percaya Diri.
                </h1>

                <p class="text-on-surface-variant text-lg mb-8 leading-relaxed">
                    Percayakan perawatan sepatu kesayangan Anda kepada para ahli kami. Hasil bersih maksimal dengan teknologi terkini.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">

                    {{-- PROTEKSI TOMBOL PESAN --}}
                    @auth('pelanggan')
                        <a href="{{ route('user.pesanan.create') }}"
                           class="inline-flex items-center justify-center gap-2 bg-secondary text-white px-6 py-3 rounded-lg font-semibold text-sm hover:bg-secondary/90 transition">
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                            Pesan Sekarang
                        </a>
                    @else
                        <a href="{{ route('pelanggan.login') }}"
                           class="inline-flex items-center justify-center gap-2 bg-secondary text-white px-6 py-3 rounded-lg font-semibold text-sm hover:bg-secondary/90 transition">
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                            Pesan Sekarang
                        </a>
                    @endauth

                    {{-- FIX ANCHOR LINK --}}
                    <a href="#layanan"
                       class="inline-flex items-center justify-center gap-2 bg-surface-container-high text-white px-6 py-3 rounded-lg font-semibold text-sm hover:bg-surface-container-high/80 transition border border-outline/30">
                        <span class="material-symbols-outlined text-[18px]">expand_more</span>
                        Lihat Layanan
                    </a>

                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-8 mt-12">
                    <div>
                        <p class="font-epilogue text-2xl font-bold text-white">500+</p>
                        <p class="text-on-surface-variant text-xs">Sepatu Dicuci</p>
                    </div>

                    <div class="w-px h-10 bg-outline/30"></div>

                    <div>
                        <p class="font-epilogue text-2xl font-bold text-white">24 Jam</p>
                        <p class="text-on-surface-variant text-xs">Layanan Express</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

            <div class="bg-surface-container rounded-2xl p-6 border border-outline/20">
                <div class="w-12 h-12 rounded-xl bg-secondary/20 flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-secondary-container">local_shipping</span>
                </div>

                <h3 class="font-epilogue font-bold text-white mb-2">Antar & Jemput</h3>

                <p class="text-on-surface-variant text-sm leading-relaxed">
                    Kami jemput sepatu Anda, cuci, dan antar kembali ke rumah Anda.
                </p>
            </div>

            <div class="bg-surface-container rounded-2xl p-6 border border-outline/20">
                <div class="w-12 h-12 rounded-xl bg-secondary/20 flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-secondary-container">cleaning_services</span>
                </div>

                <h3 class="font-epilogue font-bold text-white mb-2">Pembersihan Premium</h3>

                <p class="text-on-surface-variant text-sm leading-relaxed">
                    Menggunakan cairan khusus yang aman untuk semua jenis material sepatu.
                </p>
            </div>

            <div class="bg-surface-container rounded-2xl p-6 border border-outline/20">
                <div class="w-12 h-12 rounded-xl bg-secondary/20 flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-secondary-container">track_changes</span>
                </div>

                <h3 class="font-epilogue font-bold text-white mb-2">Lacak Real-time</h3>

                <p class="text-on-surface-variant text-sm leading-relaxed">
                    Pantau status pengerjaan sepatu Anda secara real-time kapan saja.
                </p>
            </div>

        </div>
    </section>

    {{-- LAYANAN --}}
    {{-- FIX ANCHOR TARGET --}}
    <section id="layanan" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <div class="text-center mb-12">
            <h2 class="font-epilogue text-3xl sm:text-4xl font-bold text-white mb-4">
                Layanan Pembersihan Profesional
            </h2>

            <p class="text-on-surface-variant max-w-2xl mx-auto">
                Kembalikan kejayaan alas kaki Anda dengan paket perawatan khusus kami yang cermat.
                Pilih perawatan yang tepat untuk sepatu Anda.
            </p>
        </div>

        <h3 class="font-epilogue text-xl font-bold text-white mb-6">
            Jenis Layanan
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            @forelse($layanans as $l)

                <div class="bg-surface-container rounded-2xl overflow-hidden border border-outline/20 hover:border-secondary/40 transition group">

                    <div class="flex">

                        <div class="w-32 h-32 flex-shrink-0 bg-surface-container-high overflow-hidden">
                            <img src="{{ asset(Illuminate\Support\Str::slug($l->nama_layanan) . '.jpg') }}"
     alt="{{ $l->nama_layanan }}"
     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                 alt="{{ $l->nama_layanan }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>

                        <div class="flex-1 p-5">

                            <div class="flex items-start justify-between mb-2">
                                <h4 class="font-epilogue font-bold text-white">
                                    {{ $l->nama_layanan }}
                                </h4>

                                <span class="font-epilogue font-bold text-secondary-container text-sm">
                                    {{ number_format($l->harga / 1000, 0) }}K
                                </span>
                            </div>

                            <p class="text-on-surface-variant text-xs leading-relaxed mb-3">
                                {{ $l->deskripsi ?? 'Layanan perawatan sepatu profesional.' }}
                            </p>

                            @if($l->estimasi_hari)
                                <div class="flex items-center gap-1 text-xs text-outline">
                                    <span class="material-symbols-outlined text-[14px]">schedule</span>
                                    {{ $l->estimasi_hari }} hari pengerjaan
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="px-5 pb-4 border-t border-outline/10 pt-3">
                        <p class="text-on-surface-variant text-xs italic">
                            {{ $l->deskripsi ?? '-' }}
                        </p>
                    </div>

                </div>

            @empty

                <div class="col-span-2 text-center text-on-surface-variant py-12">
                    <span class="material-symbols-outlined text-4xl mb-3 block">
                        inventory_2
                    </span>

                    Belum ada layanan tersedia.
                </div>

            @endforelse

        </div>

        <div class="text-center mt-10">

            {{-- PROTEKSI TOMBOL PESAN --}}
            @auth('pelanggan')
                <a href="{{ route('user.pesanan.create') }}"
                   class="inline-flex items-center gap-2 bg-secondary text-white px-8 py-3 rounded-lg font-semibold text-sm hover:bg-secondary/90 transition">
                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                    Pesan Layanan Sekarang
                </a>
            @else
                <a href="{{ route('pelanggan.login') }}"
                   class="inline-flex items-center gap-2 bg-secondary text-white px-8 py-3 rounded-lg font-semibold text-sm hover:bg-secondary/90 transition">
                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                    Pesan Layanan Sekarang
                </a>
            @endauth

        </div>
    </section>

    {{-- CTA --}}
    {{-- HANYA MUNCUL JIKA BELUM LOGIN --}}
    @guest('pelanggan')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <div class="bg-surface-container rounded-2xl p-10 border border-outline/20 text-center relative overflow-hidden">

            <div class="absolute inset-0 bg-gradient-to-br from-secondary/10 to-transparent"></div>

            <div class="relative">

                <h2 class="font-epilogue text-3xl font-bold text-white mb-4">
                    Siap Membersihkan Sepatu Anda?
                </h2>

                <p class="text-on-surface-variant mb-8 max-w-lg mx-auto">
                    Daftar sekarang dan dapatkan layanan cuci sepatu premium pertama Anda dengan harga spesial.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">

                    <a href="{{ route('pelanggan.register') }}"
                       class="inline-flex items-center justify-center gap-2 bg-secondary text-white px-6 py-3 rounded-lg font-semibold text-sm hover:bg-secondary/90 transition">
                        Daftar Gratis
                        <span class="material-symbols-outlined text-[18px]">
                            arrow_forward
                        </span>
                    </a>

                    <a href="{{ route('pelanggan.login') }}"
                       class="inline-flex items-center justify-center gap-2 bg-surface text-white px-6 py-3 rounded-lg font-semibold text-sm hover:bg-surface/80 transition border border-outline/30">
                        Sudah Punya Akun? Masuk
                    </a>

                </div>

            </div>
        </div>

    </section>
    @endguest

</x-user-layout>