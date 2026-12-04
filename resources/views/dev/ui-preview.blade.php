<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Jenjang Karier (Pucuk Tangga Cilik) — Sosro Career Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #ffffff;
            color: #1f2937;
        }

        .display-heading {
            letter-spacing: -0.025em;
        }

        @keyframes sosroMapPulse {
            0% {
                transform: scale(1);
                opacity: 0.7;
            }
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        .map-dot-pulse {
            transform-box: fill-box;
            transform-origin: center;
            animation: sosroMapPulse 2s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
    </style>
</head>

<body class="antialiased min-h-screen bg-white text-slate-800">
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('assets/images/SGS Logo-Color.webp') }}" alt="PT Sinar Sosro Gunung Slamat"
                    class="h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block h-5 w-px bg-slate-200"></div>
                <p class="text-sm font-semibold text-slate-700 truncate">
                    Preview Jenjang Karier — Blok Lebar + Pucuk 3 Tangga Cilik (Total 7 Anak Tangga)
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="#mt-counter"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-white bg-[#B11116] hover:bg-[#8f0d12] transition">
                    Counter MT
                </a>
                <a href="#opsi-1"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    Opsi 1
                </a>
                <a href="#opsi-2"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    Opsi 2
                </a>
            </div>
        </div>
    </nav>

    <main>
        {{-- ================= PREVIEW COUNTER MANAGEMENT TRAINEE ================= --}}
        <section id="mt-counter" class="relative w-full bg-white py-16 sm:py-22 border-b border-slate-200/80 overflow-hidden">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 mb-10 pb-5 border-b border-slate-100">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 border border-red-100 text-[#B11116] text-xs font-bold uppercase tracking-wide">
                            Animasi Angka Acak (1.5 Detik)
                        </span>
                        <h2 class="display-heading mt-2.5 text-2xl sm:text-3xl font-extrabold text-slate-900">
                            Pencapaian Management Trainee (MT)
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Angka mengacak cepat selama 1.5 detik lalu terkunci per digit di angka <strong class="text-slate-700">116</strong> (Total Lulusan MT) dan <strong class="text-slate-700">14</strong> (Total Batch).
                        </p>
                    </div>
                    <button type="button" id="replayMtCounterBtn"
                        class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-[#B11116] text-white text-xs font-bold shadow-sm transition active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Putar Ulang Animasi (1.5 dtk)
                    </button>
                </div>

                {{-- Gaya 1: Clean Editorial Split Cards --}}
                <div class="mb-10">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Gaya 1 — Kartu Minimalis (Latar Putih)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="relative rounded-3xl bg-gradient-to-br from-white to-[#fff7f7] border border-red-100 p-7 sm:p-8 shadow-[0_14px_38px_rgba(177,17,22,0.08)] overflow-hidden">
                            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-red-100/60 blur-2xl pointer-events-none"></div>
                            <div class="relative z-10 flex items-start justify-between gap-4">
                                <div>
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-red-50 text-[#B11116] text-[11px] font-bold uppercase tracking-wider">
                                        Alumni Program
                                    </span>
                                    <div class="mt-4 flex items-baseline gap-1.5">
                                        <span data-scramble-counter data-target="116" data-duration="1500"
                                            class="tabular-nums text-5xl sm:text-6xl font-extrabold text-[#B11116] tracking-tight leading-none transition-transform duration-200">
                                            000
                                        </span>
                                        <span class="text-2xl sm:text-3xl font-extrabold text-[#B11116]/75">+</span>
                                    </div>
                                    <h3 class="mt-3 text-base sm:text-lg font-bold text-slate-900">
                                        Total Lulusan Management Trainee
                                    </h3>
                                    <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-relaxed">
                                        Talenta muda yang telah lulus dan berkarier memimpin berbagai unit kerja strategis di PT Sinar Sosro Gunung Slamat.
                                    </p>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-[#B11116] text-white flex items-center justify-center shrink-0 shadow-md shadow-red-900/20">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 10L12 5 2 10l10 5 10-5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="relative rounded-3xl bg-gradient-to-br from-white to-slate-50 border border-slate-200/90 p-7 sm:p-8 shadow-[0_14px_38px_rgba(15,23,42,0.06)] overflow-hidden">
                            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-amber-100/60 blur-2xl pointer-events-none"></div>
                            <div class="relative z-10 flex items-start justify-between gap-4">
                                <div>
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[11px] font-bold uppercase tracking-wider">
                                        Rekam Jejak
                                    </span>
                                    <div class="mt-4 flex items-baseline gap-2">
                                        <span data-scramble-counter data-target="14" data-duration="1500"
                                            class="tabular-nums text-5xl sm:text-6xl font-extrabold text-slate-900 tracking-tight leading-none transition-transform duration-200">
                                            00
                                        </span>
                                        <span class="text-lg sm:text-xl font-bold text-slate-400">Batch</span>
                                    </div>
                                    <h3 class="mt-3 text-base sm:text-lg font-bold text-slate-900">
                                        Angkatan Management Trainee
                                    </h3>
                                    <p class="mt-1 text-xs sm:text-sm text-slate-500 leading-relaxed">
                                        Diselenggarakan secara konsisten dan terstruktur untuk mencetak pemimpin masa depan industri FMCG Indonesia.
                                    </p>
                                </div>
                                <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center shrink-0 shadow-md">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gaya 2: Crimson Highlight Strip Banner + Ornamen Sosro & Daun Teh --}}
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Gaya 2 — Banner Merah Sosro (Dengan Ornamen Sosro &amp; Daun Teh)</p>
                    <div class="relative rounded-3xl bg-gradient-to-r from-[#8f0c11] via-[#B11116] to-[#cf1b22] text-white p-7 sm:p-10 shadow-[0_20px_50px_rgba(177,17,22,0.28)] overflow-hidden">
                        {{-- Subtle dot pattern & soft radial glow --}}
                        <div class="pointer-events-none absolute inset-0 opacity-15"
                            style="background-image: radial-gradient(#ffffff 1.2px, transparent 1.2px); background-size: 22px 22px;">
                        </div>
                        <div class="pointer-events-none absolute -top-16 -left-16 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
                        <div class="pointer-events-none absolute -bottom-20 -right-12 w-64 h-64 rounded-full bg-black/15 blur-2xl"></div>

                        {{-- Pernak-pernik Ornamen Sosro (kiri bawah & kanan atas) --}}
                        <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                            class="pointer-events-none select-none absolute -bottom-8 -left-6 w-40 sm:w-48 object-contain opacity-[0.14] -rotate-12 brightness-200">
                        <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                            class="pointer-events-none select-none absolute -top-8 -right-6 w-36 sm:w-44 object-contain opacity-[0.12] rotate-12 brightness-200">

                        {{-- Pernak-pernik Daun Teh Halus (kiri atas & kanan bawah) --}}
                        <svg class="pointer-events-none select-none absolute top-3 left-1/3 w-20 h-20 text-white/[0.10] -rotate-12"
                            viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                            <path d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40zM16 48c6-10 16-20 28-28-10 10-20 20-26 30l-2-2z" />
                        </svg>
                        <svg class="pointer-events-none select-none absolute -bottom-3 right-1/3 w-24 h-24 text-white/[0.09] rotate-45"
                            viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                            <path d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40zM16 48c6-10 16-20 28-28-10 10-20 20-26 30l-2-2z" />
                        </svg>

                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                            <div class="md:col-span-5 text-center md:text-left">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold uppercase tracking-widest text-red-50">
                                    <svg class="w-3.5 h-3.5 text-red-100" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M19.5 4.5C13 4.5 7.5 8 5 14.5c-.6 1.6-.8 3.3-.8 5 1.7 0 3.4-.2 5-.8C15.7 16.2 19.5 11 19.5 4.5z" />
                                    </svg>
                                    Management Trainee
                                </span>
                                <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight drop-shadow-xs">
                                    Mencetak Pemimpin Masa Depan Sosro
                                </h3>
                                <p class="mt-2 text-xs sm:text-sm text-red-100/90 leading-relaxed">
                                    Program akselerasi kepemimpinan lintas fungsi PT Sinar Sosro Gunung Slamat.
                                </p>
                            </div>
                            <div class="md:col-span-7 grid grid-cols-2 gap-4 sm:gap-6">
                                <div class="relative rounded-2xl bg-white/12 backdrop-blur-md border border-white/25 px-5 py-6 text-center overflow-hidden shadow-lg shadow-red-950/15">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="pointer-events-none select-none absolute -bottom-4 -right-4 w-20 object-contain opacity-[0.14] -rotate-12 brightness-200">
                                    <svg class="pointer-events-none select-none absolute -top-2 -left-2 w-12 h-12 text-white/[0.12] rotate-12"
                                        viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                                        <path d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40z" />
                                    </svg>
                                    <div class="relative z-10 flex items-baseline justify-center gap-1">
                                        <span data-scramble-counter data-target="116" data-duration="1500"
                                            class="tabular-nums text-4xl sm:text-5xl font-extrabold text-white tracking-tight leading-none transition-transform duration-200">
                                            000
                                        </span>
                                        <span class="text-xl sm:text-2xl font-extrabold text-red-200">+</span>
                                    </div>
                                    <p class="relative z-10 mt-2 text-xs sm:text-sm font-semibold text-red-50">Total Lulusan MT</p>
                                </div>
                                <div class="relative rounded-2xl bg-white/12 backdrop-blur-md border border-white/25 px-5 py-6 text-center overflow-hidden shadow-lg shadow-red-950/15">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="pointer-events-none select-none absolute -bottom-4 -right-4 w-20 object-contain opacity-[0.14] rotate-12 brightness-200">
                                    <svg class="pointer-events-none select-none absolute -top-2 -left-2 w-12 h-12 text-white/[0.12] -rotate-12"
                                        viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                                        <path d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40z" />
                                    </svg>
                                    <div class="relative z-10 flex items-baseline justify-center gap-1.5">
                                        <span data-scramble-counter data-target="14" data-duration="1500"
                                            class="tabular-nums text-4xl sm:text-5xl font-extrabold text-white tracking-tight leading-none transition-transform duration-200">
                                            00
                                        </span>
                                    </div>
                                    <p class="relative z-10 mt-2 text-xs sm:text-sm font-semibold text-red-50">Total Batch MT</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gaya 3: Split-Flap / Digital Board --}}
                <div class="mt-10">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Gaya 3 — Split-Flap / Papan Digit (Taktil &amp; Dinamis)</p>
                    <div class="rounded-3xl bg-slate-950 text-white p-7 sm:p-10 shadow-xl border border-slate-800">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:divide-x md:divide-slate-800">
                            <div class="flex flex-col items-center md:items-start">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-red-400">Lulusan Management Trainee</span>
                                <div class="mt-4 flex items-center gap-2" data-split-flap data-target="116" data-duration="1500">
                                    @foreach (['0', '0', '0'] as $d)
                                        <div class="relative w-14 h-18 sm:w-16 sm:h-20 rounded-xl bg-gradient-to-b from-slate-800 to-slate-900 border border-slate-700/80 shadow-inner flex items-center justify-center overflow-hidden">
                                            <span data-flap-digit class="tabular-nums text-4xl sm:text-5xl font-extrabold text-white leading-none">{{ $d }}</span>
                                            <div class="pointer-events-none absolute inset-x-0 top-1/2 h-[1.5px] bg-slate-950/80"></div>
                                        </div>
                                    @endforeach
                                    <span class="ml-1 text-2xl sm:text-3xl font-extrabold text-[#ff4757]">+</span>
                                </div>
                                <p class="mt-3 text-xs text-slate-400">Total alumni MT PT Sinar Sosro Gunung Slamat</p>
                            </div>

                            <div class="flex flex-col items-center md:items-start md:pl-8">
                                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-400">Angkatan Berjalan</span>
                                <div class="mt-4 flex items-center gap-2" data-split-flap data-target="14" data-duration="1500">
                                    @foreach (['0', '0'] as $d)
                                        <div class="relative w-14 h-18 sm:w-16 sm:h-20 rounded-xl bg-gradient-to-b from-slate-800 to-slate-900 border border-slate-700/80 shadow-inner flex items-center justify-center overflow-hidden">
                                            <span data-flap-digit class="tabular-nums text-4xl sm:text-5xl font-extrabold text-amber-400 leading-none">{{ $d }}</span>
                                            <div class="pointer-events-none absolute inset-x-0 top-1/2 h-[1.5px] bg-slate-950/80"></div>
                                        </div>
                                    @endforeach
                                    <span class="ml-1.5 text-sm sm:text-base font-bold uppercase tracking-wider text-slate-400">Batch</span>
                                </div>
                                <p class="mt-3 text-xs text-slate-400">Total batch MT yang telah diselenggarakan</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gaya 4: Editorial Tipografi Besar (Clean Corporate) --}}
                <div class="mt-10">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Gaya 4 — Editorial Tipografi Bersih (Tanpa Kartu Berat)</p>
                    <div class="border-y border-slate-200 py-8 sm:py-10">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 sm:gap-0 sm:divide-x sm:divide-slate-200">
                            <div class="sm:pr-10 flex items-center gap-5">
                                <span data-scramble-counter data-target="116" data-duration="1500"
                                    class="tabular-nums text-6xl sm:text-7xl font-black text-[#B11116] tracking-tighter leading-none shrink-0 transition-transform duration-200">
                                    000
                                </span>
                                <div class="border-l-2 border-[#B11116] pl-4">
                                    <p class="text-sm sm:text-base font-extrabold text-slate-900 uppercase tracking-tight">Lulusan MT</p>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Pemimpin muda lulusan Management Trainee di berbagai lini bisnis.</p>
                                </div>
                            </div>

                            <div class="sm:pl-10 flex items-center gap-5">
                                <span data-scramble-counter data-target="14" data-duration="1500"
                                    class="tabular-nums text-6xl sm:text-7xl font-black text-slate-900 tracking-tighter leading-none shrink-0 transition-transform duration-200">
                                    00
                                </span>
                                <div class="border-l-2 border-slate-900 pl-4">
                                    <p class="text-sm sm:text-base font-extrabold text-slate-900 uppercase tracking-tight">Batch Program</p>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Angkatan Management Trainee yang sukses mencetak talenta unggul.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gaya 5: Circular Medallion / Ring Stat --}}
                <div class="mt-10">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Gaya 5 — Medali Lingkaran (Ring Progress)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="rounded-3xl bg-[#faf8f8] border border-slate-200/80 p-7 flex items-center gap-6">
                            <div class="relative w-28 h-28 shrink-0 flex items-center justify-center">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#fee2e2" stroke-width="8" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#B11116" stroke-width="8"
                                        stroke-linecap="round" stroke-dasharray="264" stroke-dashoffset="32" />
                                </svg>
                                <span data-scramble-counter data-target="116" data-duration="1500"
                                    class="absolute tabular-nums text-3xl font-black text-[#B11116] tracking-tight transition-transform duration-200">
                                    000
                                </span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#B11116]">Management Trainee</span>
                                <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">Total Lulusan MT</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    116 lulusan terbaik yang telah berkontribusi di pabrik, cabang, dan kantor pusat.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-3xl bg-[#faf8f8] border border-slate-200/80 p-7 flex items-center gap-6">
                            <div class="relative w-28 h-28 shrink-0 flex items-center justify-center">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#fef3c7" stroke-width="8" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="#D97706" stroke-width="8"
                                        stroke-linecap="round" stroke-dasharray="264" stroke-dashoffset="66" />
                                </svg>
                                <span data-scramble-counter data-target="14" data-duration="1500"
                                    class="absolute tabular-nums text-3xl font-black text-slate-900 tracking-tight transition-transform duration-200">
                                    00
                                </span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Konsistensi Program</span>
                                <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">Total Batch MT</h3>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    14 angkatan berkesinambungan membangun generasi pemimpin baru Sosro.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="w-full bg-[#faf8f8] border-b border-slate-200/70 py-14 sm:py-20 text-center px-6">
            <p class="text-xs font-semibold text-[#B11116]">Simulasi Scroll Parallax — Halaman Tentang</p>
            <h1 class="display-heading mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">
                Scroll ke bawah untuk melihat karakter menaiki tangga
            </h1>
            <p class="mt-2 text-sm text-slate-600 max-w-xl mx-auto">
                Posisi &amp; langkah kaki karakter mengikuti pergerakan scroll secara real-time saat naik, dan tetap bertahan di puncak tangga tanpa turun kembali.
            </p>
        </div>

        <section id="opsi-1" class="relative w-full bg-white py-20 sm:py-28 overflow-hidden border-b border-slate-100">
            <div class="max-w-5xl mx-auto px-5 sm:px-8 md:px-10">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-4 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-semibold text-[#B11116]">Opsi 1 — Badan Blok Menyatu Penuh + Pucuk 3 Anak Tangga Cilik</p>
                        <p class="text-xs text-slate-500 mt-0.5">Scroll perlahan melewati section ini: karakter otomatis melangkah naik mengikuti scroll.</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" data-climb-mode="1" data-mode="mid-senior"
                            class="cursor-pointer px-3 py-1.5 rounded-full bg-[#B11116] text-white text-xs font-semibold transition">
                            Mid → Senior
                        </button>
                        <button type="button" data-climb-mode="1" data-mode="all"
                            class="cursor-pointer px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                            Entry → Senior (7 Tangga)
                        </button>
                    </div>
                </div>

                <div class="relative pt-2 sm:pt-4">
                    <div class="mb-10 sm:mb-0 sm:absolute sm:top-4 sm:left-0 z-30">
                        <p class="text-lg sm:text-xl md:text-2xl font-bold text-slate-950 uppercase tracking-tight leading-none">
                            JENJANG
                        </p>
                        <h2 style="font-weight: 800;"
                            class="display-heading text-3xl sm:text-4xl md:text-[2.75rem] font-extrabold text-slate-950 uppercase tracking-tight leading-[1.02] mt-1">
                            KARIER
                        </h2>
                    </div>

                    <div class="relative pt-14 sm:pt-16" data-stair-stage="1">
                        <div data-stair-walker="1"
                            class="absolute z-30 pointer-events-none select-none w-14 sm:w-20 md:w-24 will-change-transform"
                            style="left: 0; top: 0;">
                            <svg class="w-full h-auto drop-shadow-md overflow-visible" viewBox="0 0 100 125" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="50" cy="123" rx="22" ry="3.5" fill="rgba(15, 23, 42, 0.25)" />
                                <g data-back-leg style="transform-origin: 43px 74px; will-change: transform;">
                                    <path d="M40 74 L47 74 L44 98 L37 97 Z" fill="#1e293b" />
                                    <path d="M37 97 L44 98 L41 118 L34 117 Z" fill="#334155" />
                                    <path d="M32 116 L43 118 L44 123 L28 123 C28 120 30 117 32 116 Z" fill="#090d16" />
                                    <path d="M28 122 L44 122 L44 123 L28 123 Z" fill="#1e293b" />
                                </g>
                                <g data-front-leg style="transform-origin: 53px 74px; will-change: transform;">
                                    <path d="M50 74 L58 74 L65 96 L57 97 Z" fill="#334155" />
                                    <path d="M57 97 L65 96 L68 117 L61 118 Z" fill="#1e293b" />
                                    <path d="M58 117 L71 116 L76 123 L55 123 C55 120 56 117 58 117 Z" fill="#090d16" />
                                    <path d="M55 122 L76 122 L76 123 L55 123 Z" fill="#1e293b" />
                                </g>
                                <g>
                                    <path d="M43 42 L34 56 C33 58 35 60 37 60 L44 48 Z" fill="#1e293b" />
                                    <path d="M34 56 L33 58 L37 60 L38 58 Z" fill="#ffffff" />
                                    <circle cx="35" cy="62" r="3.2" fill="#fed7aa" />
                                </g>
                                <g>
                                    <path d="M37 42 C39 38 51 36 60 39 L62 74 C57 77 46 78 39 76 L35 48 Z" fill="#1e293b" />
                                    <path d="M49 38 L54 56 L59 39 Z" fill="#f8fafc" />
                                    <path d="M47 37 L54 44 L51 45 L46 39 Z" fill="#ffffff" />
                                    <path d="M61 38 L54 44 L57 45 L62 40 Z" fill="#ffffff" />
                                    <polygon points="53,43 55,43 55.5,45 52.5,45" fill="#8f0c11" />
                                    <path d="M53 45 L55 45 L56 58 L54 62 L52 58 Z" fill="#B11116" />
                                    <path d="M46 38 L50 50 L45 53 L44 43 Z" fill="#0f172a" />
                                    <path d="M61 39 L57 52 L62 55 L63 44 Z" fill="#0f172a" />
                                    <rect x="41" y="48" width="5" height="1.5" rx="0.5" fill="#ffffff" />
                                    <path d="M52 40 C53 48 57 55 57 60" stroke="#B11116" stroke-width="1.3" stroke-linecap="round" fill="none" />
                                    <rect x="54" y="59" width="6" height="8" rx="1.2" fill="#ffffff" stroke="#cbd5e1" stroke-width="0.7" />
                                    <rect x="55" y="60.5" width="4" height="2.5" fill="#B11116" />
                                </g>
                                <g>
                                    <path d="M55 42 L64 54 L62 67 L57 63 L51 46 Z" fill="#0f172a" />
                                    <path d="M62 67 L60 69 L56 65 L57 63 Z" fill="#ffffff" />
                                    <circle cx="61" cy="70" r="3.5" fill="#fed7aa" />
                                    <rect x="52" y="70" width="22" height="15" rx="2.5" fill="#3f2314" stroke="#1f1109" stroke-width="1" />
                                    <rect x="54" y="72" width="18" height="5" rx="1" fill="#4d2c19" />
                                    <rect x="62.5" y="75" width="3" height="3" rx="0.5" fill="#fbbf24" stroke="#b45309" stroke-width="0.5" />
                                    <path d="M59 70 C59 66 65 66 65 70" stroke="#1f1109" stroke-width="2" fill="none" stroke-linecap="round" />
                                </g>
                                <g>
                                    <path d="M49 31 L55 31 L54 39 L48 38 Z" fill="#fed7aa" />
                                    <path d="M45 22 C45 14 51 11 58 12 C60 12.5 61 14 61.5 16 L65.5 21 L62 22.5 L63 25.5 L62.5 28 C59 31.5 53 32 49 32 C45.5 28 45 25 45 22 Z" fill="#fed7aa" />
                                    <ellipse cx="48.5" cy="23.5" rx="2.5" ry="3.2" fill="#fed7aa" />
                                    <path d="M44 21 C43 11 50 6.5 59 7 C63 7.5 65 10 64.5 13 C61.5 13.5 58 13.5 56.5 15.5 L53.5 17.5 L51.5 22 L48.5 20.5 C46 20.5 44.5 21.5 44 23.5 Z" fill="#090d16" />
                                    <path d="M57 16 C59.5 15 62 15.5 63.5 16.5" stroke="#090d16" stroke-width="1.4" stroke-linecap="round" fill="none" />
                                    <ellipse cx="61" cy="19" rx="1.5" ry="1.7" fill="#090d16" />
                                    <circle cx="61.5" cy="18.5" r="0.55" fill="#ffffff" />
                                    <path d="M60.5 24.5 C61.5 25.2 62.5 25 63 24.5" stroke="#b91c1c" stroke-width="1.1" stroke-linecap="round" fill="none" />
                                </g>
                            </svg>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3.5 md:gap-4 items-end">
                            <div class="relative flex flex-col justify-end">
                                <div data-step-box="1"
                                    class="w-full h-22 sm:h-28 md:h-32 rounded-t-xl sm:rounded-t-2xl bg-[#B11116] shadow-md flex items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Entry Level
                                    </span>
                                </div>
                            </div>

                            <div class="relative flex flex-col justify-end drop-shadow-md">
                                <div class="grid grid-cols-3 items-end w-full">
                                    <div data-step-box="2" class="h-4 sm:h-5 md:h-6 rounded-tl-lg sm:rounded-tl-xl bg-[#B11116]"></div>
                                    <div data-step-box="3" class="h-8 sm:h-10 md:h-12 rounded-tl-lg sm:rounded-tl-xl bg-[#B11116]"></div>
                                    <div data-step-box="4" class="h-12 sm:h-15 md:h-18 rounded-t-lg sm:rounded-t-xl bg-[#B11116]"></div>
                                </div>
                                <div class="w-full h-30 sm:h-38 md:h-44 -mt-[1px] bg-gradient-to-b from-[#B11116] to-[#980e13] flex items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Mid Level
                                    </span>
                                </div>
                            </div>

                            <div class="relative flex flex-col justify-end drop-shadow-md">
                                <div class="grid grid-cols-3 items-end w-full">
                                    <div data-step-box="5" class="h-4 sm:h-5 md:h-6 rounded-tl-lg sm:rounded-tl-xl bg-[#9e1820]"></div>
                                    <div data-step-box="6" class="h-8 sm:h-10 md:h-12 rounded-tl-lg sm:rounded-tl-xl bg-[#9e1820]"></div>
                                    <div data-step-box="7" class="h-12 sm:h-15 md:h-18 rounded-t-lg sm:rounded-t-xl bg-[#9e1820]"></div>
                                </div>
                                <div class="w-full h-46 sm:h-58 md:h-68 -mt-[1px] bg-gradient-to-b from-[#9e1820] to-[#7c0f16] flex items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Senior Level
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-8 sm:mt-10 text-slate-800 text-sm sm:text-base md:text-lg leading-relaxed font-normal text-justify sm:text-left">
                    PT Sinar Sosro Gunung Slamat berkomitmen mengembangkan karier setiap karyawan melalui program-program internal yang dirancang untuk meningkatkan kompetensi dan kesiapan talenta dalam menghadapi jenjang karier berikutnya dengan lebih percaya diri.
                </p>
            </div>
        </section>

        <section id="opsi-2" class="relative w-full bg-[#faf8f8] py-20 sm:py-28 overflow-hidden">
            <div class="max-w-5xl mx-auto px-5 sm:px-8 md:px-10">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-4 border-b border-slate-200/80">
                    <div>
                        <p class="text-xs font-semibold text-[#B11116]">Opsi 2 — Badan Blok Menyatu + Aksen Bibir Tangga Cilik 3D</p>
                        <p class="text-xs text-slate-500 mt-0.5">Scroll perlahan melewati section ini: karakter otomatis melangkah naik mengikuti scroll.</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" data-climb-mode="2" data-mode="mid-senior"
                            class="cursor-pointer px-3 py-1.5 rounded-full bg-[#9e1820] text-white text-xs font-semibold transition">
                            Mid → Senior
                        </button>
                        <button type="button" data-climb-mode="2" data-mode="all"
                            class="cursor-pointer px-3 py-1.5 rounded-full bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition">
                            Entry → Senior (7 Tangga)
                        </button>
                    </div>
                </div>

                <div class="relative pt-2 sm:pt-4">
                    <div class="mb-10 sm:mb-0 sm:absolute sm:top-4 sm:left-0 z-30">
                        <p class="text-lg sm:text-xl md:text-2xl font-bold text-slate-950 uppercase tracking-tight leading-none">
                            JENJANG
                        </p>
                        <h2 style="font-weight: 800;"
                            class="display-heading text-3xl sm:text-4xl md:text-[2.75rem] font-extrabold text-slate-950 uppercase tracking-tight leading-[1.02] mt-1">
                            KARIER
                        </h2>
                    </div>

                    <div class="relative pt-14 sm:pt-16" data-stair-stage="2">
                        <div data-stair-walker="2"
                            class="absolute z-30 pointer-events-none select-none w-14 sm:w-20 md:w-24 will-change-transform"
                            style="left: 0; top: 0;">
                            <svg class="w-full h-auto drop-shadow-md overflow-visible" viewBox="0 0 100 125" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <ellipse cx="50" cy="123" rx="22" ry="3.5" fill="rgba(15, 23, 42, 0.25)" />
                                <g data-back-leg style="transform-origin: 43px 74px; will-change: transform;">
                                    <path d="M40 74 L47 74 L44 98 L37 97 Z" fill="#1e293b" />
                                    <path d="M37 97 L44 98 L41 118 L34 117 Z" fill="#334155" />
                                    <path d="M32 116 L43 118 L44 123 L28 123 C28 120 30 117 32 116 Z" fill="#090d16" />
                                    <path d="M28 122 L44 122 L44 123 L28 123 Z" fill="#1e293b" />
                                </g>
                                <g data-front-leg style="transform-origin: 53px 74px; will-change: transform;">
                                    <path d="M50 74 L58 74 L65 96 L57 97 Z" fill="#334155" />
                                    <path d="M57 97 L65 96 L68 117 L61 118 Z" fill="#1e293b" />
                                    <path d="M58 117 L71 116 L76 123 L55 123 C55 120 56 117 58 117 Z" fill="#090d16" />
                                    <path d="M55 122 L76 122 L76 123 L55 123 Z" fill="#1e293b" />
                                </g>
                                <g>
                                    <path d="M43 42 L34 56 C33 58 35 60 37 60 L44 48 Z" fill="#1e293b" />
                                    <path d="M34 56 L33 58 L37 60 L38 58 Z" fill="#ffffff" />
                                    <circle cx="35" cy="62" r="3.2" fill="#fed7aa" />
                                </g>
                                <g>
                                    <path d="M37 42 C39 38 51 36 60 39 L62 74 C57 77 46 78 39 76 L35 48 Z" fill="#1e293b" />
                                    <path d="M49 38 L54 56 L59 39 Z" fill="#f8fafc" />
                                    <path d="M47 37 L54 44 L51 45 L46 39 Z" fill="#ffffff" />
                                    <path d="M61 38 L54 44 L57 45 L62 40 Z" fill="#ffffff" />
                                    <polygon points="53,43 55,43 55.5,45 52.5,45" fill="#8f0c11" />
                                    <path d="M53 45 L55 45 L56 58 L54 62 L52 58 Z" fill="#B11116" />
                                    <path d="M46 38 L50 50 L45 53 L44 43 Z" fill="#0f172a" />
                                    <path d="M61 39 L57 52 L62 55 L63 44 Z" fill="#0f172a" />
                                    <rect x="41" y="48" width="5" height="1.5" rx="0.5" fill="#ffffff" />
                                    <path d="M52 40 C53 48 57 55 57 60" stroke="#B11116" stroke-width="1.3" stroke-linecap="round" fill="none" />
                                    <rect x="54" y="59" width="6" height="8" rx="1.2" fill="#ffffff" stroke="#cbd5e1" stroke-width="0.7" />
                                    <rect x="55" y="60.5" width="4" height="2.5" fill="#B11116" />
                                </g>
                                <g>
                                    <path d="M55 42 L64 54 L62 67 L57 63 L51 46 Z" fill="#0f172a" />
                                    <path d="M62 67 L60 69 L56 65 L57 63 Z" fill="#ffffff" />
                                    <circle cx="61" cy="70" r="3.5" fill="#fed7aa" />
                                    <rect x="52" y="70" width="22" height="15" rx="2.5" fill="#3f2314" stroke="#1f1109" stroke-width="1" />
                                    <rect x="54" y="72" width="18" height="5" rx="1" fill="#4d2c19" />
                                    <rect x="62.5" y="75" width="3" height="3" rx="0.5" fill="#fbbf24" stroke="#b45309" stroke-width="0.5" />
                                    <path d="M59 70 C59 66 65 66 65 70" stroke="#1f1109" stroke-width="2" fill="none" stroke-linecap="round" />
                                </g>
                                <g>
                                    <path d="M49 31 L55 31 L54 39 L48 38 Z" fill="#fed7aa" />
                                    <path d="M45 22 C45 14 51 11 58 12 C60 12.5 61 14 61.5 16 L65.5 21 L62 22.5 L63 25.5 L62.5 28 C59 31.5 53 32 49 32 C45.5 28 45 25 45 22 Z" fill="#fed7aa" />
                                    <ellipse cx="48.5" cy="23.5" rx="2.5" ry="3.2" fill="#fed7aa" />
                                    <path d="M44 21 C43 11 50 6.5 59 7 C63 7.5 65 10 64.5 13 C61.5 13.5 58 13.5 56.5 15.5 L53.5 17.5 L51.5 22 L48.5 20.5 C46 20.5 44.5 21.5 44 23.5 Z" fill="#090d16" />
                                    <path d="M57 16 C59.5 15 62 15.5 63.5 16.5" stroke="#090d16" stroke-width="1.4" stroke-linecap="round" fill="none" />
                                    <ellipse cx="61" cy="19" rx="1.5" ry="1.7" fill="#090d16" />
                                    <circle cx="61.5" cy="18.5" r="0.55" fill="#ffffff" />
                                    <path d="M60.5 24.5 C61.5 25.2 62.5 25 63 24.5" stroke="#b91c1c" stroke-width="1.1" stroke-linecap="round" fill="none" />
                                </g>
                            </svg>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3.5 md:gap-4 items-end">
                            <div class="relative flex flex-col justify-end">
                                <div data-step-box="1"
                                    class="w-full h-22 sm:h-28 md:h-32 rounded-t-xl sm:rounded-t-2xl bg-gradient-to-b from-[#c8181e] to-[#a10d12] border-t-4 border-[#e5484f] shadow-md flex items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Entry Level
                                    </span>
                                </div>
                            </div>

                            <div class="relative flex flex-col justify-end drop-shadow-md">
                                <div class="grid grid-cols-3 items-end w-full">
                                    <div data-step-box="2" class="h-4 sm:h-5 md:h-6 rounded-tl-lg bg-[#bd1419] border-t-4 border-[#e03e44]"></div>
                                    <div data-step-box="3" class="h-8 sm:h-10 md:h-12 rounded-tl-lg bg-[#bd1419] border-t-4 border-[#e03e44] border-l border-white/15"></div>
                                    <div data-step-box="4" class="h-12 sm:h-15 md:h-18 rounded-t-lg bg-[#bd1419] border-t-4 border-[#e03e44] border-l border-white/15"></div>
                                </div>
                                <div class="w-full h-30 sm:h-38 md:h-44 -mt-[1px] bg-gradient-to-b from-[#bd1419] to-[#980c11] flex flex-col items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Mid Level
                                    </span>
                                    <span class="mt-1 text-[10px] sm:text-xs text-white/75 font-medium">
                                        3 tingkat pengembangan
                                    </span>
                                </div>
                            </div>

                            <div class="relative flex flex-col justify-end drop-shadow-md">
                                <div class="grid grid-cols-3 items-end w-full">
                                    <div data-step-box="5" class="h-4 sm:h-5 md:h-6 rounded-tl-lg bg-[#9e1820] border-t-4 border-[#cc333d]"></div>
                                    <div data-step-box="6" class="h-8 sm:h-10 md:h-12 rounded-tl-lg bg-[#9e1820] border-t-4 border-[#cc333d] border-l border-white/15"></div>
                                    <div data-step-box="7" class="h-12 sm:h-15 md:h-18 rounded-t-lg bg-[#9e1820] border-t-4 border-[#cc333d] border-l border-white/15"></div>
                                </div>
                                <div class="w-full h-46 sm:h-58 md:h-68 -mt-[1px] bg-gradient-to-b from-[#9e1820] to-[#7c0e15] flex flex-col items-center justify-center px-3 text-center">
                                    <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                        Senior Level
                                    </span>
                                    <span class="mt-1 text-[10px] sm:text-xs text-white/75 font-medium">
                                        3 tingkat kepemimpinan
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-8 sm:mt-10 text-slate-800 text-sm sm:text-base md:text-lg leading-relaxed font-normal text-justify sm:text-left">
                    PT Sinar Sosro Gunung Slamat berkomitmen mengembangkan karier setiap karyawan melalui program-program internal yang dirancang untuk meningkatkan kompetensi dan kesiapan talenta dalam menghadapi jenjang karier berikutnya dengan lebih percaya diri.
                </p>
            </div>
        </section>

        <div class="w-full h-72 bg-white border-t border-slate-100 flex items-center justify-center text-xs text-slate-400">
            Area ruang scroll bawah agar efek parallax Opsi 2 bisa diuji sampai puncak tangga
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const initStairStage = (id) => {
                const section = document.getElementById(`opsi-${id}`);
                const stage = document.querySelector(`[data-stair-stage="${id}"]`);
                const walker = document.querySelector(`[data-stair-walker="${id}"]`);
                const modeBtns = Array.from(document.querySelectorAll(`[data-climb-mode="${id}"]`));
                if (!section || !stage || !walker) return;

                const frontLeg = walker.querySelector('[data-front-leg]');
                const backLeg = walker.querySelector('[data-back-leg]');

                let mode = 'mid-senior';
                let currentProgress = 0;
                let targetProgress = 0;
                let rafRunning = false;

                const getPathSteps = () => {
                    const nums = mode === 'all' ? [1, 2, 3, 4, 5, 6, 7] : [4, 5, 6, 7];
                    return nums
                        .map((n) => stage.querySelector(`[data-step-box="${n}"]`))
                        .filter(Boolean);
                };

                const getPoint = (stepEl) => {
                    const sRect = stage.getBoundingClientRect();
                    const eRect = stepEl.getBoundingClientRect();
                    const wWidth = walker.offsetWidth || 80;
                    const wHeight = walker.offsetHeight || 100;
                    return {
                        x: (eRect.left - sRect.left) + (eRect.width / 2) - (wWidth / 2),
                        y: (eRect.top - sRect.top) - wHeight + 3,
                    };
                };

                const placeAtProgress = (t) => {
                    const pathSteps = getPathSteps();
                    if (pathSteps.length < 2) return;

                    const segCount = pathSteps.length - 1;
                    const scaled = Math.max(0, Math.min(segCount, t * segCount));
                    const segIdx = Math.min(segCount - 1, Math.floor(scaled));
                    const localT = scaled - segIdx;
                    const ease = localT * localT * (3 - 2 * localT);

                    const from = getPoint(pathSteps[segIdx]);
                    const to = getPoint(pathSteps[segIdx + 1]);
                    const hop = Math.sin(ease * Math.PI) * 16;
                    const x = from.x + (to.x - from.x) * ease;
                    const y = from.y + (to.y - from.y) * ease - hop;
                    const tilt = Math.sin(ease * Math.PI) * 6;

                    walker.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0) rotate(${tilt.toFixed(1)}deg)`;

                    const legPhase = Math.sin(ease * Math.PI);
                    if (frontLeg) {
                        frontLeg.style.transform = `translate3d(0, ${(-14 * legPhase).toFixed(2)}px, 0) rotate(${(-32 * legPhase).toFixed(1)}deg)`;
                    }
                    if (backLeg) {
                        backLeg.style.transform = `rotate(${(18 * legPhase).toFixed(1)}deg)`;
                    }
                };

                const computeScrollProgress = () => {
                    const rect = section.getBoundingClientRect();
                    const vh = window.innerHeight || document.documentElement.clientHeight;
                    const startY = vh * 0.78;
                    const endY = vh * 0.12;
                    const raw = (startY - rect.top) / (startY - endY);
                    return Math.max(0, Math.min(1, raw));
                };

                const animateLoop = () => {
                    const diff = targetProgress - currentProgress;
                    if (Math.abs(diff) < 0.0015 || reducedMotion) {
                        currentProgress = targetProgress;
                        placeAtProgress(currentProgress);
                        rafRunning = false;
                        return;
                    }
                    currentProgress += diff * 0.14;
                    placeAtProgress(currentProgress);
                    requestAnimationFrame(animateLoop);
                };

                const syncFromScroll = () => {
                    const nextProgress = computeScrollProgress();
                    if (nextProgress > targetProgress) {
                        targetProgress = nextProgress;
                        if (!rafRunning) {
                            rafRunning = true;
                            requestAnimationFrame(animateLoop);
                        }
                    }
                };

                modeBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        mode = btn.dataset.mode || 'mid-senior';
                        modeBtns.forEach((b) => {
                            const active = b.dataset.mode === mode;
                            b.className = active
                                ? `cursor-pointer px-3 py-1.5 rounded-full ${id === '1' ? 'bg-[#B11116]' : 'bg-[#9e1820]'} text-white text-xs font-semibold transition`
                                : 'cursor-pointer px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition';
                        });
                        placeAtProgress(currentProgress);
                    });
                });

                window.addEventListener('scroll', syncFromScroll, { passive: true });
                window.addEventListener('resize', () => {
                    const nextProgress = computeScrollProgress();
                    if (nextProgress > targetProgress) {
                        targetProgress = nextProgress;
                        currentProgress = targetProgress;
                    }
                    placeAtProgress(currentProgress);
                }, { passive: true });

                targetProgress = computeScrollProgress();
                currentProgress = targetProgress;
                placeAtProgress(currentProgress);
            };

            initStairStage('1');
            initStairStage('2');

            // ================= ANIMASI SCRAMBLE COUNTER MT (1.5 DETIK) =================
            const scrambleCounters = Array.from(document.querySelectorAll('[data-scramble-counter]'));
            const replayMtCounterBtn = document.getElementById('replayMtCounterBtn');
            const mtCounterSection = document.getElementById('mt-counter');
            const activeScrambleFrames = new WeakMap();

            const runScrambleCounter = (el) => {
                const targetStr = String(el.dataset.target || '0');
                const duration = parseInt(el.dataset.duration || '1500', 10);

                if (activeScrambleFrames.has(el)) {
                    cancelAnimationFrame(activeScrambleFrames.get(el));
                }

                if (reducedMotion) {
                    el.textContent = targetStr;
                    return;
                }

                const digits = targetStr.length;
                const startTime = performance.now();
                let lastTick = 0;

                const step = (now) => {
                    const elapsed = now - startTime;
                    const progress = Math.min(1, elapsed / duration);

                    if (progress >= 1) {
                        el.textContent = targetStr;
                        el.style.transform = 'scale(1.08)';
                        setTimeout(() => {
                            el.style.transform = 'scale(1)';
                        }, 180);
                        activeScrambleFrames.delete(el);
                        return;
                    }

                    // Slow down scramble frequency slightly as it nears completion
                    const interval = 32 + progress * 48;
                    if (now - lastTick >= interval) {
                        lastTick = now;
                        let out = '';
                        for (let i = 0; i < digits; i++) {
                            // Lock digits progressively from left to right in the final 35%
                            const lockThreshold = 0.65 + (i / digits) * 0.30;
                            if (progress >= lockThreshold) {
                                out += targetStr[i];
                            } else {
                                out += Math.floor(Math.random() * 10);
                            }
                        }
                        el.textContent = out;
                    }

                    const rafId = requestAnimationFrame(step);
                    activeScrambleFrames.set(el, rafId);
                };

                const rafId = requestAnimationFrame(step);
                activeScrambleFrames.set(el, rafId);
            };

            const splitFlapGroups = Array.from(document.querySelectorAll('[data-split-flap]'));

            const runSplitFlap = (group) => {
                const targetStr = String(group.dataset.target || '0');
                const duration = parseInt(group.dataset.duration || '1500', 10);
                const digitEls = Array.from(group.querySelectorAll('[data-flap-digit]'));

                if (activeScrambleFrames.has(group)) {
                    cancelAnimationFrame(activeScrambleFrames.get(group));
                }

                if (reducedMotion) {
                    digitEls.forEach((d, idx) => { d.textContent = targetStr[idx] ?? '0'; });
                    return;
                }

                const startTime = performance.now();
                let lastTick = 0;

                const step = (now) => {
                    const elapsed = now - startTime;
                    const progress = Math.min(1, elapsed / duration);

                    if (progress >= 1) {
                        digitEls.forEach((d, idx) => { d.textContent = targetStr[idx] ?? '0'; });
                        activeScrambleFrames.delete(group);
                        return;
                    }

                    const interval = 32 + progress * 48;
                    if (now - lastTick >= interval) {
                        lastTick = now;
                        digitEls.forEach((d, i) => {
                            const lockThreshold = 0.62 + (i / digitEls.length) * 0.32;
                            d.textContent = progress >= lockThreshold
                                ? (targetStr[i] ?? '0')
                                : String(Math.floor(Math.random() * 10));
                        });
                    }

                    const rafId = requestAnimationFrame(step);
                    activeScrambleFrames.set(group, rafId);
                };

                const rafId = requestAnimationFrame(step);
                activeScrambleFrames.set(group, rafId);
            };

            const triggerAllMtCounters = () => {
                scrambleCounters.forEach((el) => runScrambleCounter(el));
                splitFlapGroups.forEach((group) => runSplitFlap(group));
            };

            if (replayMtCounterBtn) {
                replayMtCounterBtn.addEventListener('click', triggerAllMtCounters);
            }

            if (mtCounterSection && 'IntersectionObserver' in window) {
                let playedOnce = false;
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && !playedOnce) {
                            playedOnce = true;
                            triggerAllMtCounters();
                            observer.disconnect();
                        }
                    });
                }, { threshold: 0.25 });
                observer.observe(mtCounterSection);
            } else {
                triggerAllMtCounters();
            }
        });
    </script>
</body>

</html>
