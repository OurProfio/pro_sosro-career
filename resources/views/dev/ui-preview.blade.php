<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Desain Testimoni Guru Magang (Foto Sekolah) — Sosro Career</title>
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

        @keyframes gmProgress {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }

        .gm-progress-bar {
            transform-origin: left center;
            transform: scaleX(0);
        }

        .gm-progress-bar.is-running {
            animation: gmProgress 8000ms linear forwards;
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
    $schoolTestimonials = [
        [
            'id' => 'smk-islam-aa',
            'name' => 'Risandy Arfisyaputra',
            'role' => 'Guru / Staff Sarana Prasarana',
            'school' => 'SMK Islam AA Jakarta Barat',
            'initials' => 'RA',
            'school_photo' => asset('assets/images/cukul/cukul-briefing-pabrik.jpg'),
            'school_photo_alt' => 'Kunjungan Guru Magang SMK Islam AA Jakarta Barat di Pabrik Sosro',
            'kesan' => 'Saat mengikuti Guru Magang di Sosro sangat menyenangkan dan banyak ilmu yang saya dapat. Saya jadi lebih tahu jenis-jenis teh dan juga diajak berkeliling di Pabrik Sosro Cibitung dengan fasilitas dan teknologi yang sangat canggih.',
            'pesan' => 'Semoga program Guru Magang bisa diadakan lagi. Terima kasih.',
        ],
        [
            'id' => 'smk-tanjung-priok-1',
            'name' => 'Moh. Arif Rahmatulloh',
            'role' => 'Guru DKV',
            'school' => 'SMK Tanjung Priok 1',
            'initials' => 'MA',
            'school_photo' => asset('assets/images/cukul/cukul-tim-jas-lab.jpg'),
            'school_photo_alt' => 'Kegiatan Guru Magang SMK Tanjung Priok 1 di PT Sinar Sosro Gunung Slamat',
            'kesan' => 'Selama kami magang di Sosro, banyak informasi yang saya dapat—mulai dari bagaimana awal mula Sosro berdiri, bahan-bahan yang digunakan, hingga proses produksi menjadi minuman kemasan botol maupun kotak.',
            'pesan' => 'Jaga mutu dan bahan-bahan yang digunakan agar kesegaran dan kualitas tetap menjadi nomor 1 di Indonesia.',
        ],
    ];
@endphp

<body class="antialiased min-h-screen bg-white text-slate-900">
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('assets/images/SGS Logo-Color.webp') }}" alt="PT Sinar Sosro Gunung Slamat"
                    class="h-8 w-auto object-contain shrink-0">
                <div class="hidden sm:block h-5 w-px bg-slate-200"></div>
                <p class="text-sm font-semibold text-slate-700 truncate">
                    Preview Testimoni Guru Magang (Foto Sekolah) — 2 Sekolah (Siap 4 Sekolah)
                </p>
            </div>
            <nav class="flex items-center gap-1.5 sm:gap-2 shrink-0" aria-label="Navigasi opsi desain">
                <a href="#opsi-a"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-white bg-[#B11116] hover:bg-[#8f0d12] transition">
                    Opsi A
                </a>
                <a href="#opsi-b"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    Opsi B
                </a>
                <a href="#opsi-c"
                    class="px-3 py-1.5 rounded-full text-xs font-semibold text-slate-700 hover:text-[#B11116] hover:bg-red-50 transition">
                    Opsi C
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{-- Intro --}}
        <section class="bg-slate-50/80 border-b border-slate-200/70 py-8 sm:py-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="display-heading text-2xl sm:text-3xl font-extrabold text-slate-950">
                    3 Rekomendasi Desain Testimoni Guru Magang (Dengan Foto Sekolah)
                </h1>
                <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                    Berbeda dari Management Trainee yang menampilkan foto profil individu, testimoni Guru Magang menonjolkan <strong class="font-semibold text-slate-800">Foto Sekolah / Kegiatan Kunjungan</strong> beserta <strong class="font-semibold text-slate-800">Kesan &amp; Pesan</strong> guru. Ketiga opsi di bawah sudah dirancang agar tampil proporsional untuk 2 sekolah saat ini sekaligus siap menampung 4 sekolah nanti.
                </p>
                <p class="mt-1.5 text-xs text-slate-400">
                    *Foto sekolah pada preview ini menggunakan foto dokumentasi sementara; nanti tinggal diganti dengan foto asli masing-masing sekolah.
                </p>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- OPSI A: SPLIT SHOWCASE + TAB SEKOLAH DI BAWAH (KONSISTEN DENGAN MT)   --}}
        {{-- ===================================================================== --}}
        <section id="opsi-a" class="py-16 sm:py-20 bg-white border-b border-slate-200/80">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-5 border-b border-slate-100">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-red-50 text-[#B11116] text-xs font-bold">
                        Rekomendasi Utama — Selaras dengan MT
                    </span>
                    <h2 class="display-heading mt-2 text-xl sm:text-2xl font-extrabold text-slate-950">
                        Opsi A — Panggung Split (Foto Sekolah Kiri + Kesan &amp; Pesan Kanan + Tab Bawah)
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 max-w-2xl">
                        <strong class="text-slate-700">Prinsip IMK:</strong> <em>Internal Consistency</em> &amp; <em>Picture Superiority Effect</em>. Pola interaksinya sama persis dengan testimoni MT (tab di bawah + auto-pindah 8 detik + jeda saat hover), namun panggung utamanya membagi ruang untuk menampilkan foto sekolah berukuran besar tanpa memadatkan teks.
                    </p>
                </div>

                <div class="text-center mb-10">
                    <h3 class="display-heading text-2xl sm:text-3xl font-extrabold text-slate-950">
                        Apa Kata Guru Magang Kami?
                    </h3>
                </div>

                <div id="gmOpsiAStage" class="max-w-4xl mx-auto space-y-5">
                    <div class="relative rounded-3xl bg-[#faf9f9] border border-slate-200/90 overflow-hidden shadow-[0_10px_30px_rgba(15,23,42,0.05)]">
                        @foreach ($schoolTestimonials as $idx => $s)
                            <div id="gm-a-panel-{{ $idx }}"
                                role="tabpanel"
                                aria-labelledby="gm-a-tab-{{ $idx }}"
                                data-gm-a-panel="{{ $idx }}"
                                class="{{ $idx === 0 ? 'grid' : 'hidden' }} grid-cols-1 md:grid-cols-12">
                                {{-- Foto Sekolah (Kiri 5 Kolom) --}}
                                <div class="md:col-span-5 relative min-h-[230px] sm:min-h-[280px] md:min-h-[340px] bg-slate-200 overflow-hidden">
                                    <img src="{{ $s['school_photo'] }}" alt="{{ $s['school_photo_alt'] }}"
                                        class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/15 to-transparent"></div>
                                    <div class="absolute bottom-4 left-4 right-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-[#B11116] text-xs font-bold shadow-sm">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21a12.083 12.083 0 01-6.16-10.422L12 14z" />
                                            </svg>
                                            <span>{{ $s['school'] }}</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Konten Kesan & Pesan (Kanan 7 Kolom) --}}
                                <div class="md:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-bold text-[#B11116] mb-1.5">Kesan</p>
                                            <p class="text-sm sm:text-[15.5px] text-slate-800 leading-[1.75]">
                                                “{{ $s['kesan'] }}”
                                            </p>
                                        </div>

                                        <div class="rounded-2xl bg-white border border-red-100 px-4 py-3">
                                            <p class="text-xs font-bold text-[#B11116] mb-1">Pesan</p>
                                            <p class="text-sm text-slate-700 leading-relaxed font-medium">
                                                {{ $s['pesan'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-full bg-[#B11116] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $s['initials'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-950 truncate">{{ $s['name'] }}</p>
                                                <p class="text-xs text-slate-500 truncate">{{ $s['role'] }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" data-gm-a-prev aria-label="Sekolah sebelumnya"
                                                class="cursor-pointer w-9 h-9 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                            <button type="button" data-gm-a-next aria-label="Sekolah berikutnya"
                                                class="cursor-pointer w-9 h-9 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tab Pemilih Sekolah di Bawah (2 kolom sekarang, otomatis jadi 4 kolom saat 4 sekolah) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5" role="tablist" aria-label="Pilih sekolah Guru Magang">
                        @foreach ($schoolTestimonials as $idx => $s)
                            <button type="button"
                                role="tab"
                                id="gm-a-tab-{{ $idx }}"
                                aria-controls="gm-a-panel-{{ $idx }}"
                                aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                                data-gm-a-tab="{{ $idx }}"
                                class="gm-a-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-3.5 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 {{ $idx === 0 ? 'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]' : 'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40' }}">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $s['school_photo'] }}" alt="{{ $s['school'] }}"
                                        class="w-14 h-11 rounded-xl object-cover shrink-0 ring-2 {{ $idx === 0 ? 'ring-white/50' : 'ring-slate-100' }}">
                                    <div class="min-w-0">
                                        <p class="gm-a-tab-school text-sm font-bold truncate {{ $idx === 0 ? 'text-white' : 'text-slate-900' }}">
                                            {{ $s['school'] }}
                                        </p>
                                        <p class="gm-a-tab-teacher text-xs font-medium mt-0.5 truncate {{ $idx === 0 ? 'text-red-100' : 'text-slate-500' }}">
                                            {{ $s['name'] }}
                                        </p>
                                    </div>
                                </div>
                                <span aria-hidden="true"
                                    class="gm-progress-bar pointer-events-none absolute bottom-0 left-0 right-0 h-[3px] bg-white/75 {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}"></span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- OPSI B: KARTU BANNER FOTO SEKOLAH 2-KOLOM (SIAP 2x2 UNTUK 4 SEKOLAH)  --}}
        {{-- ===================================================================== --}}
        <section id="opsi-b" class="py-16 sm:py-20 bg-[#f8fafc] border-b border-slate-200/80">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-5 border-b border-slate-200/80">
                    <h2 class="display-heading text-xl sm:text-2xl font-extrabold text-slate-950">
                        Opsi B — Kartu Banner Foto Sekolah (2 Kolom Sejajar → Siap Grid 2×2)
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 max-w-2xl">
                        <strong class="text-slate-700">Prinsip IMK:</strong> <em>Zero-Interaction Cost</em> &amp; <em>Gestalt Common Region</em>. Semua foto sekolah dan testimoni langsung terlihat utuh tanpa perlu klik, dengan rasio foto `16:9` yang lega. Saat 2 sekolah tambahan masuk nanti, otomatis membentuk grid `2×2` yang simetris.
                    </p>
                </div>

                <div class="text-center mb-10">
                    <h3 class="display-heading text-2xl sm:text-3xl font-extrabold text-slate-950">
                        Apa Kata Guru Magang Kami?
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                    @foreach ($schoolTestimonials as $s)
                        <article class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_8px_28px_rgba(15,23,42,0.06)] overflow-hidden flex flex-col">
                            {{-- Banner Foto Sekolah 16:9 --}}
                            <div class="relative aspect-[16/9] bg-slate-200 overflow-hidden">
                                <img src="{{ $s['school_photo'] }}" alt="{{ $s['school_photo_alt'] }}"
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>
                                <div class="absolute bottom-3.5 left-4 right-4">
                                    <p class="text-white font-extrabold text-base leading-snug drop-shadow-xs">
                                        {{ $s['school'] }}
                                    </p>
                                </div>
                            </div>

                            {{-- Isi Kesan & Pesan --}}
                            <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <p class="text-sm sm:text-[15px] text-slate-700 leading-[1.75]">
                                        “{{ $s['kesan'] }}”
                                    </p>
                                    <div class="border-l-[3px] border-[#B11116] pl-3.5 py-0.5">
                                        <p class="text-xs font-bold text-[#B11116]">Pesan untuk Sosro</p>
                                        <p class="mt-0.5 text-sm text-slate-800 font-medium leading-relaxed">
                                            {{ $s['pesan'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-red-50 border border-red-100 text-[#B11116] font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ $s['initials'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-bold text-slate-950 truncate">{{ $s['name'] }}</h4>
                                        <p class="text-xs text-slate-500 truncate">{{ $s['role'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- OPSI C: EDITORIAL STRIP BERGANTIAN (FOTO SEKOLAH JADI BINTANG UTAMA)  --}}
        {{-- ===================================================================== --}}
        <section id="opsi-c" class="py-16 sm:py-20 bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-10 pb-5 border-b border-slate-100">
                    <h2 class="display-heading text-xl sm:text-2xl font-extrabold text-slate-950">
                        Opsi C — Editorial Strip Bergantian (Kiri–Kanan)
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 max-w-2xl">
                        <strong class="text-slate-700">Prinsip IMK:</strong> <em>Z-Pattern Reading Flow</em> &amp; <em>Visual Rhythm</em>. Tiap sekolah tampil lega satu baris penuh dengan posisi foto bergantian kiri–kanan, cocok bila foto sekolahnya berformat lebar (foto rombongan guru / halaman sekolah).
                    </p>
                </div>

                <div class="text-center mb-10">
                    <h3 class="display-heading text-2xl sm:text-3xl font-extrabold text-slate-950">
                        Apa Kata Guru Magang Kami?
                    </h3>
                </div>

                <div class="space-y-8">
                    @foreach ($schoolTestimonials as $idx => $s)
                        <article class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center rounded-3xl bg-slate-50/80 border border-slate-200/80 p-4 sm:p-6">
                            <div class="md:col-span-5 {{ $idx % 2 === 1 ? 'md:order-2' : '' }}">
                                <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-slate-200 shadow-sm">
                                    <img src="{{ $s['school_photo'] }}" alt="{{ $s['school_photo_alt'] }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>

                            <div class="md:col-span-7 {{ $idx % 2 === 1 ? 'md:order-1' : '' }} px-1 sm:px-3 space-y-4">
                                <span class="inline-block px-3 py-1 rounded-full bg-red-50 border border-red-100 text-[#B11116] text-xs font-bold">
                                    {{ $s['school'] }}
                                </span>

                                <p class="text-sm sm:text-base text-slate-800 leading-[1.75]">
                                    “{{ $s['kesan'] }}”
                                </p>

                                <p class="text-sm text-slate-600 leading-relaxed italic">
                                    <strong class="not-italic text-slate-900">Pesan:</strong> {{ $s['pesan'] }}
                                </p>

                                <div class="pt-3 border-t border-slate-200/80 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-[#B11116] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ $s['initials'] }}
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-950">{{ $s['name'] }}</h4>
                                        <p class="text-xs text-slate-500">{{ $s['role'] }}</p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stage = document.getElementById('gmOpsiAStage');
            const tabs = Array.from(document.querySelectorAll('[data-gm-a-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-gm-a-panel]'));

            if (stage && tabs.length && panels.length) {
                const AUTO_MS = 8000;
                const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let active = 0;
                let timer = null;
                let remaining = AUTO_MS;
                let startedAt = 0;
                let paused = false;

                const restartBars = () => {
                    tabs.forEach((tab, idx) => {
                        const bar = tab.querySelector('.gm-progress-bar');
                        if (!bar) return;
                        bar.classList.remove('is-running');
                        bar.style.animationPlayState = 'running';
                        if (idx === active && !reducedMotion) {
                            bar.classList.remove('opacity-0');
                            bar.classList.add('opacity-100');
                            void bar.offsetWidth;
                            bar.classList.add('is-running');
                            if (paused) bar.style.animationPlayState = 'paused';
                        } else {
                            bar.classList.remove('opacity-100');
                            bar.classList.add('opacity-0');
                        }
                    });
                };

                const schedule = (delay = AUTO_MS) => {
                    if (timer) {
                        clearTimeout(timer);
                        timer = null;
                    }
                    if (reducedMotion || paused) return;
                    remaining = delay;
                    startedAt = Date.now();
                    timer = setTimeout(() => setActive(active + 1), delay);
                };

                const pause = () => {
                    if (paused || reducedMotion) return;
                    paused = true;
                    if (timer) {
                        clearTimeout(timer);
                        timer = null;
                        remaining = Math.max(400, remaining - (Date.now() - startedAt));
                    }
                    const bar = tabs[active]?.querySelector('.gm-progress-bar');
                    if (bar) bar.style.animationPlayState = 'paused';
                };

                const resume = () => {
                    if (!paused || reducedMotion) return;
                    paused = false;
                    const bar = tabs[active]?.querySelector('.gm-progress-bar');
                    if (bar) bar.style.animationPlayState = 'running';
                    schedule(remaining);
                };

                const setActive = (targetIdx) => {
                    const count = tabs.length;
                    active = ((targetIdx % count) + count) % count;

                    tabs.forEach((tab, idx) => {
                        const isAct = idx === active;
                        tab.setAttribute('aria-selected', isAct ? 'true' : 'false');
                        tab.className = 'gm-a-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-3.5 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 ' + (
                            isAct
                                ? 'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]'
                                : 'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40'
                        );
                        const img = tab.querySelector('img');
                        if (img) img.className = 'w-14 h-11 rounded-xl object-cover shrink-0 ring-2 ' + (isAct ? 'ring-white/50' : 'ring-slate-100');
                        const schoolEl = tab.querySelector('.gm-a-tab-school');
                        if (schoolEl) schoolEl.className = 'gm-a-tab-school text-sm font-bold truncate ' + (isAct ? 'text-white' : 'text-slate-900');
                        const teacherEl = tab.querySelector('.gm-a-tab-teacher');
                        if (teacherEl) teacherEl.className = 'gm-a-tab-teacher text-xs font-medium mt-0.5 truncate ' + (isAct ? 'text-red-100' : 'text-slate-500');
                    });

                    panels.forEach((panel, idx) => {
                        panel.classList.toggle('hidden', idx !== active);
                        panel.classList.toggle('grid', idx === active);
                    });

                    remaining = AUTO_MS;
                    restartBars();
                    schedule(AUTO_MS);
                };

                tabs.forEach((tab) => {
                    const idx = Number(tab.dataset.gmATab);
                    tab.addEventListener('click', () => setActive(idx));
                });

                document.querySelectorAll('[data-gm-a-prev]').forEach((btn) => btn.addEventListener('click', () => setActive(active - 1)));
                document.querySelectorAll('[data-gm-a-next]').forEach((btn) => btn.addEventListener('click', () => setActive(active + 1)));

                stage.addEventListener('mouseenter', pause);
                stage.addEventListener('mouseleave', resume);
                stage.addEventListener('focusin', pause);
                stage.addEventListener('focusout', (e) => {
                    if (!stage.contains(e.relatedTarget)) resume();
                });

                restartBars();
                schedule(AUTO_MS);
            }
        });
    </script>
</body>

</html>
