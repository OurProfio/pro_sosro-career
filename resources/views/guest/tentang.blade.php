@extends('guest.layouts.index')

@section('title', 'Tentang Kami')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .font-brand-scope,
        #beranda-tentang,
        #beranda-tentang button,
        #beranda-tentang a {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-display-title,
        #beranda-tentang h1,
        #jenjang-karier h2,
        #profil-perusahaan-induk h2,
        #proses-rekrutmen h2,
        #proses-rekrutmen h3,
        #departemen-perusahaan h2,
        #kegiatan-perusahaan h2 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            letter-spacing: -0.025em;
        }

        #jenjang-karier,
        #profil-perusahaan-induk,
        #proses-rekrutmen,
        #departemen-perusahaan,
        #kegiatan-perusahaan {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        @keyframes deptMarqueeScroll {
            0% {
                transform: translate3d(0, 0, 0);
            }

            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .dept-marquee-track {
            display: flex;
            width: max-content;
            animation: deptMarqueeScroll 55s linear infinite;
            will-change: transform;
        }

        .dept-marquee-track:hover {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .dept-marquee-track {
                animation: none;
            }
        }
    </style>

    <section id="beranda-tentang"
        class="relative w-full min-h-[560px] sm:min-h-[600px] md:min-h-[640px] lg:min-h-[680px] bg-[#B11116] overflow-hidden flex items-center pt-28 pb-14 md:pt-32 md:pb-16">

        <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tr from-[#78080c] via-[#B11116] to-[#cf1529]"></div>

            <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.16)_1px,transparent_1px)] [background-size:24px_24px] opacity-25"></div>

            <div class="absolute -top-28 right-1/4 w-[580px] md:w-[780px] h-[580px] md:h-[780px] rounded-full bg-radial from-[#ff6b35]/20 via-[#e81928]/25 to-transparent blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-[520px] md:w-[700px] h-[520px] md:h-[700px] rounded-full bg-radial from-[#590407]/70 to-transparent blur-3xl"></div>

            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="curveLayerTentang" x1="100%" y1="0%" x2="10%" y2="100%">
                        <stop offset="0%" stop-color="#e8202d" stop-opacity="0.55" />
                        <stop offset="55%" stop-color="#B11116" stop-opacity="0.8" />
                        <stop offset="100%" stop-color="#690609" stop-opacity="0.92" />
                    </linearGradient>
                    <linearGradient id="curveMainTentang" x1="85%" y1="0%" x2="0%" y2="85%">
                        <stop offset="0%" stop-color="#df1a26" stop-opacity="0.85" />
                        <stop offset="45%" stop-color="#B11116" stop-opacity="0.95" />
                        <stop offset="100%" stop-color="#73080c" stop-opacity="0.9" />
                    </linearGradient>
                    <linearGradient id="waveAccentTentang" x1="0%" y1="100%" x2="100%" y2="40%">
                        <stop offset="0%" stop-color="#8b0a0e" stop-opacity="0.9" />
                        <stop offset="50%" stop-color="#c8102e" stop-opacity="0.7" />
                        <stop offset="100%" stop-color="#df1a26" stop-opacity="0.4" />
                    </linearGradient>
                </defs>

                <path d="M1440,0 L760,0 C930,130 980,270 860,390 C740,510 520,535 280,555 C160,565 70,550 0,565 L0,600 L1440,600 Z"
                    fill="url(#curveLayerTentang)" />
                <path d="M1440,0 L920,0 C1070,120 1110,250 1000,375 C890,495 660,520 400,540 C220,554 90,535 0,550 L0,600 L1440,600 Z"
                    fill="url(#curveMainTentang)" />
                <path d="M0,495 C300,535 620,455 960,490 C1180,512 1330,475 1440,485 L1440,600 L0,600 Z"
                    fill="url(#waveAccentTentang)" opacity="0.88" />
            </svg>

            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute -right-8 top-12 md:right-8 md:top-16 w-44 sm:w-56 md:w-68 object-contain pointer-events-none select-none opacity-20 transform rotate-12">
            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute left-4 bottom-2 md:left-14 md:bottom-4 w-32 sm:w-40 md:w-48 object-contain pointer-events-none select-none opacity-15 transform -rotate-45">
        </div>

        <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 w-full">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12 items-center">

                <div class="md:col-span-6 lg:col-span-7 text-left">
                    <h1 data-i18n-key="about_hero_title" style="font-weight: 800;"
                        class="font-display-title text-2xl sm:text-3xl md:text-4xl lg:text-[3.1rem] text-white font-extrabold leading-[1.14] tracking-tight drop-shadow-md">
                        Intip Keseruan Insan Sinar Sosro Gunung Slamat
                    </h1>

                    <p data-i18n-key="about_hero_desc"
                        class="text-white/95 text-sm sm:text-base md:text-lg mt-4 md:mt-5 max-w-2xl font-normal leading-relaxed drop-shadow-sm">
                        Berlandaskan ambisi sebagai The Good Beverage Company, Sinar Sosro Gunung Slamat membuka peluang untuk tumbuh dan berkembang bersama para ahlinya.
                    </p>
                </div>

                <div class="md:col-span-6 lg:col-span-5 flex justify-center md:justify-end">
                    <div class="relative w-full max-w-md lg:max-w-lg pb-4 sm:pb-6 pl-0 sm:pl-6">
                        <div class="hidden sm:block absolute top-3 right-0 -bottom-1 left-9 rounded-3xl border border-white/25 bg-white/5 transform rotate-2 pointer-events-none"></div>

                        <div class="relative aspect-[4/3] w-full rounded-3xl overflow-hidden shadow-2xl shadow-black/40 border-2 border-white/30 bg-black/30 group z-10">
                            <img src="{{ asset('assets/images/hero-pabrik-cukul.webp') }}?v={{ @filemtime(public_path('assets/images/hero-pabrik-cukul.webp')) ?: 1 }}"
                                alt="Pabrik Perkebunan Cukul PT Sinar Sosro Gunung Slamat"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                        </div>

                        <div class="hidden sm:block relative -mt-20 -ml-2 w-48 md:w-56 rounded-2xl overflow-hidden shadow-2xl shadow-black/40 border-2 border-white/90 bg-slate-900 z-20 transform -rotate-2 transition-transform duration-500 hover:rotate-0" style="aspect-ratio: 10 / 9;">
                            <img src="{{ asset('assets/images/hero-tentang-tim.webp') }}?v={{ @filemtime(public_path('assets/images/hero-tentang-tim.webp')) ?: 1 }}"
                                alt="Kebersamaan Insan PT Sinar Sosro Gunung Slamat"
                                style="object-position: center 68%;"
                                class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="jenjang-karier" class="relative w-full bg-white py-16 sm:py-20 md:py-24 overflow-hidden">
        <div class="pointer-events-none select-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute inset-0 opacity-55"
                style="background-image: radial-gradient(rgba(177, 17, 22, 0.13) 1.5px, transparent 1.5px); background-size: 24px 24px; mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, black 18%, transparent 82%); -webkit-mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, black 18%, transparent 82%);">
            </div>

            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute -right-14 top-6 w-48 sm:w-64 object-contain opacity-[0.055] -scale-x-100 rotate-12">
            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute -left-16 bottom-6 w-48 sm:w-64 object-contain opacity-[0.05] -rotate-12">

            <svg class="hidden md:block absolute top-12 left-1/2 -translate-x-1/2 w-[960px] max-w-none h-72 opacity-35"
                viewBox="0 0 960 280" fill="none">
                <path d="M80 245 C 290 220, 520 140, 860 32" stroke="#B11116" stroke-width="1.6"
                    stroke-dasharray="6 8" stroke-linecap="round" />
                <path d="M120 262 C 340 240, 560 165, 880 62" stroke="#f59e0b" stroke-width="1.1"
                    stroke-dasharray="4 10" stroke-linecap="round" opacity="0.65" />
                <circle cx="290" cy="195" r="4" fill="#B11116" />
                <circle cx="575" cy="116" r="4" fill="#f59e0b" />
                <circle cx="860" cy="32" r="4.5" fill="#B11116" />
            </svg>

            <svg class="hidden sm:block absolute top-14 right-[16%] w-5 h-5 text-amber-500/55 animate-pulse"
                viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
            </svg>
            <svg class="hidden sm:block absolute top-32 left-[30%] w-4 h-4 text-[#B11116]/35 animate-pulse"
                viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
            </svg>
            <svg class="hidden lg:block absolute bottom-20 right-[6%] w-4 h-4 text-[#B11116]/35 animate-pulse"
                viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
            </svg>

            <svg class="hidden lg:block absolute top-28 left-[3.5%] w-11 h-11 text-[#B11116]/16 -rotate-12"
                viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M32 6 C50 16 56 38 38 58 C18 48 12 26 32 6 Z" />
                <path d="M32 14 L37 52" stroke-linecap="round" />
            </svg>
            <svg class="hidden lg:block absolute top-1/2 right-[3%] w-11 h-11 text-[#B11116]/16 rotate-18"
                viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M32 6 C50 16 56 38 38 58 C18 48 12 26 32 6 Z" />
                <path d="M32 14 L37 52" stroke-linecap="round" />
            </svg>

            <span class="hidden sm:block absolute top-24 right-[8%] w-9 h-9 rounded-full border-2 border-[#B11116]/15"></span>
            <span class="hidden sm:block absolute top-32 right-[10.5%] w-2.5 h-2.5 rounded-full bg-amber-400/60"></span>
            <span class="hidden lg:block absolute top-1/2 left-[3%] w-8 h-8 rounded-full border-2 border-amber-400/35"></span>
            <span class="hidden lg:block absolute bottom-28 left-[5%] w-3.5 h-3.5 rounded-sm border border-[#B11116]/25 rotate-45"></span>
            <span class="hidden lg:block absolute top-16 left-[42%] w-3.5 h-3.5 rounded-sm border border-amber-500/35 rotate-45"></span>
            <svg class="hidden lg:block absolute bottom-16 right-[14%] w-4 h-4 text-[#B11116]/25"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
        </div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-10">

            <div class="relative pt-2 sm:pt-4">
                <div class="mb-12 sm:mb-0 sm:absolute sm:top-4 sm:left-0 z-30">
                    <p data-i18n-key="career_path_kicker"
                        class="text-lg sm:text-xl md:text-2xl font-bold text-slate-950 tracking-tight leading-none">
                        Jenjang
                    </p>
                    <h2 data-i18n-key="career_path_title" style="font-weight: 800;"
                        class="font-display-title text-3xl sm:text-4xl md:text-[2.75rem] font-extrabold text-slate-950 tracking-tight leading-[1.02] mt-1">
                        Karier
                    </h2>
                </div>

                <div id="jenjangStairStage" class="relative pt-36 md:pt-36">
                    <div id="karakterKarierWrapper"
                        class="absolute z-30 pointer-events-none select-none w-16 sm:w-20 md:w-24 will-change-transform"
                        style="left: 0; top: 0;">
                        <svg class="w-full h-auto drop-shadow-md overflow-visible" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 240 480">
                            <defs>
                                <linearGradient id="shirtGrad" x1="0%" y1="0%" x2="100%" y2="20%">
                                    <stop offset="0%" stop-color="#ffffff" />
                                    <stop offset="65%" stop-color="#f5f5f5" />
                                    <stop offset="100%" stop-color="#e3e3e3" />
                                </linearGradient>
                                <linearGradient id="pantsGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#2c2827" />
                                    <stop offset="50%" stop-color="#3b3634" />
                                    <stop offset="100%" stop-color="#262221" />
                                </linearGradient>
                                <linearGradient id="skinGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#f7cfb0" />
                                    <stop offset="100%" stop-color="#e6b38e" />
                                </linearGradient>
                                <linearGradient id="hairGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#3a1c14" />
                                    <stop offset="100%" stop-color="#1c0b07" />
                                </linearGradient>
                            </defs>

                            <ellipse id="karakterShadow" cx="122" cy="477" rx="74" ry="8" fill="rgba(15, 23, 42, 0.24)"
                                style="transform-origin: 122px 477px; will-change: transform, opacity;" />

                            <g id="karakterLeftArm" style="transform-origin: 132px 128px; will-change: transform;">
                                <path d="M136 135 L156 185 L204 228 C210 232 218 235 222 241 C224 244 221 247 217 246 L207 243 L214 252 C215 255 212 257 209 255 L199 246 L195 252 C192 254 189 251 190 247 L193 239 L144 196 L124 146 Z" fill="url(#skinGrad)" />
                                <path d="M148 182 Q153 186 157 183" fill="none" stroke="#d49c76" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M128 115 C140 120 150 132 157 148 L138 158 L122 132 Z" fill="#e5e5e5" />
                            </g>

                            <g id="karakterBackLeg" style="transform-origin: 110px 236px; will-change: transform;">
                                <polygon points="78,438 99,438 98,452 77,451" fill="#e8b895" />
                                <path d="M84 236 L124 238 L113 338 L101 441 L74 441 L82 336 Z" fill="#292524" />
                                <path d="M82 336 Q97 339 112 337" fill="none" stroke="#1d1a19" stroke-width="2" />
                                <g id="left-shoe">
                                    <path d="M72 472 L139 472 C141 476 138 479 133 479 L72 479 Z" fill="#b88e68" />
                                    <path d="M73 448 L85 448 L98 446 L135 462 C140 465 141 471 136 472 L72 472 Z" fill="#f2dec4" />
                                    <path d="M73 453 L80 453 L80 472 L72 472 Z" fill="#b88e68" />
                                    <path d="M97 446 L116 453 L113 459 L94 452 Z" fill="#c81e3a" />
                                    <line x1="100" y1="448" x2="98" y2="453" stroke="#f7e8d4" stroke-width="1.5" />
                                    <line x1="105" y1="450" x2="103" y2="455" stroke="#f7e8d4" stroke-width="1.5" />
                                    <line x1="110" y1="452" x2="108" y2="457" stroke="#f7e8d4" stroke-width="1.5" />
                                    <circle cx="80" cy="462" r="5.5" fill="#c81e3a" />
                                    <circle cx="80" cy="462" r="2.2" fill="none" stroke="#f2dec4" stroke-width="1" />
                                </g>
                            </g>

                            <g id="karakterFrontLeg" style="transform-origin: 112px 235px; will-change: transform;">
                                <polygon points="170,438 190,435 193,449 171,451" fill="url(#skinGrad)" />
                                <path d="M81 232 L145 235 L166 335 L193 438 L163 443 L130 342 L82 252 Z" fill="url(#pantsGrad)" />
                                <path d="M112 245 L146 338 L174 439" fill="none" stroke="#47413f" stroke-width="2" opacity="0.6" />
                                <g id="right-shoe">
                                    <path d="M169 472 L236 472 C238 476 235 479 230 479 L169 479 Z" fill="#b88e68" />
                                    <path d="M170 448 L182 448 L195 446 L232 462 C237 465 238 471 233 472 L169 472 Z" fill="#f2dec4" />
                                    <path d="M170 453 L177 453 L177 472 L169 472 Z" fill="#b88e68" />
                                    <path d="M194 446 L213 453 L210 459 L191 452 Z" fill="#c81e3a" />
                                    <line x1="197" y1="448" x2="195" y2="453" stroke="#f7e8d4" stroke-width="1.5" />
                                    <line x1="202" y1="450" x2="200" y2="455" stroke="#f7e8d4" stroke-width="1.5" />
                                    <line x1="207" y1="452" x2="205" y2="457" stroke="#f7e8d4" stroke-width="1.5" />
                                    <circle cx="177" cy="462" r="5.5" fill="#c81e3a" />
                                    <circle cx="177" cy="462" r="2.2" fill="none" stroke="#f2dec4" stroke-width="1" />
                                </g>
                            </g>

                            <g id="karakterUpperBody" style="transform-origin: 112px 235px; will-change: transform;">
                                <g id="torso">
                                    <path d="M95 85 L133 102 C142 110 144 128 144 152 L148 232 C126 239 98 239 79 232 L84 148 C84 122 86 98 95 85 Z" fill="url(#shirtGrad)" />
                                    <path d="M84 148 L96 146 L94 235 L79 232 Z" fill="#e6e6e6" opacity="0.65" />
                                    <rect x="102" y="122" width="19" height="4" rx="1" fill="#dcd6d0" />
                                </g>

                                <g id="head-group">
                                    <path d="M107 62 L131 70 L127 98 L98 85 Z" fill="url(#skinGrad)" />
                                    <path d="M107 63 L131 70 L129 80 Q116 76 105 69 Z" fill="#d9a17b" />
                                    <path d="M104 20 C122 14 144 20 148 36 L151 47 L156 54 C157 57 154 59 150 60 L149 71 C148 77 142 80 134 79 L115 72 C104 67 98 53 100 36 Z" fill="url(#skinGrad)" />
                                    <path d="M103 68 C92 59 86 42 88 26 C90 12 104 3 121 3 C133 3 145 7 153 5 C154 11 151 17 146 21 C141 24 134 22 128 23 C124 24 123 30 122 36 C120 42 116 44 114 41 C111 36 105 36 104 43 C103 49 107 55 111 58 L107 68 Z" fill="url(#hairGrad)" />
                                    <path d="M112 40 C106 39 103 45 105 52 C107 58 112 60 116 57" fill="#f5caa8" stroke="#dfa882" stroke-width="1.2" />
                                    <path d="M111 45 C108 46 108 51 111 53" fill="none" stroke="#d49a73" stroke-width="1.2" stroke-linecap="round" />
                                </g>

                                <g id="collar-and-lanyard">
                                    <path d="M98 78 L131 92 L127 104 L94 88 Z" fill="#ebebeb" />
                                    <path d="M98 78 L119 98 L108 106 L93 88 Z" fill="#f7f7f7" stroke="#dcdcdc" stroke-width="0.8" />
                                    <path d="M131 92 L136 101 L126 105 L122 98 Z" fill="#ededed" stroke="#dcdcdc" stroke-width="0.8" />
                                    <g id="karakterLanyard" style="transform-origin: 118px 92px; will-change: transform;">
                                        <path d="M96 87 L133 148 L137 148 L100 89 Z" fill="#e07b28" />
                                        <path d="M128 96 L138 148 L134 148 L125 98 Z" fill="#f28c33" />
                                        <rect x="132" y="146" width="6" height="5" rx="1" fill="#b5b5b5" />
                                        <rect x="127" y="151" width="16" height="26" rx="2" fill="#d6d2ce" />
                                        <rect x="128" y="150" width="15" height="25" rx="1.5" fill="#f4f2f0" stroke="#cfcac4" stroke-width="0.8" />
                                    </g>
                                </g>

                                <g id="karakterRightArm" style="transform-origin: 84px 112px; will-change: transform;">
                                    <path d="M62 162 L85 170 L72 224 L61 258 C61 264 60 272 57 278 C55 281 51 280 51 276 L52 267 L47 278 C45 280 42 278 43 274 L47 262 L41 271 C39 273 36 270 38 266 L44 252 L53 216 Z" fill="url(#skinGrad)" />
                                    <path d="M68 218 Q74 221 78 218" fill="none" stroke="#d49c76" stroke-width="1.5" stroke-linecap="round" />
                                    <path d="M95 96 C81 104 68 128 57 161 L83 171 C92 146 98 124 100 106 Z" fill="url(#shirtGrad)" />
                                    <path d="M57 161 L83 171 L81 176 L55 166 Z" fill="#dcdcdc" />
                                </g>
                            </g>
                        </svg>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3.5 md:gap-4 items-end">
                        <div id="stepEntryLevel" class="relative flex flex-col justify-end">
                            <div data-jenjang-step="1"
                                class="w-full h-22 sm:h-28 md:h-32 rounded-t-xl sm:rounded-t-2xl bg-gradient-to-b from-[#c8181e] to-[#a10d12] border-t-4 border-[#e5484f] shadow-md flex items-center justify-center px-1.5 sm:px-3 text-center">
                                <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                    Entry Level
                                </span>
                            </div>
                        </div>

                        <div class="relative flex flex-col justify-end drop-shadow-md">
                            <div class="grid grid-cols-3 items-end w-full">
                                <div data-jenjang-step="2" class="h-4 sm:h-5 md:h-6 rounded-tl-lg bg-[#bd1419] border-t-4 border-[#e03e44]"></div>
                                <div data-jenjang-step="3" class="h-8 sm:h-10 md:h-12 rounded-tl-lg bg-[#bd1419] border-t-4 border-[#e03e44]"></div>
                                <div data-jenjang-step="4" class="h-12 sm:h-15 md:h-18 rounded-t-lg bg-[#bd1419] border-t-4 border-[#e03e44]"></div>
                            </div>
                            <div class="w-full h-30 sm:h-38 md:h-44 -mt-[1px] bg-gradient-to-b from-[#bd1419] to-[#980c11] flex flex-col items-center justify-center px-1.5 sm:px-3 text-center">
                                <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                    Mid Level
                                </span>
                                <span class="mt-1 text-[11px] sm:text-xs text-white/85 font-medium leading-tight break-words">
                                    3 tingkat pengembangan
                                </span>
                            </div>
                        </div>

                        <div class="relative flex flex-col justify-end drop-shadow-md">
                            <div class="grid grid-cols-3 items-end w-full">
                                <div data-jenjang-step="5" class="h-4 sm:h-5 md:h-6 rounded-tl-lg bg-[#9e1820] border-t-4 border-[#cc333d]"></div>
                                <div data-jenjang-step="6" class="h-8 sm:h-10 md:h-12 rounded-tl-lg bg-[#9e1820] border-t-4 border-[#cc333d]"></div>
                                <div data-jenjang-step="7" class="h-12 sm:h-15 md:h-18 rounded-t-lg bg-[#9e1820] border-t-4 border-[#cc333d]"></div>
                            </div>
                            <div class="w-full h-46 sm:h-58 md:h-68 -mt-[1px] bg-gradient-to-b from-[#9e1820] to-[#7c0e15] flex flex-col items-center justify-center px-1.5 sm:px-3 text-center">
                                <span class="text-white font-bold text-xs sm:text-base md:text-xl tracking-tight leading-tight">
                                    Senior Level
                                </span>
                                <span class="mt-1 text-[11px] sm:text-xs text-white/85 font-medium leading-tight break-words">
                                    3 tingkat kepemimpinan
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p data-i18n-key="career_path_desc"
                class="mt-8 sm:mt-10 text-slate-800 text-sm sm:text-base md:text-lg leading-relaxed font-normal text-left">
                PT Sinar Sosro Gunung Slamat berkomitmen mengembangkan karier setiap karyawan melalui program-program internal yang dirancang untuk meningkatkan kompetensi dan kesiapan talenta dalam menghadapi jenjang karier berikutnya dengan lebih percaya diri.
            </p>

        </div>
    </section>

    <section id="profil-perusahaan-induk" class="relative w-full bg-white py-10 sm:py-14 md:py-16 overflow-hidden">
        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 md:px-10">
            <div class="relative rounded-[32px] bg-gradient-to-br from-[#fff5f5] via-[#fef2f2] to-[#fff8f8] border border-red-200/70 shadow-[0_18px_48px_rgba(177,17,22,0.08)] py-7 px-6 sm:py-9 sm:px-12 md:py-11 md:px-16 lg:px-20 overflow-hidden">
                <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                    class="pointer-events-none select-none absolute -top-10 -right-10 w-44 sm:w-52 object-contain opacity-[0.06] rotate-12">

            {{-- Header Editorial --}}
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-end mb-8 sm:mb-9">
                <div class="lg:col-span-5">
                    <h2 style="font-weight: 800;"
                        class="font-display-title text-2xl sm:text-[2rem] font-extrabold text-slate-950 leading-[1.15]">
                        PT Sinar Sosro Gunung Slamat
                    </h2>
                </div>

                <div class="lg:col-span-7">
                    <p class="text-sm sm:text-[15.5px] text-slate-600 leading-[1.8] text-left">
                        Didirikan pada tanggal 1 Desember 2024, PT Sinar Sosro Gunung Slamat merupakan hasil merger dari PT Sinar Sosro (berdiri sejak tahun 1974 sebagai produsen teh siap minum dalam kemasan botol beling pertama di dunia) dan PT Gunung Slamat (berdiri sejak tahun 1953 sebagai produsen teh siap saji).
                    </p>
                </div>
            </div>

            {{-- 2 Kartu Portal Besar ke Situs Induk --}}
            <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kartu 1: Profil Perusahaan (/about) --}}
                <a href="https://www.sinarsosrogunungslamat.id/about" target="_blank" rel="noopener noreferrer"
                    class="group relative rounded-[26px] overflow-hidden min-h-[220px] sm:min-h-[240px] sm:max-h-[280px] flex flex-col justify-between p-5 sm:p-7 shadow-[0_16px_42px_rgba(15,23,42,0.10)] ring-1 ring-slate-900/5 hover:ring-2 hover:ring-[#B11116]/60 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                    <img src="{{ asset('assets/images/profil-sgs-signage.webp') }}" alt="Profil PT Sinar Sosro Gunung Slamat"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/50 to-slate-950/20 transition-opacity duration-300 group-hover:via-slate-950/58"></div>

                    <div class="relative z-10 flex items-center justify-end gap-3">
                        <span class="w-11 h-11 rounded-full bg-white text-[#B11116] group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center shrink-0 shadow-lg transition-all duration-200 group-hover:scale-105" aria-hidden="true">
                            <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                            </svg>
                        </span>
                    </div>

                    <div class="relative z-10 pt-8 space-y-3">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                                Cek profil kami selengkapnya
                            </h3>
                            <p class="mt-1.5 text-xs sm:text-sm text-white/85 leading-relaxed max-w-[40ch]">
                                Pelajari perjalanan merger, sejarah panjang sejak 1953, visi, serta komitmen perusahaan kami.
                            </p>
                        </div>
                    </div>
                </a>

                {{-- Kartu 2: Produk Kami (/brands) --}}
                <a href="https://www.sinarsosrogunungslamat.id/brands" target="_blank" rel="noopener noreferrer"
                    class="group relative rounded-[26px] overflow-hidden min-h-[220px] sm:min-h-[240px] sm:max-h-[280px] flex flex-col justify-between p-5 sm:p-7 shadow-[0_16px_42px_rgba(177,17,22,0.14)] ring-1 ring-slate-900/5 hover:ring-2 hover:ring-[#B11116]/60 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                    <img src="{{ asset('assets/images/produk sosro.webp') }}" alt="Produk PT Sinar Sosro Gunung Slamat"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#58070a]/96 via-[#7a0a0f]/58 to-slate-950/20 transition-opacity duration-300 group-hover:via-[#7a0a0f]/65"></div>

                    <div class="relative z-10 flex items-center justify-end gap-3">
                        <span class="w-11 h-11 rounded-full bg-white text-[#B11116] group-hover:bg-[#B11116] group-hover:text-white flex items-center justify-center shrink-0 shadow-lg transition-all duration-200 group-hover:scale-105" aria-hidden="true">
                            <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                            </svg>
                        </span>
                    </div>

                    <div class="relative z-10 pt-8 space-y-3">
                        <div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-white leading-snug">
                                Cek produk kami
                            </h3>
                            <p class="mt-1.5 text-xs sm:text-sm text-white/85 leading-relaxed max-w-[40ch]">
                                Jelajahi seluruh rangkaian minuman &amp; teh kebanggaan PT Sinar Sosro Gunung Slamat.
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            </div>
        </div>
    </section>

    @php
        $recruitmentSlides = [
            [
                'key' => 'pro-hire',
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Seleksi CV',
                        'title_i18n' => 'step_cv_title',
                        'desc' => 'Penilaian kesesuaian kualifikasi kandidat dengan posisi yang dilamar.',
                        'desc_i18n' => 'step_cv_desc',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Psikotes',
                        'title_i18n' => 'step_psy_title',
                        'desc' => 'Pengukuran aspek psikologis dan kemampuan kognitif kandidat.',
                        'desc_i18n' => 'step_psy_desc',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Wawancara',
                        'title_i18n' => 'step_int_title',
                        'desc' => 'Pendalaman kompetensi, motivasi, dan kesesuaian kandidat.',
                        'desc_i18n' => 'step_int_desc',
                    ],
                    [
                        'number' => 4,
                        'title' => 'MCU',
                        'title_i18n' => 'step_mcu_title',
                        'desc' => 'Medical Check-Up, pemeriksaan kesehatan untuk memastikan kesiapan kerja.',
                        'desc_i18n' => 'step_mcu_desc',
                    ],
                    [
                        'number' => 5,
                        'title' => 'Orientasi Kerja',
                        'title_i18n' => 'step_onboard_title',
                        'desc' => 'Proses pengenalan dan penyesuaian karyawan baru dengan perusahaan.',
                        'desc_i18n' => 'step_onboard_desc',
                    ],
                ],
            ],
            [
                'key' => 'management-trainee',
                'steps' => [
                    [
                        'number' => 1,
                        'title' => 'Seleksi CV',
                        'title_i18n' => 'step_cv_title',
                        'desc' => 'Penilaian kesesuaian kualifikasi kandidat dengan posisi yang dilamar.',
                        'desc_i18n' => 'step_cv_desc',
                    ],
                    [
                        'number' => 2,
                        'title' => 'Psikotes',
                        'title_i18n' => 'step_psy_title',
                        'desc' => 'Pengukuran aspek psikologis dan kemampuan kognitif kandidat.',
                        'desc_i18n' => 'step_psy_desc',
                    ],
                    [
                        'number' => 3,
                        'title' => 'Form Biodata',
                        'title_i18n' => 'step_biodata_title',
                        'desc' => 'Pengumpulan data diri sebagai kelengkapan administrasi.',
                        'desc_i18n' => 'step_biodata_desc',
                    ],
                    [
                        'number' => 4,
                        'title' => 'Wawancara',
                        'title_i18n' => 'step_int_title',
                        'desc' => 'Pendalaman kompetensi, motivasi, dan kesesuaian kandidat.',
                        'desc_i18n' => 'step_int_desc',
                    ],
                    [
                        'number' => 5,
                        'title' => 'Studi Kasus',
                        'title_i18n' => 'step_case_title',
                        'desc' => 'Evaluasi kemampuan analisis dan pemecahan masalah.',
                        'desc_i18n' => 'step_case_desc',
                    ],
                    [
                        'number' => 6,
                        'title' => 'MCU',
                        'title_i18n' => 'step_mcu_title',
                        'desc' => 'Medical Check-Up, pemeriksaan kesehatan untuk memastikan kesiapan kerja.',
                        'desc_i18n' => 'step_mcu_desc',
                    ],
                    [
                        'number' => 7,
                        'title' => 'Orientasi Kerja',
                        'title_i18n' => 'step_onboard_title',
                        'desc' => 'Proses pengenalan dan penyesuaian karyawan baru dengan perusahaan.',
                        'desc_i18n' => 'step_onboard_desc',
                    ],
                ],
            ],
        ];
    @endphp

    <section id="proses-rekrutmen"
        class="relative w-full bg-white text-white pt-48 sm:pt-56 md:pt-68 pb-16 sm:pb-20 md:pb-24 overflow-hidden">

        <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
            <div class="sm:hidden absolute inset-x-0 top-36 bottom-0 bg-[#B11116]"></div>
            <img src="{{ asset('assets/images/rekrutmen-wave-figma.webp') }}" alt=""
                class="absolute top-0 -left-[1%] w-[102%] h-[155%] sm:h-[165%] md:h-[175%] max-w-none object-fill -scale-y-100">
            <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-[#B11116] via-[#B11116]/75 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-10">

            <div class="flex items-center justify-between gap-4 sm:gap-6 mb-6 sm:mb-14">
                <div class="shrink-0">
                    <h2 data-i18n-key="recruitment_kicker" style="font-weight: 800;"
                        class="font-display-title text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight leading-none">
                        Proses
                    </h2>
                    <p data-i18n-key="recruitment_title"
                        class="text-base sm:text-xl md:text-2xl font-bold tracking-tight leading-tight mt-0.5 text-white/95">
                        Rekrutmen
                    </p>
                </div>

                <div class="h-[1.5px] bg-white/80 flex-1"></div>

                <div class="hidden sm:block shrink-0 text-right">
                    <button type="button" data-recruitment-target="0"
                        class="recruitment-track-label cursor-pointer text-lg sm:text-xl md:text-2xl font-extrabold tracking-tight leading-tight text-white transition-opacity duration-300">
                        Pro-Hire
                    </button>
                    <button type="button" data-recruitment-target="1"
                        class="recruitment-track-label hidden cursor-pointer text-base sm:text-xl md:text-2xl font-extrabold tracking-tight leading-tight text-right text-white transition-opacity duration-300">
                        Management<br>Trainee
                    </button>
                </div>
            </div>

            <div class="sm:hidden flex items-center gap-1.5 p-1 rounded-full bg-white/15 border border-white/25 mb-8">
                <button type="button" data-recruitment-target="0" data-recruitment-pill="0"
                    class="flex-1 min-h-[44px] px-3 rounded-full text-xs font-bold transition bg-white text-[#B11116] shadow-xs cursor-pointer">
                    Pro-Hire
                </button>
                <button type="button" data-recruitment-target="1" data-recruitment-pill="1"
                    class="flex-1 min-h-[44px] px-3 rounded-full text-xs font-bold transition text-white/90 hover:bg-white/10 cursor-pointer">
                    Management Trainee
                </button>
            </div>

            <div class="relative" id="recruitmentSlider">

                <button type="button" id="recruitmentPrevBtn" aria-label="Tahapan Sebelumnya"
                    class="hidden sm:flex opacity-0 pointer-events-none cursor-pointer absolute left-0 sm:left-2 md:left-4 top-1/2 -translate-y-1/2 z-30 items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full text-white hover:bg-white/15 transition-all duration-300 active:scale-90">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button type="button" id="recruitmentNextBtn" aria-label="Tahapan Berikutnya"
                    class="hidden sm:flex opacity-100 cursor-pointer absolute right-0 sm:right-2 md:right-4 top-1/2 -translate-y-1/2 z-30 items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-full text-white hover:bg-white/15 transition-all duration-300 active:scale-90">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <div class="max-w-3xl mx-auto px-1 sm:px-14">
                    @foreach ($recruitmentSlides as $slideIndex => $slide)
                        <div class="recruitment-slide {{ $slideIndex === 0 ? 'block opacity-100' : 'hidden opacity-0' }} transition-all duration-300 ease-out"
                            data-recruitment-slide="{{ $slideIndex }}">
                            <div class="flex flex-col">
                                @foreach ($slide['steps'] as $step)
                                    @php
                                        $isOdd = $step['number'] % 2 !== 0;
                                        $lineClass = $loop->first
                                            ? 'top-[24px] bottom-0'
                                            : ($loop->last
                                                ? 'top-0 h-[24px]'
                                                : 'top-0 bottom-0');
                                    @endphp

                                    <div class="grid grid-cols-[24px_1fr] sm:grid-cols-[1fr_40px_1fr] items-stretch">

                                        <div class="col-start-1 row-start-1 sm:col-start-2 relative flex justify-center">
                                            <span class="absolute left-1/2 -translate-x-1/2 w-[2.5px] bg-white {{ $lineClass }}"></span>
                                            <span class="relative z-10 mt-[17px] w-3.5 h-3.5 rounded-full bg-white shadow-xs shrink-0"></span>
                                        </div>

                                        <div class="col-start-2 row-start-1 pl-4 {{ $loop->last ? 'pb-2' : 'pb-7 sm:pb-9' }} {{ $isOdd ? 'sm:col-start-1 sm:pl-0 sm:pr-5' : 'sm:col-start-3 sm:pl-5' }}">
                                            <div class="flex items-start gap-3 sm:gap-4 {{ $isOdd ? 'sm:flex-row-reverse sm:text-right' : 'text-left' }}">
                                                <span class="text-3xl sm:text-4xl font-extrabold text-white leading-none pt-1 shrink-0 select-none">
                                                    {{ $step['number'] }}
                                                </span>
                                                <div class="max-w-xs {{ $isOdd ? 'sm:ml-auto' : '' }}">
                                                    <h3 data-i18n-key="{{ $step['title_i18n'] }}"
                                                        class="text-base sm:text-lg font-bold text-white leading-snug">
                                                        {{ $step['title'] }}
                                                    </h3>
                                                    <p data-i18n-key="{{ $step['desc_i18n'] }}"
                                                        class="text-xs sm:text-sm text-white/90 leading-relaxed mt-1">
                                                        {{ $step['desc'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

            <div class="flex items-center justify-center gap-2.5 mt-10 sm:mt-12" id="recruitmentDots">
                <button type="button"
                    class="recruitment-dot w-2.5 h-2.5 rounded-full bg-white scale-110 transition-all duration-300 cursor-pointer"
                    data-recruitment-target="0" aria-label="Proses Rekrutmen Pro-Hire"></button>
                <button type="button"
                    class="recruitment-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/75 transition-all duration-300 cursor-pointer"
                    data-recruitment-target="1" aria-label="Proses Rekrutmen Management Trainee"></button>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slider = document.getElementById('recruitmentSlider');
            if (!slider) return;

            const slides = document.querySelectorAll('.recruitment-slide');
            const dots = document.querySelectorAll('.recruitment-dot');
            const labels = document.querySelectorAll('.recruitment-track-label');
            const pills = document.querySelectorAll('[data-recruitment-pill]');
            const prevBtn = document.getElementById('recruitmentPrevBtn');
            const nextBtn = document.getElementById('recruitmentNextBtn');

            const isCoarsePointer = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
            let currentIdx = 0;
            const autoAdvanceDelayMs = 10000;
            let autoAdvanceTimer = null;

            function showSlide(targetIdx) {
                if (targetIdx < 0 || targetIdx >= slides.length || targetIdx === currentIdx) {
                    return;
                }

                const outgoing = slides[currentIdx];
                const incoming = slides[targetIdx];

                outgoing.classList.remove('opacity-100');
                outgoing.classList.add('opacity-0');
                setTimeout(() => {
                    outgoing.classList.add('hidden');
                    outgoing.classList.remove('block');

                    incoming.classList.remove('hidden');
                    incoming.classList.add('block');
                    requestAnimationFrame(() => {
                        incoming.classList.remove('opacity-0');
                        incoming.classList.add('opacity-100');
                    });
                }, 150);

                currentIdx = targetIdx;

                // Update track label header (PRO-HIRE / MANAGEMENT TRAINEE)
                labels.forEach((label, idx) => {
                    label.classList.toggle('hidden', idx !== currentIdx);
                });

                pills.forEach((pill, idx) => {
                    const active = idx === currentIdx;
                    pill.classList.toggle('bg-white', active);
                    pill.classList.toggle('text-[#B11116]', active);
                    pill.classList.toggle('shadow-xs', active);
                    pill.classList.toggle('text-white/90', !active);
                    pill.classList.toggle('hover:bg-white/10', !active);
                });

                // Update dots
                dots.forEach((dot, idx) => {
                    if (idx === currentIdx) {
                        dot.classList.remove('bg-white/40', 'hover:bg-white/75');
                        dot.classList.add('bg-white', 'scale-110');
                    } else {
                        dot.classList.remove('bg-white', 'scale-110');
                        dot.classList.add('bg-white/40', 'hover:bg-white/75');
                    }
                });

                // Update arrows visibility
                if (prevBtn) {
                    prevBtn.classList.toggle('opacity-0', currentIdx === 0);
                    prevBtn.classList.toggle('pointer-events-none', currentIdx === 0);
                    prevBtn.classList.toggle('opacity-100', currentIdx > 0);
                }

                if (nextBtn) {
                    const isLast = currentIdx === slides.length - 1;
                    nextBtn.classList.toggle('opacity-0', isLast);
                    nextBtn.classList.toggle('pointer-events-none', isLast);
                    nextBtn.classList.toggle('opacity-100', !isLast);
                }
            }

            function startAutoAdvance() {
                stopAutoAdvance();
                if (isCoarsePointer) return;
                autoAdvanceTimer = setInterval(() => {
                    const nextIdx = (currentIdx + 1) % slides.length;
                    showSlide(nextIdx);
                }, autoAdvanceDelayMs);
            }

            function stopAutoAdvance() {
                if (autoAdvanceTimer) {
                    clearInterval(autoAdvanceTimer);
                    autoAdvanceTimer = null;
                }
            }

            function goToSlideManual(targetIdx) {
                showSlide(targetIdx);
                startAutoAdvance();
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => goToSlideManual(currentIdx - 1));
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => goToSlideManual(currentIdx + 1));
            }

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    const idx = Number(dot.getAttribute('data-recruitment-target'));
                    goToSlideManual(idx);
                });
            });

            // Klik label jalur di kanan atas atau pill mobile untuk berganti jalur langsung
            [...labels, ...pills].forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = Number(btn.getAttribute('data-recruitment-target'));
                    goToSlideManual(Number.isFinite(idx) ? idx : (currentIdx === 0 ? 1 : 0));
                });
            });

            // Dukungan swipe pada layar sentuh
            let touchStartX = 0;
            slider.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoAdvance();
            }, { passive: true });

            slider.addEventListener('touchend', (e) => {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 45) {
                    if (diff < 0) goToSlideManual(currentIdx + 1);
                    else goToSlideManual(currentIdx - 1);
                } else {
                    startAutoAdvance();
                }
            }, { passive: true });

            startAutoAdvance();

            (function () {
                const section = document.getElementById('jenjang-karier');
                const stage = document.getElementById('jenjangStairStage');
                const wrapper = document.getElementById('karakterKarierWrapper');
                const frontLeg = document.getElementById('karakterFrontLeg');
                const backLeg = document.getElementById('karakterBackLeg');
                const leftArm = document.getElementById('karakterLeftArm');
                const rightArm = document.getElementById('karakterRightArm');
                const upperBody = document.getElementById('karakterUpperBody');
                const lanyard = document.getElementById('karakterLanyard');
                const shadow = document.getElementById('karakterShadow');

                if (!section || !stage || !wrapper) return;

                const pathSteps = [2, 3, 4, 5, 6, 7]
                    .map((n) => stage.querySelector(`[data-jenjang-step="${n}"]`))
                    .filter(Boolean);
                if (pathSteps.length < 2) return;

                const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let currentProgress = 0;
                let targetProgress = 0;
                let rafId = null;

                function getPoint(stepEl) {
                    const sRect = stage.getBoundingClientRect();
                    const eRect = stepEl.getBoundingClientRect();
                    const wWidth = wrapper.offsetWidth || 80;
                    const wHeight = wrapper.offsetHeight || 160;
                    return {
                        x: (eRect.left - sRect.left) + (eRect.width / 2) - (wWidth * 0.54),
                        y: (eRect.top - sRect.top) - wHeight + 4,
                    };
                }

                function placeAtProgress(t) {
                    const segCount = pathSteps.length - 1;
                    const scaled = Math.max(0, Math.min(segCount, t * segCount));
                    const segIdx = Math.min(segCount - 1, Math.floor(scaled));
                    const localT = scaled - segIdx;
                    const ease = localT * localT * (3 - 2 * localT);

                    const from = getPoint(pathSteps[segIdx]);
                    const to = getPoint(pathSteps[segIdx + 1]);
                    const stepArc = Math.sin(ease * Math.PI);
                    const stepParity = (segIdx % 2 === 0) ? 1 : -1;

                    const hop = stepArc * 10;
                    const x = from.x + (to.x - from.x) * ease;
                    const y = from.y + (to.y - from.y) * ease - hop;

                    wrapper.style.transform = `translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0)`;

                    if (upperBody) {
                        const lean = 4.5 * stepArc;
                        const bobY = -4 * stepArc;
                        upperBody.style.transform = `translate3d(0, ${bobY.toFixed(2)}px, 0) rotate(${lean.toFixed(2)}deg)`;
                    }

                    if (frontLeg && backLeg) {
                        let frontRot;
                        let frontLiftY;
                        let backRot;
                        let backLiftY;

                        if (stepParity === 1) {
                            frontRot = -15 * stepArc;
                            frontLiftY = -9 * stepArc;
                            backRot = 14 * stepArc;
                            backLiftY = -3 * stepArc;
                        } else {
                            backRot = -26 * stepArc;
                            backLiftY = -9 * stepArc;
                            frontRot = 18 * stepArc;
                            frontLiftY = -3 * stepArc;
                        }

                        frontLeg.style.transform = `translate3d(0, ${frontLiftY.toFixed(2)}px, 0) rotate(${frontRot.toFixed(2)}deg)`;
                        backLeg.style.transform = `translate3d(0, ${backLiftY.toFixed(2)}px, 0) rotate(${backRot.toFixed(2)}deg)`;
                    }

                    if (leftArm && rightArm) {
                        const leftArmRot = stepParity * 16 * stepArc;
                        const rightArmRot = -stepParity * 16 * stepArc;
                        leftArm.style.transform = `rotate(${leftArmRot.toFixed(2)}deg)`;
                        rightArm.style.transform = `rotate(${rightArmRot.toFixed(2)}deg)`;
                    }

                    if (lanyard) {
                        const sway = -stepArc * 4;
                        lanyard.style.transform = `rotate(${sway.toFixed(2)}deg)`;
                    }

                    if (shadow) {
                        const sx = 1 - (stepArc * 0.14);
                        const op = 0.24 - (stepArc * 0.08);
                        shadow.style.transform = `scaleX(${sx.toFixed(2)})`;
                        shadow.style.opacity = op.toFixed(2);
                    }
                }

                function getScrollTargetProgress() {
                    const rect = section.getBoundingClientRect();
                    const vh = window.innerHeight || document.documentElement.clientHeight || 800;
                    const startY = vh * 0.82;
                    const endY = vh * 0.12 - rect.height * 0.25;
                    const span = Math.max(260, startY - endY);
                    return Math.max(0, Math.min(1, (startY - rect.top) / span));
                }

                function tickScrollChase() {
                    const diff = targetProgress - currentProgress;
                    if (Math.abs(diff) < 0.0005) {
                        currentProgress = targetProgress;
                        placeAtProgress(currentProgress);
                        rafId = null;
                        return;
                    }
                    currentProgress += diff * 0.065;
                    placeAtProgress(currentProgress);
                    rafId = requestAnimationFrame(tickScrollChase);
                }

                function syncOnScroll() {
                    targetProgress = getScrollTargetProgress();
                    if (reducedMotion) {
                        currentProgress = targetProgress;
                        placeAtProgress(currentProgress);
                        return;
                    }
                    if (!rafId) {
                        rafId = requestAnimationFrame(tickScrollChase);
                    }
                }

                currentProgress = getScrollTargetProgress();
                targetProgress = currentProgress;
                placeAtProgress(currentProgress);

                window.addEventListener('scroll', syncOnScroll, { passive: true });
                window.addEventListener('resize', syncOnScroll, { passive: true });
            })();
        });
    </script>
@endsection
