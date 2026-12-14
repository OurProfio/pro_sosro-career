<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembangan Opsi 2 (Portal Dual-Card) — Sosro Career</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #ffffff;
            color: #0f172a;
        }

        .display-heading {
            letter-spacing: -0.025em;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

@php
    $aboutUrl = 'https://www.sinarsosrogunungslamat.id/about';
    $brandsUrl = 'https://www.sinarsosrogunungslamat.id/brands';
    $aboutPhoto = asset('assets/images/cukul/cukul-pabrik-teh.webp');
    $productsPhoto = asset('assets/images/produk sosro.webp');
@endphp

<body class="antialiased min-h-screen bg-white text-slate-900">
    {{-- Sticky Navigation --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('assets/images/sgs-logo-color.svg') }}" alt="PT Sinar Sosro Gunung Slamat"
                    class="h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block h-5 w-px bg-slate-200"></div>
                <p class="text-sm font-semibold text-slate-700 truncate">
                    Pengembangan Opsi 2 (Portal Dual-Card) — 3 Variasi Matang
                </p>
            </div>
            <nav class="flex items-center gap-1.5 sm:gap-2 shrink-0" aria-label="Navigasi variasi Opsi 2">
                <a href="#opsi-2a"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-white bg-[#B11116] hover:bg-[#8f0d12] transition">
                    2A
                </a>
                <a href="#opsi-2b"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    2B
                </a>
                <a href="#opsi-2c"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    2C
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{-- ===================================================================== --}}
        {{-- OPSI 2A: EDITORIAL HERITAGE + DUAL PORTAL CARDS (REKOMENDASI UTAMA)   --}}
        {{-- ===================================================================== --}}
        <section id="opsi-2a" class="py-16 sm:py-22 bg-white border-b border-slate-200/80">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-4 border-b border-slate-100">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-red-50 text-[#B11116] text-xs font-bold">
                        Opsi 2A — Rekomendasi Utama
                    </span>
                    <h2 class="display-heading mt-2 text-lg sm:text-xl font-extrabold text-slate-950">
                        Editorial Sejarah Ringkas + 2 Kartu Portal Imersif
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-3xl">
                        Pengembangan langsung dari Opsi 2: header diberi strip 3 tahun penting (`1953 · 1974 · 2024`) agar mudah dipindai, dan kedua kartu portal diperkaya dengan *Information Scent* (tonggak perusahaan di kartu kiri &amp; chip merek nyata di kartu kanan) serta transisi hover presisi.
                    </p>
                </div>

                {{-- Header Editorial + Strip 3 Tahun --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-end mb-9">
                    <div class="lg:col-span-5">
                        <div class="inline-flex items-center gap-2 text-xs font-bold text-[#B11116] mb-2">
                            <span class="w-5 h-[2px] bg-[#B11116] rounded-full"></span>
                            <span>Didirikan 1 Desember 2024</span>
                        </div>
                        <h3 class="display-heading text-2xl sm:text-[2rem] font-extrabold text-slate-950 leading-[1.15]">
                            PT Sinar Sosro Gunung Slamat
                        </h3>
                    </div>

                    <div class="lg:col-span-7 space-y-4">
                        <p class="text-sm sm:text-[15.5px] text-slate-600 leading-[1.75] max-w-[60ch]">
                            Hasil merger dari <strong class="font-semibold text-slate-900">PT Sinar Sosro</strong> (berdiri sejak 1974 sebagai produsen teh siap minum dalam kemasan botol beling pertama di dunia) dan <strong class="font-semibold text-slate-900">PT Gunung Slamat</strong> (berdiri sejak 1953 sebagai produsen teh siap saji).
                        </p>

                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 pt-1 border-t border-slate-100 text-xs">
                            <div class="flex items-baseline gap-1.5">
                                <span class="font-extrabold text-[#B11116] text-sm">1953</span>
                                <span class="text-slate-500 font-medium">PT Gunung Slamat</span>
                            </div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="font-extrabold text-[#B11116] text-sm">1974</span>
                                <span class="text-slate-500 font-medium">PT Sinar Sosro</span>
                            </div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="font-extrabold text-slate-950 text-sm">1 Des 2024</span>
                                <span class="text-slate-500 font-medium">Resmi Merger</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2 Kartu Portal Besar --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kartu 1: Profil Perusahaan (/about) --}}
                    <a href="{{ $aboutUrl }}" target="_blank" rel="noopener noreferrer"
                        class="group relative rounded-[26px] overflow-hidden min-h-[310px] sm:min-h-[340px] flex flex-col justify-between p-6 sm:p-8 shadow-[0_16px_42px_rgba(15,23,42,0.10)] ring-1 ring-slate-900/5 hover:ring-2 hover:ring-[#B11116]/60 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <img src="{{ $aboutPhoto }}" alt="Profil PT Sinar Sosro Gunung Slamat"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/50 to-slate-950/20 transition-opacity duration-300 group-hover:via-slate-950/58"></div>

                        {{-- Top Row --}}
                        <div class="relative z-10 flex items-center justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-[11px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                <span>sinarsosrogunungslamat.id/about</span>
                            </span>
                            <span class="w-11 h-11 rounded-full bg-white text-[#B11116] group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center shrink-0 shadow-lg transition-all duration-200 group-hover:scale-105" aria-hidden="true">
                                <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                </svg>
                            </span>
                        </div>

                        {{-- Bottom Copy --}}
                        <div class="relative z-10 pt-16 space-y-3">
                            <div>
                                <h4 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                                    Cek profil kami selengkapnya
                                </h4>
                                <p class="mt-1.5 text-xs sm:text-sm text-white/85 leading-relaxed max-w-[40ch]">
                                    Pelajari perjalanan merger, sejarah panjang sejak 1953, visi, serta komitmen perusahaan kami.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Sejarah &amp; Merger</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Visi &amp; Nilai</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Situs Induk</span>
                            </div>
                        </div>
                    </a>

                    {{-- Kartu 2: Produk Kami (/brands) --}}
                    <a href="{{ $brandsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="group relative rounded-[26px] overflow-hidden min-h-[310px] sm:min-h-[340px] flex flex-col justify-between p-6 sm:p-8 shadow-[0_16px_42px_rgba(177,17,22,0.14)] ring-1 ring-slate-900/5 hover:ring-2 hover:ring-[#B11116]/60 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <img src="{{ $productsPhoto }}" alt="Produk PT Sinar Sosro Gunung Slamat"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#58070a]/96 via-[#7a0a0f]/58 to-slate-950/20 transition-opacity duration-300 group-hover:via-[#7a0a0f]/65"></div>

                        {{-- Top Row --}}
                        <div class="relative z-10 flex items-center justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-[11px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                                <span>sinarsosrogunungslamat.id/brands</span>
                            </span>
                            <span class="w-11 h-11 rounded-full bg-white text-[#B11116] group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center shrink-0 shadow-lg transition-all duration-200 group-hover:scale-105" aria-hidden="true">
                                <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                </svg>
                            </span>
                        </div>

                        {{-- Bottom Copy --}}
                        <div class="relative z-10 pt-16 space-y-3">
                            <div>
                                <h4 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                                    Cek produk kami
                                </h4>
                                <p class="mt-1.5 text-xs sm:text-sm text-white/85 leading-relaxed max-w-[40ch]">
                                    Jelajahi seluruh rangkaian minuman &amp; teh kebanggaan PT Sinar Sosro Gunung Slamat.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Tehbotol Sosro</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Fruit Tea</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">S-Tee</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Tebs</span>
                                <span class="px-2.5 py-1 rounded-lg bg-white/12 border border-white/15 text-[11px] font-medium text-white/90">Prima</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- OPSI 2B: ASIMETRIS 60/40 (HIERARKI VISUAL: PROFIL UTAMA + PRODUK)     --}}
        {{-- ===================================================================== --}}
        <section id="opsi-2b" class="py-16 sm:py-22 bg-[#f8fafc] border-b border-slate-200/80">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-4 border-b border-slate-200/80">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-900 text-white text-xs font-bold">
                        Opsi 2B — Asimetris 60 / 40
                    </span>
                    <h2 class="display-heading mt-2 text-lg sm:text-xl font-extrabold text-slate-950">
                        Hierarki Asimetris (Kartu Profil Lebar + Kartu Produk Kontras Merah)
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-3xl">
                        Menggunakan rasio `7 : 5` agar mata langsung menangkap prioritas baca: kartu kiri menjadi jangkar utama profil perusahaan, sementara kartu kanan beraksen merah Sosro menonjolkan katalog produk.
                    </p>
                </div>

                <div class="border-l-[3px] border-[#B11116] pl-5 mb-8 max-w-3xl">
                    <h3 class="display-heading text-2xl sm:text-[1.8rem] font-extrabold text-slate-950 leading-tight">
                        PT Sinar Sosro Gunung Slamat
                    </h3>
                    <p class="mt-2 text-sm sm:text-[15px] text-slate-600 leading-[1.75]">
                        Didirikan pada tanggal <strong class="font-semibold text-slate-900">1 Desember 2024</strong> sebagai hasil merger dari <strong class="font-semibold text-slate-900">PT Sinar Sosro</strong> (berdiri sejak 1974 sebagai produsen teh siap minum dalam kemasan botol beling pertama di dunia) dan <strong class="font-semibold text-slate-900">PT Gunung Slamat</strong> (berdiri sejak 1953 sebagai produsen teh siap saji).
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    {{-- Kiri 7 Kolom: Profil Perusahaan --}}
                    <a href="{{ $aboutUrl }}" target="_blank" rel="noopener noreferrer"
                        class="lg:col-span-7 group relative rounded-[26px] overflow-hidden min-h-[300px] sm:min-h-[330px] flex flex-col justify-between p-6 sm:p-8 shadow-[0_16px_40px_rgba(15,23,42,0.10)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <img src="{{ $aboutPhoto }}" alt="Profil PT Sinar Sosro Gunung Slamat"
                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/92 via-slate-950/45 to-slate-950/15"></div>

                        <div class="relative z-10 flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white text-[11px] font-semibold">
                                Website Induk · Profil Perusahaan
                            </span>
                            <span class="w-10 h-10 rounded-full bg-white text-[#B11116] group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center transition-colors" aria-hidden="true">
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                </svg>
                            </span>
                        </div>

                        <div class="relative z-10 pt-16">
                            <h4 class="text-2xl sm:text-[1.7rem] font-extrabold text-white leading-snug">
                                Cek profil kami selengkapnya
                            </h4>
                            <p class="mt-2 text-xs sm:text-sm text-white/85 leading-relaxed max-w-[46ch]">
                                Ketahui lebih dekat sejarah merger 1953–2024, filosofi, dan perjalanan bisnis PT Sinar Sosro Gunung Slamat.
                            </p>
                        </div>
                    </a>

                    {{-- Kanan 5 Kolom: Produk Kami (Merah Sosro + Thumbnail Produk Bersih) --}}
                    <a href="{{ $brandsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="lg:col-span-5 group relative rounded-[26px] overflow-hidden bg-gradient-to-br from-[#8f0c11] via-[#B11116] to-[#cc1b22] text-white p-6 sm:p-7 flex flex-col justify-between shadow-[0_16px_40px_rgba(177,17,22,0.22)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <div class="aspect-[16/10] rounded-2xl overflow-hidden bg-white shadow-md mb-5">
                            <img src="{{ $productsPhoto }}" alt="Produk PT Sinar Sosro Gunung Slamat"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>

                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[11px] font-semibold text-red-100/90">sinarsosrogunungslamat.id/brands</p>
                                <h4 class="mt-1 text-xl font-extrabold text-white leading-snug">
                                    Cek produk kami
                                </h4>
                                <p class="mt-1 text-xs text-red-100/90 leading-relaxed">
                                    Tehbotol Sosro, Fruit Tea, S-Tee, Tebs, Prima &amp; lainnya.
                                </p>
                            </div>
                            <span class="w-10 h-10 rounded-full bg-white text-[#B11116] group-hover:scale-105 flex items-center justify-center shrink-0 shadow-md transition-transform" aria-hidden="true">
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- OPSI 2C: SPLIT-CARD (FOTO JERNIH ATAS + PANEL PUTIH KONTRAS 100%)     --}}
        {{-- ===================================================================== --}}
        <section id="opsi-2c" class="py-16 sm:py-22 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-4 border-b border-slate-100">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-900 text-white text-xs font-bold">
                        Opsi 2C — Split-Card Kontras 100%
                    </span>
                    <h2 class="display-heading mt-2 text-lg sm:text-xl font-extrabold text-slate-950">
                        Foto Jernih Tanpa Scrim + Panel Teks Putih Bersih (WCAG AAA)
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-3xl">
                        Foto pabrik &amp; produk tampil jernih 100% di bagian atas tanpa tertutup bayangan gelap, sementara judul, deskripsi, dan tombol aksi berada di panel putih bersih di bawahnya untuk kenyamanan baca maksimal.
                    </p>
                </div>

                <div class="text-center max-w-3xl mx-auto mb-10">
                    <p class="text-xs font-bold text-[#B11116] mb-2">Didirikan 1 Desember 2024</p>
                    <h3 class="display-heading text-2xl sm:text-3xl font-extrabold text-slate-950">
                        PT Sinar Sosro Gunung Slamat
                    </h3>
                    <p class="mt-3 text-sm sm:text-[15.5px] text-slate-600 leading-[1.75]">
                        Hasil merger dari <strong class="font-semibold text-slate-900">PT Sinar Sosro</strong> (berdiri sejak 1974 sebagai produsen teh siap minum dalam kemasan botol beling pertama di dunia) dan <strong class="font-semibold text-slate-900">PT Gunung Slamat</strong> (berdiri sejak 1953 sebagai produsen teh siap saji).
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kartu 1: Profil --}}
                    <a href="{{ $aboutUrl }}" target="_blank" rel="noopener noreferrer"
                        class="group rounded-[26px] bg-white border border-slate-200/90 hover:border-[#B11116]/50 shadow-[0_10px_30px_rgba(15,23,42,0.06)] hover:shadow-[0_18px_44px_rgba(177,17,22,0.12)] overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <div class="aspect-[16/9] bg-slate-100 overflow-hidden">
                            <img src="{{ $aboutPhoto }}" alt="Profil PT Sinar Sosro Gunung Slamat"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-bold text-[#B11116]">sinarsosrogunungslamat.id/about</p>
                                <h4 class="mt-1.5 text-xl font-extrabold text-slate-950 group-hover:text-[#B11116] transition-colors">
                                    Cek profil kami selengkapnya
                                </h4>
                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                    Pelajari perjalanan merger, sejarah panjang sejak 1953, visi, serta nilai perusahaan induk kami.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-bold text-[#B11116]">
                                <span>Kunjungi halaman profil</span>
                                <span class="w-8 h-8 rounded-full bg-red-50 group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center transition-colors" aria-hidden="true">↗</span>
                            </div>
                        </div>
                    </a>

                    {{-- Kartu 2: Produk --}}
                    <a href="{{ $brandsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="group rounded-[26px] bg-white border border-slate-200/90 hover:border-[#B11116]/50 shadow-[0_10px_30px_rgba(15,23,42,0.06)] hover:shadow-[0_18px_44px_rgba(177,17,22,0.12)] overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                        <div class="aspect-[16/9] bg-slate-100 overflow-hidden">
                            <img src="{{ $productsPhoto }}" alt="Produk PT Sinar Sosro Gunung Slamat"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                        <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-bold text-[#B11116]">sinarsosrogunungslamat.id/brands</p>
                                <h4 class="mt-1.5 text-xl font-extrabold text-slate-950 group-hover:text-[#B11116] transition-colors">
                                    Cek produk kami
                                </h4>
                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                    Jelajahi rangkaian produk minuman &amp; teh unggulan: Tehbotol Sosro, Fruit Tea, S-Tee, Tebs, Prima, dan lainnya.
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-bold text-[#B11116]">
                                <span>Lihat seluruh produk</span>
                                <span class="w-8 h-8 rounded-full bg-red-50 group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center transition-colors" aria-hidden="true">↗</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
