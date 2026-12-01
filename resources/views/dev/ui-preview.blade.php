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
        });
    </script>
</body>

</html>
