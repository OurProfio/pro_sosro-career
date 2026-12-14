@extends('guest.layouts.index')

@section('title', 'Selamat Datang')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* Tipografi Profesional: Plus Jakarta Sans untuk Seluruh Elemen Modified */
        .font-brand-scope,
        #beranda,
        #beranda input,
        #beranda button,
        #beranda select,
        .custom-dropdown,
        #tentang,
        #produk,
        #perjalanan-karier,
        #program-kami,
        #lowongan,
        #testimoni-karyawan,
        #modalHeroVideo {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Judul Besar / Display Headings: Plus Jakarta Sans SemiBold dengan tracking rapi */
        .font-display-title,
        #beranda h1,
        #beranda h2,
        #tentang h2,
        #tentang h3,
        #produk h2,
        #produk h3,
        #perjalanan-karier h2,
        #perjalanan-karier h3,
        #program-kami h2,
        #program-kami h3,
        #lowongan h2,
        #testimoni-karyawan h2 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            letter-spacing: -0.025em;
        }

        /* 3D Flip Card Program Kami */
        .program-flip-card {
            perspective: 1200px;
            -webkit-perspective: 1200px;
        }

        .program-flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            -webkit-transform-style: preserve-3d;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
            border-radius: 30px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12), 0 4px 12px rgba(177, 17, 22, 0.10);
        }

        .program-flip-card:hover .program-flip-inner {
            transform: rotateY(180deg);
            -webkit-transform: rotateY(180deg);
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.18), 0 8px 20px rgba(177, 17, 22, 0.16);
        }

        /* Shadow Tebal di Segala Sisi untuk Card Nilai Perusahaan */
        .nilai-card {
            box-shadow: 0 0 35px rgba(0, 0, 0, 0.45), 0 10px 25px rgba(60, 4, 8, 0.4);
            filter: drop-shadow(0 0 16px rgba(0, 0, 0, 0.35));
            transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
        }

        .nilai-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 0 45px rgba(0, 0, 0, 0.6), 0 16px 32px rgba(60, 4, 8, 0.5);
            filter: drop-shadow(0 0 22px rgba(0, 0, 0, 0.45));
        }

        .portal-coverflow-card {
            position: absolute;
            left: 50%;
            top: 50%;
            transition: transform 580ms cubic-bezier(0.22, 1, 0.36, 1), opacity 460ms ease, filter 460ms ease, box-shadow 460ms ease;
            will-change: transform, opacity, filter;
        }

        .portal-coverflow-card[data-pos="center"] {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
            filter: blur(0px) saturate(1);
            z-index: 30;
        }

        .portal-coverflow-card[data-pos="left"] {
            transform: translate(calc(-50% - 47%), calc(-50% + 22px)) scale(0.8);
            opacity: 0.42;
            filter: blur(1.4px) saturate(0.75);
            z-index: 10;
            cursor: pointer;
        }

        .portal-coverflow-card[data-pos="right"] {
            transform: translate(calc(-50% + 47%), calc(-50% + 22px)) scale(0.8);
            opacity: 0.42;
            filter: blur(1.4px) saturate(0.75);
            z-index: 10;
            cursor: pointer;
        }

        .portal-coverflow-card[data-pos="left"]:hover,
        .portal-coverflow-card[data-pos="right"]:hover {
            opacity: 0.72;
            filter: blur(0.3px) saturate(0.95);
        }

        .portal-coverflow-card[data-pos="hidden"] {
            transform: translate(-50%, calc(-50% + 28px)) scale(0.66);
            opacity: 0;
            filter: blur(2px) saturate(0.7);
            z-index: 5;
            pointer-events: none;
        }

        .portal-coverflow-stage {
            position: relative;
            width: 100%;
            height: 270px;
        }

        @media (min-width: 640px) {
            .portal-coverflow-stage {
                height: 350px;
            }
        }

        @media (min-width: 768px) {
            .portal-coverflow-stage {
                height: 395px;
            }
        }

        @media (max-width: 639px) {
            .portal-coverflow-card[data-pos="left"] {
                transform: translate(calc(-50% - 34%), calc(-50% + 18px)) scale(0.78);
            }

            .portal-coverflow-card[data-pos="right"] {
                transform: translate(calc(-50% + 34%), calc(-50% + 18px)) scale(0.78);
            }
        }

        .program-flip-front,
        .program-flip-back {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 30px;
            overflow: hidden;
        }

        .program-flip-front {
            transform: rotateY(0deg);
            -webkit-transform: rotateY(0deg);
            z-index: 2;
        }

        .program-flip-back {
            transform: rotateY(180deg);
            -webkit-transform: rotateY(180deg);
            z-index: 1;
        }

        /* Overlay Indikator "Bisa Di-Flip" Saat Masuk Viewport */
        .program-flip-overlay {
            opacity: 0;
            transform: scale(0.92);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #program-kami.in-view .program-flip-overlay {
            opacity: 1;
            transform: scale(1);
        }

        .program-flip-card:hover .program-flip-overlay {
            opacity: 0 !important;
            pointer-events: none !important;
        }

        /* Teaser Peek Animation (Sekali saat discroll ke section) */
        @keyframes teaserFlipPeek {
            0% {
                transform: rotateY(0deg);
            }

            40% {
                transform: rotateY(24deg);
            }

            100% {
                transform: rotateY(0deg);
            }
        }

        .program-flip-card.teaser-peek .program-flip-inner {
            animation: teaserFlipPeek 0.85s cubic-bezier(0.25, 1, 0.5, 1);
        }

        @keyframes spinReverseSlow {
            from {
                transform: rotate(360deg);
            }

            to {
                transform: rotate(0deg);
            }
        }

        .animate-spin-reverse {
            animation: spinReverseSlow 6s linear infinite;
        }

        @keyframes subtlePulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 18px rgba(177, 17, 22, 0.7);
            }

            50% {
                transform: scale(1.08);
                box-shadow: 0 0 30px rgba(177, 17, 22, 0.95);
            }
        }

        .animate-pulse-subtle {
            animation: subtlePulse 2.4s ease-in-out infinite;
        }

        @keyframes spinReverseSlow {
            from {
                transform: rotate(360deg);
            }

            to {
                transform: rotate(0deg);
            }
        }

        .animate-spin-reverse {
            animation: spinReverseSlow 6s linear infinite;
        }

        @keyframes subtlePulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 18px rgba(177, 17, 22, 0.7);
            }

            50% {
                transform: scale(1.08);
                box-shadow: 0 0 30px rgba(177, 17, 22, 0.95);
            }
        }

        .animate-pulse-subtle {
            animation: subtlePulse 2.4s ease-in-out infinite;
        }
    </style>

    <section id="beranda"
        class="relative z-30 w-full min-h-[780px] sm:min-h-[700px] md:min-h-[640px] lg:min-h-[680px] bg-[#B11116] overflow-visible flex flex-col justify-between pt-24 pb-8 md:pt-28 md:pb-10">

        <div class="absolute inset-0 w-full h-full overflow-hidden" id="jumbotronSlider">

            <div class="slide-item absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-100 z-10"
                data-slide="0">
                <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
                    <img src="{{ asset('assets/images/hero-slide-1-team.jpg') }}?v={{ @filemtime(public_path('assets/images/hero-slide-1-team.jpg')) ?: 1 }}"
                        alt="Kolaborasi Tim PT Sinar Sosro Gunung Slamat"
                        class="absolute top-0 right-0 w-full lg:w-[74%] h-full lg:h-[90%] object-cover object-[center_58%]">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#73080c]/88 via-[#B11116]/70 to-[#73080c]/60 lg:bg-gradient-to-r lg:from-[#73080c]/70 lg:via-[#B11116]/25 lg:to-black/15"></div>

                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="slide1CurveMain" x1="0%" y1="0%" x2="100%"
                                y2="80%">
                                <stop offset="0%" stop-color="#df1a26" />
                                <stop offset="40%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#73080c" />
                            </linearGradient>
                            <linearGradient id="slide1CurveLayer" x1="20%" y1="0%" x2="80%"
                                y2="100%">
                                <stop offset="0%" stop-color="#e8202d" />
                                <stop offset="60%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#8a0c10" />
                            </linearGradient>
                            <linearGradient id="slide1WaveBottom" x1="0%" y1="0%" x2="100%"
                                y2="0%">
                                <stop offset="0%" stop-color="#B11116" />
                                <stop offset="45%" stop-color="#c8102e" />
                                <stop offset="100%" stop-color="#8b0a0e" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M0,0 L620,0 C460,140 390,260 450,380 C510,500 680,520 920,540 C1140,558 1320,530 1440,545 L1440,600 L0,600 Z"
                            fill="url(#slide1CurveLayer)" />
                        <path
                            d="M0,0 L490,0 C350,130 300,250 360,370 C420,490 580,515 820,532 C1060,548 1280,522 1440,535 L1440,600 L0,600 Z"
                            fill="url(#slide1CurveMain)" />
                        <path d="M0,480 C260,450 500,515 800,488 C1100,460 1300,505 1440,495 L1440,600 L0,600 Z"
                            fill="url(#slide1WaveBottom)" />
                    </svg>

                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                        class="absolute -left-6 top-14 md:left-4 md:top-18 w-44 sm:w-56 md:w-68 lg:w-76 object-contain pointer-events-none select-none opacity-20 transform -rotate-12">
                </div>

                <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 w-full h-full flex items-start pt-24 pb-80 md:items-center md:pt-0 md:pb-16">
                    <div class="max-w-md lg:max-w-2xl text-left py-4 md:py-12">
                        <h1 data-i18n-key="hero_title"
                            class="font-display-title text-3xl sm:text-4xl md:text-5xl lg:text-[3.75rem] text-white font-semibold leading-[1.08] tracking-tight drop-shadow-md">
                            Bekerja Bersama<br>Sebagai Satu Tim
                        </h1>

                        <p data-i18n-key="hero_desc"
                            class="text-white/95 text-sm sm:text-base md:text-lg mt-3.5 md:mt-4.5 max-w-xl font-normal leading-relaxed drop-shadow-sm">
                            Bergabunglah bersama kami, talenta muda maupun profesional berpengalaman. Kembangkan potensi
                            terbaikmu dan ciptakan karya berharga di industri FMCG terkemuka Indonesia.
                        </p>
                    </div>
                </div>
            </div>

            <div class="slide-item absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none z-0"
                data-slide="1">
                <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
                    <img src="{{ asset('assets/images/hero-slide-2-kebun-teh.jpg') }}?v={{ @filemtime(public_path('assets/images/hero-slide-2-kebun-teh.jpg')) ?: 1 }}"
                        alt="Panorama Perkebunan Teh Sinar Sosro Gunung Slamat"
                        class="absolute top-0 left-0 w-full lg:w-[62%] h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#690609]/88 via-[#B11116]/70 to-[#690609]/60 lg:bg-gradient-to-l lg:from-[#690609]/70 lg:via-[#B11116]/25 lg:to-black/15"></div>

                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="slide2MainFlow" x1="100%" y1="10%" x2="0%" y2="90%">
                                <stop offset="0%" stop-color="#df1a26" />
                                <stop offset="50%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#690609" />
                            </linearGradient>
                            <linearGradient id="slide2RippleLayer" x1="90%" y1="0%" x2="10%"
                                y2="100%">
                                <stop offset="0%" stop-color="#ff3b47" />
                                <stop offset="60%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#73080c" />
                            </linearGradient>
                        </defs>
                        <path d="M1440,0 L760,0 C880,140 640,260 700,390 C760,510 540,550 420,600 L1440,600 Z"
                            fill="url(#slide2RippleLayer)" />
                        <path d="M1440,0 L880,0 C990,120 740,230 790,370 C840,490 660,535 520,600 L1440,600 Z"
                            fill="url(#slide2MainFlow)" />
                    </svg>

                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                        class="absolute right-4 top-10 md:right-16 md:top-14 w-40 sm:w-52 md:w-64 object-contain pointer-events-none select-none opacity-25 transform rotate-6">
                </div>

                <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 w-full h-full flex items-start pt-24 pb-80 md:items-center md:pt-0 md:pb-16 justify-start md:justify-end">
                    <div class="max-w-md lg:max-w-2xl text-left py-4 md:py-12">
                        <h2 data-i18n-key="hero_title_2"
                            class="font-display-title text-3xl sm:text-4xl md:text-5xl lg:text-[3.75rem] text-white font-semibold leading-[1.08] tracking-tight drop-shadow-md">
                            Jadilah Bagian dari<br>Sesuatu yang Lebih Besar
                        </h2>

                        <p data-i18n-key="hero_desc_2"
                            class="text-white/95 text-sm sm:text-base md:text-lg mt-3.5 md:mt-4.5 max-w-xl font-normal leading-relaxed drop-shadow-sm">
                            Wujudkan ide terbaikmu dan kembangkan potensi tanpa batas bersama keluarga besar Rekso dalam
                            memajukan industri kebanggaan nusantara.
                        </p>
                    </div>
                </div>
            </div>

            <div class="slide-item absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none z-0"
                data-slide="2">
                <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
                    <img src="{{ asset('assets/images/hero-pabrik-cukul.jpg') }}?v={{ @filemtime(public_path('assets/images/hero-pabrik-cukul.jpg')) ?: 1 }}"
                        alt="Pabrik Perkebunan Cukul PT Sinar Sosro Gunung Slamat"
                        class="absolute top-0 right-0 w-full lg:w-[64%] h-full lg:h-[90%] object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#7a060a]/88 via-[#B11116]/72 to-[#7a060a]/65 lg:bg-gradient-to-r lg:from-[#7a060a]/75 lg:via-[#B11116]/30 lg:to-black/25"></div>

                    <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="slide3CurveMain" x1="0%" y1="0%" x2="100%"
                                y2="100%">
                                <stop offset="0%" stop-color="#df1a26" />
                                <stop offset="45%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#7a060a" />
                            </linearGradient>
                            <linearGradient id="slide3CurveLayer" x1="10%" y1="0%" x2="90%"
                                y2="100%">
                                <stop offset="0%" stop-color="#f02835" />
                                <stop offset="55%" stop-color="#B11116" />
                                <stop offset="100%" stop-color="#8b0a0e" />
                            </linearGradient>
                            <linearGradient id="slide3WaveRipple" x1="0%" y1="0%" x2="100%"
                                y2="0%">
                                <stop offset="0%" stop-color="#B11116" />
                                <stop offset="50%" stop-color="#c8102e" />
                                <stop offset="100%" stop-color="#7f070b" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M0,0 L720,0 C620,160 560,260 620,370 C680,480 880,500 1120,520 C1280,535 1380,515 1440,530 L1440,600 L0,600 Z"
                            fill="url(#slide3CurveLayer)" />
                        <path
                            d="M0,0 L580,0 C480,150 430,250 490,360 C550,470 740,490 980,515 C1160,535 1320,515 1440,520 L1440,600 L0,600 Z"
                            fill="url(#slide3CurveMain)" />
                        <path d="M0,510 C320,470 540,530 840,505 C1140,480 1320,525 1440,510 L1440,600 L0,600 Z"
                            fill="url(#slide3WaveRipple)" />
                    </svg>

                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                        class="absolute -left-10 -bottom-8 md:-left-6 md:-bottom-4 w-48 sm:w-60 md:w-72 object-contain pointer-events-none select-none opacity-25 transform rotate-12">
                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                        class="absolute left-1/3 -top-10 w-36 sm:w-44 md:w-52 object-contain pointer-events-none select-none opacity-15 transform -rotate-45 hidden lg:block">
                </div>

                <div class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 w-full h-full flex items-start pt-20 pb-84 md:items-center md:py-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 lg:gap-12 items-center w-full">
                        <div class="lg:col-span-6 text-left">
                            <h2 data-i18n-key="hero_title_3"
                                class="font-display-title text-3xl sm:text-4xl md:text-5xl lg:text-[3.5rem] text-white font-semibold leading-[1.1] tracking-tight drop-shadow-md">
                                Kenali Lebih Dekat<br>Keluarga Sosro
                            </h2>

                            <p data-i18n-key="hero_desc_3"
                                class="text-white/95 text-sm sm:text-base md:text-lg mt-3.5 md:mt-4.5 max-w-xl font-normal leading-relaxed drop-shadow-sm">
                                Saksikan bagaimana kebersamaan, dedikasi, dan inovasi mengalir nyata di setiap langkah
                                perjalanan kami menghadirkan yang terbaik bagi Indonesia.
                            </p>
                        </div>

                        <div class="lg:col-span-6 flex justify-center lg:justify-end">
                            <div class="relative w-full max-w-md lg:max-w-lg">
                                <div
                                    class="relative aspect-video rounded-3xl overflow-hidden shadow-2xl shadow-black/45 border-2 border-white bg-black group transition-all duration-300 hover:shadow-red-950/45 hover:scale-[1.01]">
                                    <iframe id="slideHeroVideoIframe" class="w-full h-full object-cover" loading="lazy"
                                        src="https://www.youtube.com/embed/e7Nu2X_7NjQ?si=_mqjSo5AN_Hsws5V&enablejsapi=1&mute=1&loop=1&playlist=e7Nu2X_7NjQ&controls=1&rel=0&modestbranding=1"
                                        title="Sosro Story Video" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="relative z-30 max-w-7xl mx-auto px-6 md:px-12 w-full flex items-center justify-between mb-3 mt-auto">
            <div class="flex items-center gap-2" id="sliderDots">
                <button type="button"
                    class="slider-dot w-8 h-2 rounded-full bg-white transition-all duration-300 cursor-pointer shadow-xs"
                    data-target="0" aria-label="Slide 1"></button>
                <button type="button"
                    class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer shadow-xs"
                    data-target="1" aria-label="Slide 2"></button>
                <button type="button"
                    class="slider-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer shadow-xs"
                    data-target="2" aria-label="Slide 3"></button>
            </div>

            <div class="hidden sm:flex items-center gap-2">
                <button type="button" id="prevSlideBtn" aria-label="Slide Sebelumnya"
                    class="cursor-pointer hover:cursor-pointer flex h-8 w-8 items-center justify-center rounded-full bg-black/20 hover:bg-black/35 text-white backdrop-blur-sm border border-white/20 transition active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button type="button" id="nextSlideBtn" aria-label="Slide Berikutnya"
                    class="cursor-pointer hover:cursor-pointer flex h-8 w-8 items-center justify-center rounded-full bg-black/20 hover:bg-black/35 text-white backdrop-blur-sm border border-white/20 transition active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="relative z-30 max-w-6xl mx-auto px-4 sm:px-6 w-full mt-3">
            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2.5 sm:gap-3">
                <div
                    class="h-11 sm:h-12 flex-1 relative flex items-center bg-white rounded-full shadow-lg shadow-black/10 pl-5 pr-3 transition-all duration-200 hover:shadow-xl focus-within:ring-2 focus-within:ring-[#B11116]/30">
                    <label for="jobSearch" class="sr-only">Cari lowongan</label>
                    <input id="jobSearch" type="search" placeholder="Cari lowongan..."
                        data-i18n-key="search_placeholder"
                        class="w-full bg-transparent pr-2 text-base sm:text-sm text-slate-800 placeholder:text-[#7f3d48] focus:outline-none font-semibold border-0 focus:ring-0 [&::-webkit-search-cancel-button]:hidden" />

                    <button type="button" id="btnClearSearch" aria-label="Hapus kata kunci pencarian"
                        title="Hapus teks pencarian"
                        class="hidden cursor-pointer w-9 h-9 flex items-center justify-center shrink-0 rounded-full text-slate-500 hover:text-red-700 hover:bg-red-50 transition active:scale-90">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <select id="filterLocation" class="hidden">
                    <option value="">Semua Wilayah</option>
                    @foreach ($regions as $region)
                        <option value="{{ $region }}">{{ $region }}</option>
                    @endforeach
                </select>

                <select id="filterCategory" class="hidden">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $catValue => $catLabel)
                        <option value="{{ $catValue }}">{{ $catLabel }}</option>
                    @endforeach
                </select>

                <select id="filterBidang" class="hidden">
                    <option value="">Semua Bidang</option>
                    @foreach ($occupations as $occ)
                        <option value="{{ $occ }}">{{ $occ }}</option>
                    @endforeach
                </select>

                <div class="custom-dropdown relative w-full md:w-auto" data-target="filterLocation">
                    <button type="button"
                        class="dropdown-trigger h-11 sm:h-12 w-full md:w-auto cursor-pointer rounded-full bg-white pl-5 pr-4 text-sm font-semibold text-[#7f3d48] shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 flex items-center justify-between gap-3 border border-transparent hover:border-red-100 focus:outline-none focus:ring-2 focus:ring-[#B11116]/30">
                        <span class="dropdown-label truncate" data-default="Semua Wilayah">Semua Wilayah</span>
                        <svg class="dropdown-chevron w-4 h-4 shrink-0 text-[#a30f28] transition-transform duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="dropdown-menu hidden absolute left-0 top-full mt-2 w-full md:w-60 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-red-100/90 py-1.5 z-50 transform origin-top transition-all duration-200">
                        <div class="dropdown-options max-h-60 overflow-y-auto px-1.5 space-y-0.5">
                            <button type="button" data-value=""
                                class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium text-[#B11116] bg-red-50/70 hover:bg-red-50 flex items-center justify-between transition cursor-pointer">
                                <span>Semua Wilayah</span>
                                <svg class="option-check w-4 h-4 text-[#B11116]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            @foreach ($regions as $region)
                                @php $count = $regionCounts[$region] ?? 0; @endphp
                                <button type="button" data-value="{{ $region }}"
                                    class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium {{ $count > 0 ? 'text-slate-700' : 'text-slate-400' }} hover:text-[#B11116] hover:bg-red-50/80 flex items-center justify-between gap-2 transition cursor-pointer">
                                    <span class="truncate">{{ $region }}</span>
                                    <span class="inline-flex items-center gap-1.5 shrink-0">
                                        <span class="inline-flex min-w-[1.35rem] items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] leading-none {{ $count > 0 ? 'bg-red-50 text-[#B11116] font-semibold' : 'bg-slate-100 text-slate-400 font-medium' }}">{{ $count }}</span>
                                        <svg class="option-check hidden w-4 h-4 text-[#B11116]" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="custom-dropdown relative w-full md:w-auto" data-target="filterCategory">
                    <button type="button"
                        class="dropdown-trigger h-11 sm:h-12 w-full md:w-auto cursor-pointer rounded-full bg-white pl-5 pr-4 text-sm font-semibold text-[#7f3d48] shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 flex items-center justify-between gap-3 border border-transparent hover:border-red-100 focus:outline-none focus:ring-2 focus:ring-[#B11116]/30">
                        <span class="dropdown-label truncate" data-default="Semua Kategori">Semua Kategori</span>
                        <svg class="dropdown-chevron w-4 h-4 shrink-0 text-[#a30f28] transition-transform duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="dropdown-menu hidden absolute left-0 top-full mt-2 w-full md:w-60 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-red-100/90 py-1.5 z-50 transform origin-top transition-all duration-200">
                        <div class="dropdown-options max-h-56 overflow-y-auto px-1.5 space-y-0.5">
                            <button type="button" data-value=""
                                class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium text-[#B11116] bg-red-50/70 hover:bg-red-50 flex items-center justify-between transition cursor-pointer">
                                <span>Semua Kategori</span>
                                <svg class="option-check w-4 h-4 text-[#B11116]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            @foreach ($categories as $catValue => $catLabel)
                                @php $count = $categoryCounts[$catValue] ?? 0; @endphp
                                <button type="button" data-value="{{ $catValue }}"
                                    class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium {{ $count > 0 ? 'text-slate-700' : 'text-slate-400' }} hover:text-[#B11116] hover:bg-red-50/80 flex items-center justify-between gap-2 transition cursor-pointer">
                                    <span class="truncate">{{ $catLabel }}</span>
                                    <span class="inline-flex items-center gap-1.5 shrink-0">
                                        <span class="inline-flex min-w-[1.35rem] items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] leading-none {{ $count > 0 ? 'bg-red-50 text-[#B11116] font-semibold' : 'bg-slate-100 text-slate-400 font-medium' }}">{{ $count }}</span>
                                        <svg class="option-check hidden w-4 h-4 text-[#B11116]" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="custom-dropdown relative w-full md:w-auto" data-target="filterBidang">
                    <button type="button"
                        class="dropdown-trigger h-11 sm:h-12 w-full md:w-auto cursor-pointer rounded-full bg-white pl-5 pr-4 text-sm font-semibold text-[#7f3d48] shadow-lg shadow-black/10 hover:shadow-xl transition-all duration-200 flex items-center justify-between gap-3 border border-transparent hover:border-red-100 focus:outline-none focus:ring-2 focus:ring-[#B11116]/30">
                        <span class="dropdown-label truncate" data-default="Semua Bidang">Semua Bidang</span>
                        <svg class="dropdown-chevron w-4 h-4 shrink-0 text-[#a30f28] transition-transform duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="dropdown-menu hidden absolute left-0 top-full mt-2 w-full md:w-64 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-red-100/90 py-1.5 z-50 transform origin-top transition-all duration-200">
                        <div class="dropdown-options max-h-56 overflow-y-auto px-1.5 space-y-0.5">
                            <button type="button" data-value=""
                                class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium text-[#B11116] bg-red-50/70 hover:bg-red-50 flex items-center justify-between transition cursor-pointer">
                                <span>Semua Bidang</span>
                                <svg class="option-check w-4 h-4 text-[#B11116]" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                            @foreach ($occupations as $occ)
                                @php $count = $occupationCounts[$occ] ?? 0; @endphp
                                <button type="button" data-value="{{ $occ }}"
                                    class="dropdown-option w-full min-h-[44px] text-left px-3.5 py-3 sm:py-2.5 rounded-xl text-sm font-medium {{ $count > 0 ? 'text-slate-700' : 'text-slate-400' }} hover:text-[#B11116] hover:bg-red-50/80 flex items-center justify-between gap-2 transition cursor-pointer">
                                    <span class="truncate">{{ $occ }}</span>
                                    <span class="inline-flex items-center gap-1.5 shrink-0">
                                        <span class="inline-flex min-w-[1.35rem] items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] leading-none {{ $count > 0 ? 'bg-red-50 text-[#B11116] font-semibold' : 'bg-slate-100 text-slate-400 font-medium' }}">{{ $count }}</span>
                                        <svg class="option-check hidden w-4 h-4 text-[#B11116]" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="button" id="btnSearch" aria-label="Cari lowongan" title="Cari (Tekan Enter)"
                    class="h-11 sm:h-12 px-6 sm:px-7 shrink-0 cursor-pointer rounded-full bg-[#dc2626] hover:bg-[#b91c1c] active:bg-[#991b1b] text-white text-xs sm:text-sm font-semibold shadow-lg shadow-black/20 hover:shadow-xl transition-all duration-200 hover:scale-[1.03] active:scale-[0.97] flex items-center justify-center gap-2 border-2 border-white/45 hover:border-white/75 focus:outline-none focus:ring-2 focus:ring-white/60 focus:ring-offset-2 focus:ring-offset-[#B11116]">
                    <svg class="h-4 w-4 sm:h-4.5 sm:w-4.5 text-white shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="m21 21-4.35-4.35m1.35-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
                    </svg>
                    <span data-i18n-key="search_btn">Cari</span>
                </button>
            </div>
        </div>
    </section>

    <section id="program-kami"
        class="relative z-20 w-full bg-transparent pt-16 pb-10 sm:pt-20 sm:pb-12 md:pt-24 md:pb-14 overflow-visible select-none">

        <div class="absolute inset-x-0 top-0 h-[72%] pointer-events-none select-none overflow-hidden bg-gradient-to-b from-white via-[#fffafa] to-transparent">
            <div class="absolute inset-0 opacity-55"
                style="background-image: radial-gradient(rgba(177, 17, 22, 0.14) 1.3px, transparent 1.3px); background-size: 24px 24px; mask-image: linear-gradient(to bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.45) 65%, transparent 100%); -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.45) 65%, transparent 100%);">
            </div>

            <div class="absolute -top-24 -left-24 w-[420px] h-[420px] rounded-full bg-radial from-red-100/70 via-rose-50/35 to-transparent blur-3xl"></div>
            <div class="absolute -top-20 -right-24 w-[440px] h-[440px] rounded-full bg-radial from-amber-100/60 via-red-50/30 to-transparent blur-3xl"></div>
            <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[520px] h-[240px] rounded-full bg-radial from-rose-100/45 via-amber-50/20 to-transparent blur-3xl"></div>

            <svg class="absolute top-6 left-1/2 -translate-x-1/2 w-[920px] max-w-none h-44 opacity-[0.14] text-[#B11116]"
                viewBox="0 0 920 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20,145 C180,30 340,25 460,88 C580,150 740,145 900,35" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 8" stroke-linecap="round" />
                <circle cx="140" cy="78" r="5" fill="currentColor" opacity="0.55" />
                <circle cx="775" cy="96" r="4" fill="currentColor" opacity="0.55" />
            </svg>

            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -left-10 top-6 w-44 sm:w-56 md:w-64 object-contain opacity-[0.09] transform -rotate-12">
            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -right-10 top-8 w-44 sm:w-56 md:w-64 object-contain opacity-[0.09] transform -scale-x-100 -rotate-12">

            <svg class="absolute top-12 left-[10%] w-6 h-6 text-[#B11116]/25 animate-pulse" viewBox="0 0 24 24"
                fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>
            <svg class="absolute top-20 right-[12%] w-5 h-5 text-amber-500/40 animate-pulse"
                style="animation-delay: 0.9s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>
            <svg class="absolute top-36 left-[22%] w-4 h-4 text-rose-400/45 animate-pulse"
                style="animation-delay: 0.4s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>
            <svg class="absolute top-32 right-[24%] w-4 h-4 text-[#B11116]/25 animate-pulse"
                style="animation-delay: 1.3s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" />
            </svg>

            <span class="absolute top-24 left-[17%] w-3.5 h-3.5 rounded-full border-2 border-[#B11116]/25"></span>
            <span class="absolute top-14 left-[31%] w-2.5 h-2.5 rounded-full bg-amber-300/60"></span>
            <span class="absolute top-28 right-[18%] w-4 h-4 rounded-full border-2 border-amber-400/45"></span>
            <span class="absolute top-14 right-[30%] w-2.5 h-2.5 rounded-full bg-red-300/50"></span>
            <span class="absolute top-44 left-[8%] w-5 h-5 rounded-lg border border-[#B11116]/20 rotate-12"></span>
            <span class="absolute top-44 right-[9%] w-5 h-5 rounded-lg border border-amber-400/35 -rotate-12"></span>
        </div>

        <div class="relative z-20 max-w-6xl mx-auto px-6 pt-4 sm:pt-6">
            <div class="text-center mb-12 sm:mb-14">
                <h2 style="font-weight: 800;"
                    class="font-display-title text-2xl sm:text-3xl md:text-4xl lg:text-[2.6rem] text-[#B11116] font-extrabold tracking-tight">
                    Program Kami
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-2 max-w-xl mx-auto">
                    Pilih jalur pengembangan karier terbaik sesuai tahap perjalanan profesional Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7 lg:gap-9 items-stretch">

                <div class="program-flip-card group [perspective:1200px] h-[480px] sm:h-[500px]"
                    data-program="1">
                    <div
                        class="program-flip-inner relative w-full h-full rounded-[30px] transition-transform duration-700 [transform-style:preserve-3d]">

                        <div
                            class="program-flip-front absolute inset-0 w-full h-full rounded-[30px] overflow-hidden bg-white border border-red-100/90 flex flex-col justify-end [backface-visibility:hidden] select-none">
                            <img src="{{ asset('assets/images/mt/mt-1.jpg') }}?v={{ @filemtime(public_path('assets/images/mt/mt-1.jpg')) ?: 1 }}"
                                alt="Management Trainee PT Sinar Sosro Gunung Slamat"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 pointer-events-none">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-white via-white/90 via-25% to-transparent pointer-events-none z-10">
                            </div>

                            <div class="relative z-20 p-6 sm:p-7">
                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl font-extrabold text-[#B11116] tracking-tight mb-2">
                                    Management Trainee
                                </h3>
                                <div
                                    class="w-12 h-1 rounded-full bg-[#B11116]/30 mb-3 group-hover:w-20 group-hover:bg-[#B11116] transition-all duration-300">
                                </div>
                                <p class="text-slate-700 text-xs sm:text-sm font-medium leading-snug line-clamp-2">
                                    Jalur percepatan kepemimpinan intensif untuk fresh graduate terbaik.
                                </p>

                                <div
                                    class="mt-4 pt-3 border-t border-red-100 flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">Lihat Manfaat &amp; Rotasi</span>
                                    <span
                                        class="inline-flex items-center gap-1 font-bold text-[#B11116] group-hover:text-[#8f090d] transition-colors">
                                        Balik Kartu
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="program-flip-back absolute inset-0 w-full h-full rounded-[30px] bg-[#B11116] p-7 sm:p-8 lg:p-9 flex flex-col justify-center overflow-hidden [backface-visibility:hidden] [transform:rotateY(180deg)] select-none">
                            <div
                                class="absolute -bottom-10 -right-10 w-36 h-36 rounded-full bg-white/10 pointer-events-none">
                            </div>
                            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                class="absolute -bottom-4 -right-4 w-28 object-contain opacity-[0.14] pointer-events-none select-none transform -rotate-12 filter brightness-200">

                            <div class="relative z-10">
                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl lg:text-[1.4rem] font-extrabold text-white tracking-tight mb-3">
                                    Management Trainee
                                </h3>

                                <div
                                    class="w-12 h-1 rounded-full bg-white/40 mb-6 group-hover:w-20 group-hover:bg-white transition-all duration-300">
                                </div>

                                <ul
                                    class="space-y-4 sm:space-y-5 text-white/95 text-xs sm:text-sm lg:text-[15px] font-medium leading-relaxed">
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Pelatihan terstruktur &amp; penugasan lintas unit pabrik maupun cabang</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Mentoring langsung dari pemimpin berpengalaman di industri FMCG</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Jalur percepatan karier menuju posisi kepemimpinan masa depan</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="program-flip-card group [perspective:1200px] h-[480px] sm:h-[500px]"
                    data-program="2">
                    <div
                        class="program-flip-inner relative w-full h-full rounded-[30px] transition-transform duration-700 [transform-style:preserve-3d]">

                        <div
                            class="program-flip-front absolute inset-0 w-full h-full rounded-[30px] overflow-hidden bg-white border border-red-100/90 flex flex-col justify-end [backface-visibility:hidden] select-none">
                            <img src="{{ asset('assets/images/internship/intern-3.jpg') }}?v={{ @filemtime(public_path('assets/images/internship/intern-3.jpg')) ?: 1 }}"
                                alt="Program Magang PT Sinar Sosro Gunung Slamat"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 pointer-events-none">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-white via-white/90 via-25% to-transparent pointer-events-none z-10">
                            </div>

                            <div class="relative z-20 p-6 sm:p-7">
                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl font-extrabold text-[#B11116] tracking-tight mb-2">
                                    Magang
                                </h3>
                                <div
                                    class="w-12 h-1 rounded-full bg-[#B11116]/30 mb-3 group-hover:w-20 group-hover:bg-[#B11116] transition-all duration-300">
                                </div>
                                <p class="text-slate-700 text-xs sm:text-sm font-medium leading-snug line-clamp-2">
                                    Pengalaman kerja nyata bagi mahasiswa, Guru Magang &amp; SMK, hingga Pemagangan Sales.
                                </p>

                                <div
                                    class="mt-4 pt-3 border-t border-red-100 flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">Lihat Manfaat &amp; Pembimbingan</span>
                                    <span
                                        class="inline-flex items-center gap-1 font-bold text-[#B11116] group-hover:text-[#8f090d] transition-colors">
                                        Balik Kartu
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="program-flip-back absolute inset-0 w-full h-full rounded-[30px] bg-[#B11116] p-7 sm:p-8 lg:p-9 flex flex-col justify-center overflow-hidden [backface-visibility:hidden] [transform:rotateY(180deg)] select-none">
                            <div
                                class="absolute -bottom-10 -right-10 w-36 h-36 rounded-full bg-white/10 pointer-events-none">
                            </div>
                            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                class="absolute -bottom-4 -right-4 w-28 object-contain opacity-[0.14] pointer-events-none select-none transform -rotate-12 filter brightness-200">

                            <div class="relative z-10">
                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl lg:text-[1.4rem] font-extrabold text-white tracking-tight mb-3">
                                    Magang
                                </h3>

                                <div
                                    class="w-12 h-1 rounded-full bg-white/40 mb-6 group-hover:w-20 group-hover:bg-white transition-all duration-300">
                                </div>

                                <ul
                                    class="space-y-4 sm:space-y-5 text-white/95 text-xs sm:text-sm lg:text-[15px] font-medium leading-relaxed">
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Mencakup Internship mahasiswa, Guru Magang &amp; PKL SMK, hingga Pemagangan Sales</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Terlibat langsung pada proyek nyata lintas departemen &amp; operasional lapangan</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Pendampingan mentor profesional &amp; evaluasi berkala untuk kesiapan kerja</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="program-flip-card group [perspective:1200px] h-[480px] sm:h-[500px]"
                    data-program="3">
                    <div
                        class="program-flip-inner relative w-full h-full rounded-[30px] transition-transform duration-700 [transform-style:preserve-3d]">

                        <div
                            class="program-flip-front absolute inset-0 w-full h-full rounded-[30px] overflow-hidden bg-white border border-red-100/90 flex flex-col justify-end [backface-visibility:hidden] select-none">
                            <img src="{{ asset('assets/images/mt/mt-3.jpg') }}?v={{ @filemtime(public_path('assets/images/mt/mt-3.jpg')) ?: 1 }}"
                                alt="Program Professional PT Sinar Sosro Gunung Slamat"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105 pointer-events-none">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-white via-white/90 via-25% to-transparent pointer-events-none z-10">
                            </div>

                            <div class="relative z-20 p-6 sm:p-7">
                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl font-extrabold text-[#B11116] tracking-tight mb-2">
                                    Profesional
                                </h3>
                                <div
                                    class="w-12 h-1 rounded-full bg-[#B11116]/30 mb-3 group-hover:w-20 group-hover:bg-[#B11116] transition-all duration-300">
                                </div>
                                <p class="text-slate-700 text-xs sm:text-sm font-medium leading-snug line-clamp-2">
                                    Kembangkan keahlian strategis bersama brand minuman kebanggaan Indonesia.
                                </p>

                                <div
                                    class="mt-4 pt-3 border-t border-red-100 flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">Lihat Manfaat &amp; Kolaborasi</span>
                                    <span
                                        class="inline-flex items-center gap-1 font-bold text-[#B11116] group-hover:text-[#8f090d] transition-colors">
                                        Balik Kartu
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div
                            class="program-flip-back absolute inset-0 w-full h-full rounded-[30px] bg-[#B11116] p-7 sm:p-8 lg:p-9 flex flex-col justify-center overflow-hidden [backface-visibility:hidden] [transform:rotateY(180deg)] select-none">
                            <div
                                class="absolute -bottom-10 -right-10 w-36 h-36 rounded-full bg-white/10 pointer-events-none">
                            </div>
                            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                class="absolute -bottom-4 -right-4 w-28 object-contain opacity-[0.14] pointer-events-none select-none transform -rotate-12 filter brightness-200">

                            <div class="relative z-10">

                                <h3 style="font-weight: 800;"
                                    class="font-display-title text-xl sm:text-2xl lg:text-[1.4rem] font-extrabold text-white tracking-tight mb-3">
                                    Profesional
                                </h3>

                                <div
                                    class="w-12 h-1 rounded-full bg-white/40 mb-6 group-hover:w-20 group-hover:bg-white transition-all duration-300">
                                </div>

                                <ul
                                    class="space-y-4 sm:space-y-5 text-white/95 text-xs sm:text-sm lg:text-[15px] font-medium leading-relaxed">
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Jalur Pro-Hire lintas fungsi: Manufaktur, Supply Chain, Sales, IT &amp; Korporat</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Jenjang karier terstruktur Entry, Mid, hingga Senior Level dengan pelatihan internal</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span
                                            class="mt-0.5 w-5 h-5 rounded-full bg-white text-[#B11116] flex items-center justify-center shrink-0 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                        <span>Lingkungan kerja kolaboratif berlandaskan filosofi Niat Baik Hasil Baik</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="tentang" class="relative z-10 w-full -mt-48 sm:-mt-56 md:-mt-64 lg:-mt-72 overflow-hidden bg-transparent">
        <div id="nilaiPerusahaanSection"
            class="relative z-10 w-full pt-56 sm:pt-64 md:pt-76 lg:pt-84 pb-0 overflow-hidden bg-transparent">

            <div class="absolute inset-0 pointer-events-none select-none overflow-hidden z-0">
                <div class="md:hidden absolute inset-x-0 top-40 bottom-0 bg-[#B11116]"></div>
                <img src="{{ asset('assets/images/rekrutmen-wave-figma.png') }}" alt=""
                    class="absolute top-0 -left-[1%] w-[102%] h-[103%] max-w-none object-fill -scale-y-100">
                <div class="absolute inset-x-0 bottom-0 h-24 sm:h-28 bg-gradient-to-t from-white via-white/70 to-transparent"></div>
            </div>

            <div class="absolute inset-x-0 top-52 sm:top-60 md:top-68 bottom-0 pointer-events-none select-none z-10 overflow-hidden">
                <svg class="hidden md:block absolute top-6 left-1/2 -translate-x-1/2 w-[1160px] max-w-none h-44 opacity-30"
                    viewBox="0 0 1160 180" fill="none" aria-hidden="true">
                    <path d="M24 148 C 280 28, 880 28, 1136 148" stroke="#ffffff" stroke-width="1.5"
                        stroke-dasharray="7 9" stroke-linecap="round" />
                    <path d="M110 162 C 340 62, 820 62, 1050 162" stroke="#fde68a" stroke-width="1"
                        stroke-dasharray="4 10" stroke-linecap="round" opacity="0.65" />
                    <circle cx="155" cy="98" r="4" fill="#ffffff" />
                    <circle cx="1005" cy="98" r="4" fill="#fde68a" />
                    <circle cx="580" cy="40" r="3.5" fill="#ffffff" />
                </svg>

                <svg class="absolute top-10 left-[12%] sm:left-[18%] w-5 h-5 text-amber-200/80 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>
                <svg class="absolute top-12 right-[12%] sm:right-[18%] w-6 h-6 text-white/70 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>
                <svg class="hidden lg:block absolute bottom-12 left-[8%] w-4 h-4 text-white/60 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>
                <svg class="hidden lg:block absolute bottom-16 right-[9%] w-5 h-5 text-amber-200/70 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>

                <span class="hidden sm:block absolute top-24 left-[7%] w-10 h-10 rounded-full border-2 border-white/25"></span>
                <span class="hidden sm:block absolute top-32 left-[10%] w-2.5 h-2.5 rounded-full bg-amber-300/80"></span>
                <span class="hidden sm:block absolute top-20 right-[8%] w-8 h-8 rounded-full border-2 border-amber-200/35"></span>
                <span class="hidden sm:block absolute top-36 right-[11%] w-3 h-3 rounded-full bg-white/45"></span>
                <span class="hidden lg:block absolute top-1/2 left-[3%] w-4 h-4 rounded-md border border-white/25 rotate-45"></span>
                <span class="hidden lg:block absolute top-1/2 right-[3%] w-4 h-4 rounded-md border border-amber-200/35 rotate-45"></span>
            </div>

            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -left-6 sm:-left-8 top-56 sm:top-64 md:top-72 w-44 sm:w-56 md:w-64 object-contain pointer-events-none select-none opacity-35 transform -rotate-6 z-10">

            <div class="relative z-10 max-w-7xl mx-auto px-6">
                <div class="text-center mb-16 sm:mb-20">
                    <h2
                        class="font-display-title text-2xl sm:text-3xl md:text-4xl lg:text-[2.6rem] text-white font-bold tracking-tight drop-shadow-sm">
                        Filosofi dan Nilai Perusahaan
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-14 sm:gap-10 lg:gap-7 items-stretch pt-8">
                    <div
                        class="nilai-card relative bg-white rounded-[30px] px-5 pt-16 pb-8 flex flex-col items-center text-center min-h-[340px]">
                        <div
                            class="absolute -top-9 left-1/2 -translate-x-1/2 w-44 sm:w-48 h-[72px] rounded-t-[26px] bg-white px-2.5 pt-2 pb-0.5 flex items-center justify-center">
                            <img src="{{ asset('assets/images/nilai-niat-baik-baru.png') }}?v=2" alt="Niat Baik Hasil Baik"
                                class="w-full h-full object-contain">
                        </div>
                        <div class="min-h-[112px] flex items-center justify-center mt-2 mb-4 pb-7">
                            <h3 data-no-translate="1" style="font-weight: 800;"
                                class="font-display-title text-[1.65rem] sm:text-[1.8rem] font-extrabold text-[#9e1b24] leading-[1.16] tracking-[-0.02em]">
                                Niat Baik<br>Hasil Baik
                            </h3>
                        </div>
                        <p class="text-[#9e1b24] text-sm sm:text-[15px] leading-relaxed font-medium">
                            Setiap pekerjaan berawal dari niat yang baik dan dijalankan dengan cara yang benar, karena dari situlah hasil yang baik lahir.
                        </p>
                    </div>

                    <div
                        class="nilai-card relative bg-white rounded-[30px] px-5 pt-16 pb-8 flex flex-col items-center text-center min-h-[340px]">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 w-44 sm:w-48 h-16 rounded-t-[28px] bg-white px-4 pt-3 pb-1 flex items-center justify-center">
                            <img src="{{ asset('assets/images/nilai-acc.png') }}" alt="Accountability Credibility Care"
                                class="w-full h-full object-contain">
                        </div>
                        <div class="min-h-[112px] flex items-center justify-center mt-2 mb-4">
                            <h3 data-no-translate="1" style="font-weight: 800;"
                                class="font-display-title text-[1.65rem] sm:text-[1.8rem] font-extrabold text-[#9e1b24] leading-[1.16] tracking-[-0.02em]">
                                Accountability<br>Credibility<br>Care
                            </h3>
                        </div>
                        <p class="text-[#9e1b24] text-sm sm:text-[15px] leading-relaxed font-medium">
                            Bertanggung jawab atas setiap tugas, menjaga kepercayaan yang diberikan, dan peduli pada kualitas produk yang sampai ke konsumen.
                        </p>
                    </div>

                    <div
                        class="nilai-card relative bg-white rounded-[30px] px-5 pt-16 pb-8 flex flex-col items-center text-center min-h-[340px]">
                        <div
                            class="absolute -top-8 left-1/2 -translate-x-1/2 w-44 sm:w-48 h-16 rounded-t-[26px] bg-white px-6 pt-3 pb-1 flex items-center justify-center">
                            <img src="{{ asset('assets/images/nilai-teruji-baru.png') }}?v=2" alt="Tekad Rencana Ulet Jeli Iman"
                                class="max-h-7 sm:max-h-8 w-auto object-contain">
                        </div>
                        <div class="min-h-[112px] flex items-center justify-center mt-2 mb-4">
                            <h3 data-no-translate="1" style="font-weight: 800;"
                                class="font-display-title text-[1.65rem] sm:text-[1.8rem] font-extrabold text-[#9e1b24] leading-[1.16] tracking-[-0.02em]">
                                Tekad Rencana<br>Ulet Jeli<br>Iman
                            </h3>
                        </div>
                        <p class="text-[#9e1b24] text-sm sm:text-[15px] leading-relaxed font-medium">
                            Punya tekad dan rencana yang jelas, tekun saat menghadapi kesulitan, teliti dalam bekerja, dan berpegang pada iman.
                        </p>
                    </div>

                    <div
                        class="nilai-card relative bg-white rounded-[30px] px-5 pt-16 pb-8 flex flex-col items-center text-center min-h-[340px]">
                        <div
                            class="absolute -top-10 left-1/2 -translate-x-1/2 w-36 sm:w-40 h-20 rounded-t-[26px] bg-white px-2 pt-1.5 pb-0.5 flex items-center justify-center">
                            <img src="{{ asset('assets/images/nilai-3h-baru.png') }}?v=2" alt="Humble Humility Humanity"
                                class="max-h-[57px] w-auto object-contain">
                        </div>
                        <div class="min-h-[112px] flex items-center justify-center mt-2 mb-4">
                            <h3 data-no-translate="1" style="font-weight: 800;"
                                class="font-display-title text-[1.65rem] sm:text-[1.8rem] font-extrabold text-[#9e1b24] leading-[1.16] tracking-[-0.02em]">
                                Humble<br>Humility<br>Humanity
                            </h3>
                        </div>
                        <p class="text-[#9e1b24] text-sm sm:text-[15px] leading-relaxed font-medium">
                            Rendah hati dalam bersikap, terbuka untuk belajar dari siapa pun, dan menghargai setiap orang yang bekerja bersama kita.
                        </p>
                    </div>
                </div>
            </div>

            @php
                $berandaPortals = [
                    [
                        'key' => 'jobstreet',
                        'name' => 'JobStreet',
                        'url' => 'https://id.jobstreet.com/',
                        'image' => asset('assets/images/portal-jobstreet.jpg') . '?v=4',
                        'summary' => 'Lowongan posisi staf profesional, teknik pabrik, hingga Management Trainee.',
                        'cta' => 'Buka profil JobStreet',
                    ],
                    [
                        'key' => 'linkedin',
                        'name' => 'LinkedIn',
                        'url' => 'https://www.linkedin.com/company/pt-sinar-sosro-gunung-slamat/',
                        'image' => asset('assets/images/portal-linkedin.jpg') . '?v=4',
                        'summary' => 'Informasi karier korporat, aktivitas tim, dan pembaruan rekrutmen resmi.',
                        'cta' => 'Buka halaman LinkedIn',
                    ],
                    [
                        'key' => 'kitalulus',
                        'name' => 'KitaLulus',
                        'url' => 'https://www.kitalulus.com/',
                        'image' => asset('assets/images/portal-kitalulus.png') . '?v=3',
                        'summary' => 'Lowongan operasional pabrik, distribusi, dan penempatan cabang wilayah.',
                        'cta' => 'Buka profil KitaLulus',
                    ],
                    [
                        'key' => 'instagram',
                        'name' => 'Instagram @sosrocareer',
                        'url' => 'https://www.instagram.com/sosrocareer/',
                        'image' => asset('assets/images/portal-instagram.jpg') . '?v=4',
                        'summary' => 'Update lowongan terbaru, info job fair, magang, dan budaya kerja PT Sinar Sosro Gunung Slamat.',
                        'cta' => 'Buka Instagram @sosrocareer',
                    ],
                ];
            @endphp

            <div id="perjalanan-karier" class="relative z-20 w-full pt-20 sm:pt-24 md:pt-28 pb-28 sm:pb-32 md:pb-36 select-none">

            <div class="absolute inset-0 pointer-events-none select-none z-10 overflow-hidden" aria-hidden="true">
                <svg class="hidden md:block absolute top-8 right-[6%] w-52 h-28 opacity-25" viewBox="0 0 220 120"
                    fill="none">
                    <path d="M10 95 C 65 20, 145 15, 210 65" stroke="#ffffff" stroke-width="1.5"
                        stroke-dasharray="5 8" stroke-linecap="round" />
                    <circle cx="52" cy="48" r="3.5" fill="#fde68a" />
                    <circle cx="176" cy="44" r="3" fill="#ffffff" />
                </svg>
                <svg class="hidden md:block absolute top-10 left-[5%] w-11 h-11 text-white/22 -rotate-20"
                    viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M32 6 C50 16 56 38 38 58 C18 48 12 26 32 6 Z" />
                    <path d="M32 14 L37 52" stroke-linecap="round" />
                </svg>
                <svg class="absolute top-12 left-[12%] sm:left-[15%] w-4 h-4 text-amber-200/75 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>
                <svg class="absolute top-14 right-[10%] sm:right-[14%] w-5 h-5 text-white/70 animate-pulse"
                    viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1.5l2.1 6.9 6.9 2.1-6.9 2.1L12 19.5l-2.1-6.9-6.9-2.1 6.9-2.1L12 1.5z" />
                </svg>
                <span class="hidden sm:block absolute top-28 left-[4%] w-8 h-8 rounded-full border-2 border-white/22"></span>
                <span class="hidden sm:block absolute top-36 left-[7.5%] w-2 h-2 rounded-full bg-amber-300/80"></span>
                <span class="hidden sm:block absolute top-32 right-[5%] w-9 h-9 rounded-full border-2 border-amber-200/30"></span>
                <span class="hidden lg:block absolute top-1/2 left-[3%] w-3.5 h-3.5 rounded-sm border border-white/30 rotate-45"></span>
                <span class="hidden lg:block absolute top-1/2 right-[3.5%] w-3.5 h-3.5 rounded-sm border border-amber-200/35 rotate-45"></span>
            </div>

            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -left-6 sm:-left-8 bottom-14 sm:bottom-18 w-44 sm:w-56 md:w-64 object-contain pointer-events-none select-none opacity-22 transform -scale-x-100 rotate-12 z-10">
            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -right-6 sm:-right-8 bottom-14 sm:bottom-18 w-48 sm:w-60 md:w-72 object-contain pointer-events-none select-none opacity-25 transform -rotate-12 z-10">

            <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto text-center mb-10 sm:mb-12">
                    <h2
                        class="font-display-title text-2xl sm:text-3xl md:text-4xl lg:text-[2.6rem] text-white font-bold tracking-tight drop-shadow-sm">
                        Kanal Lowongan Resmi Kami
                    </h2>
                    <p class="mt-4 text-sm sm:text-[15px] text-white/85 leading-relaxed">
                        Selain melalui situs ini, lowongan resmi PT Sinar Sosro Gunung Slamat juga dipublikasikan di JobStreet, LinkedIn, KitaLulus, dan Instagram @sosrocareer.
                    </p>
                </div>

                <div class="relative max-w-5xl mx-auto" id="berandaPortalCoverflow">
                    <button type="button" id="berandaPortalPrev" aria-label="Kanal sebelumnya"
                        class="cursor-pointer z-40 absolute left-0 sm:left-2 top-[40%] -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/95 hover:bg-white text-[#9e1820] shadow-lg flex items-center justify-center transition-all duration-200 active:scale-90">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button type="button" id="berandaPortalNext" aria-label="Kanal berikutnya"
                        class="cursor-pointer z-40 absolute right-0 sm:right-2 top-[40%] -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/95 hover:bg-white text-[#9e1820] shadow-lg flex items-center justify-center transition-all duration-200 active:scale-90">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div class="portal-coverflow-stage">
                        @foreach ($berandaPortals as $idx => $portal)
                            @php
                                $initialPos = match ($idx) {
                                    1 => 'center',
                                    0 => 'left',
                                    2 => 'right',
                                    default => 'hidden',
                                };
                            @endphp
                            <article
                                class="portal-coverflow-card w-[86%] sm:w-[70%] md:w-[60%] max-w-[580px]"
                                data-beranda-portal-card="{{ $idx }}"
                                data-pos="{{ $initialPos }}"
                                data-title="{{ $portal['name'] }}"
                                data-summary="{{ $portal['summary'] }}"
                                data-url="{{ $portal['url'] }}"
                                data-cta="{{ $portal['cta'] }}">
                                <div class="rounded-t-[20px] rounded-b-[10px] bg-[#1e2430] p-2 sm:p-2.5 shadow-[0_28px_70px_rgba(45,4,8,0.48)]">
                                    <div class="relative aspect-[16/9] rounded-[12px] overflow-hidden bg-white flex items-center justify-center">
                                        <img src="{{ $portal['image'] }}"
                                            alt="Profil resmi PT Sinar Sosro Gunung Slamat di {{ $portal['name'] }}"
                                            loading="lazy"
                                            class="w-full h-full object-contain bg-white select-none pointer-events-none">
                                    </div>
                                </div>
                                <div class="mx-auto w-[92%] h-2.5 rounded-b-xl bg-gradient-to-b from-slate-200 to-slate-400/90 shadow-sm"></div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-6 max-w-xl mx-auto text-center">
                        <h3 id="berandaPortalTitle" class="text-xl sm:text-2xl font-extrabold text-white">LinkedIn</h3>
                        <p id="berandaPortalSummary" class="mt-1.5 text-sm sm:text-[15px] text-white/85 leading-relaxed">
                            Informasi karier korporat, aktivitas tim, dan pembaruan rekrutmen resmi.
                        </p>
                        <div class="mt-5 flex items-center justify-center">
                            <a id="berandaPortalLink"
                                href="https://www.linkedin.com/company/pt-sinar-sosro-gunung-slamat/"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center px-6 py-2.5 rounded-full bg-white hover:bg-red-50 text-[#9e1820] text-sm font-bold shadow-lg shadow-red-950/20 transition-all duration-200 hover:-translate-y-0.5">
                                Buka halaman LinkedIn
                            </a>
                        </div>
                        <div class="mt-6 flex items-center justify-center gap-2">
                            @foreach ($berandaPortals as $idx => $portal)
                                <button type="button" data-beranda-portal-dot="{{ $idx }}"
                                    aria-label="Pilih {{ $portal['name'] }}"
                                    class="cursor-pointer h-2 rounded-full transition-all duration-300 {{ $idx === 1 ? 'w-8 bg-white' : 'w-2 bg-white/40 hover:bg-white/70' }}"></button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>

    <section id="budaya-kekeluargaan"
        class="relative w-full overflow-hidden bg-white pt-10 sm:pt-14 pb-16 sm:pb-20 lg:pb-24">
        <div class="pointer-events-none select-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-24 top-1/3 h-[380px] w-[380px] rounded-full bg-red-100/40 blur-3xl"></div>
            <div class="absolute -right-24 bottom-10 h-[420px] w-[420px] rounded-full bg-rose-100/45 blur-3xl"></div>
            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -left-16 bottom-6 w-56 sm:w-72 object-contain opacity-[0.06] -rotate-12">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
                <div class="lg:col-span-5 flex flex-col gap-5 sm:gap-6">
                    <div class="pt-2 lg:pt-4 pb-1 text-center lg:text-left">
                        <h2 style="font-weight: 700;"
                            class="text-[#B11116] font-bold text-3xl sm:text-4xl lg:text-[40px] leading-[1.12] tracking-[-0.02em]">
                            <span class="block">Bekerja dengan hati,</span>
                            <span class="block">Merajut Kekeluargaan</span>
                            <span class="block">Tanpa Batas</span>
                        </h2>
                        <div
                            class="mt-5 mx-auto lg:mx-0 h-1.5 w-20 rounded-full bg-gradient-to-r from-[#B11116] to-[#ff4757]">
                        </div>
                    </div>

                    <div
                        class="group aspect-[16/10] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                        <img src="{{ asset('assets/images/cukul/cukul-pemetik-teh.jpg') }}"
                            alt="Kebersamaan pemetik teh PT Sinar Sosro Gunung Slamat" loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>

                    <div class="grid grid-cols-2 gap-5 sm:gap-6 flex-1">
                        <div
                            class="group aspect-[4/3] lg:aspect-auto lg:min-h-[190px] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/beranda-galeri-bawah-1.jpg') }}?v={{ @filemtime(public_path('assets/images/beranda-galeri-bawah-1.jpg')) ?: 1 }}"
                                alt="Sesi diskusi dan pelatihan tim PT Sinar Sosro Gunung Slamat" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                        <div
                            class="group aspect-[4/3] lg:aspect-auto lg:min-h-[190px] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/beranda-galeri-bawah-2.jpg') }}?v={{ @filemtime(public_path('assets/images/beranda-galeri-bawah-2.jpg')) ?: 1 }}"
                                alt="Sesi pemaparan materi dan pelatihan karyawan PT Sinar Sosro Gunung Slamat" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 flex flex-col gap-5 sm:gap-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                        <div
                            class="group aspect-[16/10] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/outbound_sosro.png') }}"
                                alt="Kebersamaan tim PT Sinar Sosro Gunung Slamat" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                        <div
                            class="group aspect-[16/10] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/kegiatan sosial sosro.webp') }}"
                                alt="Kegiatan sosial dan kekeluargaan PT Sinar Sosro Gunung Slamat" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                    </div>

                    <div
                        class="group aspect-[21/9] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_16px_38px_rgba(177,17,22,0.14)]">
                        <img src="{{ asset('assets/images/training sosro.webp') }}"
                            alt="Pengembangan dan pelatihan karyawan PT Sinar Sosro Gunung Slamat" loading="lazy"
                            class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6 flex-1">
                        <div
                            class="group aspect-[16/10] lg:aspect-auto lg:min-h-[210px] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/beranda-galeri-bawah-3.jpg') }}?v={{ @filemtime(public_path('assets/images/beranda-galeri-bawah-3.jpg')) ?: 1 }}"
                                alt="Aktivasi acara brand TEBS PT Sinar Sosro Gunung Slamat" loading="lazy"
                                style="object-position: center 35%;"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                        <div
                            class="group aspect-[16/10] lg:aspect-auto lg:min-h-[210px] rounded-2xl overflow-hidden bg-white border border-red-100/80 shadow-[0_14px_34px_rgba(177,17,22,0.12)]">
                            <img src="{{ asset('assets/images/beranda-galeri-bawah-4.jpg') }}?v={{ @filemtime(public_path('assets/images/beranda-galeri-bawah-4.jpg')) ?: 1 }}"
                                alt="Booth aktivasi Tehbotol Sosro di acara publik PT Sinar Sosro Gunung Slamat" loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimoni-karyawan" class="relative w-full bg-white py-16 sm:py-20 md:py-24 select-none overflow-hidden">
        <div class="pointer-events-none select-none absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 opacity-65"
                style="background-image: radial-gradient(rgba(177, 17, 22, 0.14) 1.5px, transparent 1.5px); background-size: 24px 24px; mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, black 20%, transparent 85%); -webkit-mask-image: radial-gradient(ellipse 80% 75% at 50% 50%, black 20%, transparent 85%);">
            </div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 text-center mb-12 sm:mb-16 md:mb-20">
            <h2 style="font-weight: 800;"
                class="font-display-title text-2xl sm:text-3xl md:text-4xl font-extrabold text-[#B11116] tracking-tight">
                Apa Kata Karyawan Kami?
            </h2>
        </div>

        <div id="testimoniSliderArea" class="relative z-10 max-w-6xl mx-auto px-4 sm:px-8 md:px-12">

            <button type="button" id="testimoniPrevBtn" aria-label="Testimoni Sebelumnya"
                class="cursor-pointer z-30 absolute left-1 sm:left-2 md:left-3 top-1/2 -translate-y-1/2 flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-white hover:bg-[#B11116] text-[#B11116] hover:text-white border-2 border-red-100 hover:border-[#B11116] shadow-lg shadow-red-950/10 transition-all duration-200 active:scale-90">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button type="button" id="testimoniNextBtn" aria-label="Testimoni Berikutnya"
                class="cursor-pointer z-30 absolute right-1 sm:right-2 md:right-3 top-1/2 -translate-y-1/2 flex h-10 w-10 sm:h-12 sm:w-12 items-center justify-center rounded-full bg-white hover:bg-[#B11116] text-[#B11116] hover:text-white border-2 border-red-100 hover:border-[#B11116] shadow-lg shadow-red-950/10 transition-all duration-200 active:scale-90">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div class="mx-9 sm:mx-10 md:mx-12 relative">
                <div
                    class="absolute -bottom-3 -right-3 inset-x-4 top-4 rounded-[32px] bg-gradient-to-br from-[#B11116]/20 via-red-200/55 to-rose-200/65 -z-10 transform rotate-1">
                </div>
                <div
                    class="absolute -top-3 -left-2 inset-x-4 bottom-3 rounded-[32px] border-2 border-[#B11116]/20 bg-red-50/40 -z-10 transform -rotate-1">
                </div>

                <div class="relative min-h-[260px] sm:min-h-[240px] md:min-h-[250px] flex items-center">

                    <div class="testimoni-slide w-full transition-all duration-500 ease-out opacity-100 translate-x-0 relative z-10"
                        data-testimoni-idx="0">
                        <div
                            class="relative flex flex-col md:flex-row items-center md:items-end bg-white rounded-[28px] border border-red-100 shadow-[0_20px_50px_rgba(177,17,22,0.12)] px-6 pt-6 pb-7 sm:px-8 sm:py-8 md:pl-0 md:pr-12 md:py-9 overflow-visible">
                            <div
                                class="absolute top-0 inset-x-8 h-1.5 rounded-b-full bg-gradient-to-r from-[#B11116] via-[#ff4757] to-[#B11116]">
                            </div>

                            <div class="relative md:w-64 lg:w-72 shrink-0 flex justify-center items-end mb-5 md:mb-0">
                                <div
                                    class="w-40 h-36 sm:w-44 sm:h-40 md:w-48 md:h-44 rounded-t-full rounded-b-3xl bg-gradient-to-b from-[#e02430] to-[#B11116] shadow-lg shadow-red-900/20 relative overflow-hidden flex items-end justify-center">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="absolute -right-4 -bottom-4 w-28 object-contain opacity-25 transform -rotate-12 pointer-events-none">
                                </div>
                                <img src="{{ asset('assets/images/karyawan-1.webp') }}"
                                    alt="April Riya Enziliana - Product Portfolio" draggable="false"
                                    class="absolute bottom-0 w-36 sm:w-40 md:w-48 lg:w-52 h-auto object-contain drop-shadow-[0_12px_20px_rgba(45,4,7,0.28)] pointer-events-none">
                            </div>

                            <div class="flex-1 text-center md:text-left relative z-10">
                                <svg class="hidden sm:block absolute -top-4 right-0 w-16 h-16 md:w-20 md:h-20 text-[#B11116]/[0.07] pointer-events-none select-none"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>

                                <p
                                    class="text-slate-800 text-sm sm:text-base md:text-[17px] lg:text-[18px] leading-relaxed font-medium">
                                    “Lingkungan kerja yang produktif, dimana atasan dan rekan kerja sangat mensupport
                                    terhadap perkembangan kemampuan kinerja saya serta komunikasi yang terjalin dengan
                                    sangat baik.”
                                </p>
                                <div class="mt-5 inline-flex flex-col md:border-l-4 md:border-[#B11116] md:pl-3.5">
                                    <p class="font-extrabold text-slate-900 text-sm sm:text-base">April Riya Enziliana</p>
                                    <p class="text-[#B11116] italic text-xs sm:text-sm font-semibold">Product Portfolio
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimoni-slide w-full transition-all duration-500 ease-out opacity-0 translate-x-6 pointer-events-none hidden relative z-0"
                        data-testimoni-idx="1">
                        <div
                            class="relative flex flex-col md:flex-row items-center md:items-end bg-white rounded-[28px] border border-red-100 shadow-[0_20px_50px_rgba(177,17,22,0.12)] px-6 pt-6 pb-7 sm:px-8 sm:py-8 md:pl-0 md:pr-12 md:py-9 overflow-visible">
                            <div
                                class="absolute top-0 inset-x-8 h-1.5 rounded-b-full bg-gradient-to-r from-[#B11116] via-[#ff4757] to-[#B11116]">
                            </div>

                            <div class="relative md:w-64 lg:w-72 shrink-0 flex justify-center items-end mb-5 md:mb-0">
                                <div
                                    class="w-40 h-36 sm:w-44 sm:h-40 md:w-48 md:h-44 rounded-t-full rounded-b-3xl bg-gradient-to-b from-[#e02430] to-[#B11116] shadow-lg shadow-red-900/20 relative overflow-hidden flex items-end justify-center">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="absolute -right-4 -bottom-4 w-28 object-contain opacity-25 transform -rotate-12 pointer-events-none">
                                </div>
                                <img src="{{ asset('assets/images/karyawan-2.webp') }}"
                                    alt="Adeline Chrisatmaja - Accounting" draggable="false"
                                    class="absolute bottom-0 w-36 sm:w-40 md:w-48 lg:w-52 h-auto object-contain drop-shadow-[0_12px_20px_rgba(45,4,7,0.28)] pointer-events-none">
                            </div>

                            <div class="flex-1 text-center md:text-left relative z-10">
                                <svg class="hidden sm:block absolute -top-4 right-0 w-16 h-16 md:w-20 md:h-20 text-[#B11116]/[0.07] pointer-events-none select-none"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>

                                <p
                                    class="text-slate-800 text-sm sm:text-base md:text-[17px] lg:text-[18px] leading-relaxed font-medium">
                                    “Bangga menjadi bagian dari PT Sinar Sosro Gunung Slamat (SGS) dimana PT Sinar Sosro
                                    Gunung Slamat salah satu perusahaan pelopor teh nomor satu di Indonesia.”
                                </p>
                                <div class="mt-5 inline-flex flex-col md:border-l-4 md:border-[#B11116] md:pl-3.5">
                                    <p class="font-extrabold text-slate-900 text-sm sm:text-base">Adeline Chrisatmaja</p>
                                    <p class="text-[#B11116] italic text-xs sm:text-sm font-semibold">Accounting</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimoni-slide w-full transition-all duration-500 ease-out opacity-0 translate-x-6 pointer-events-none hidden relative z-0"
                        data-testimoni-idx="2">
                        <div
                            class="relative flex flex-col md:flex-row items-center md:items-end bg-white rounded-[28px] border border-red-100 shadow-[0_20px_50px_rgba(177,17,22,0.12)] px-6 pt-6 pb-7 sm:px-8 sm:py-8 md:pl-0 md:pr-12 md:py-9 overflow-visible">
                            <div
                                class="absolute top-0 inset-x-8 h-1.5 rounded-b-full bg-gradient-to-r from-[#B11116] via-[#ff4757] to-[#B11116]">
                            </div>

                            <div class="relative md:w-64 lg:w-72 shrink-0 flex justify-center items-end mb-5 md:mb-0">
                                <div
                                    class="w-40 h-36 sm:w-44 sm:h-40 md:w-48 md:h-44 rounded-t-full rounded-b-3xl bg-gradient-to-b from-[#e02430] to-[#B11116] shadow-lg shadow-red-900/20 relative overflow-hidden flex items-end justify-center">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="absolute -right-4 -bottom-4 w-28 object-contain opacity-25 transform -rotate-12 pointer-events-none">
                                </div>
                                <img src="{{ asset('assets/images/karyawan-3.webp') }}"
                                    alt="Gio Fandi - Food Service" draggable="false"
                                    class="absolute bottom-0 w-36 sm:w-40 md:w-48 lg:w-52 h-auto object-contain drop-shadow-[0_12px_20px_rgba(45,4,7,0.28)] pointer-events-none">
                            </div>

                            <div class="flex-1 text-center md:text-left relative z-10">
                                <svg class="hidden sm:block absolute -top-4 right-0 w-16 h-16 md:w-20 md:h-20 text-[#B11116]/[0.07] pointer-events-none select-none"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>

                                <p
                                    class="text-slate-800 text-sm sm:text-base md:text-[17px] lg:text-[18px] leading-relaxed font-medium">
                                    “Bergabung di SGS dengan filosofi "Niat Baik Hasil Baik" membantu saya menerapkan prinsip
                                    ini di dunia FMCG. Budaya kekeluargaan di SGS juga memudahkan adaptasi di lingkungan
                                    yang baru.”
                                </p>
                                <div class="mt-5 inline-flex flex-col md:border-l-4 md:border-[#B11116] md:pl-3.5">
                                    <p class="font-extrabold text-slate-900 text-sm sm:text-base">Gio Fandi</p>
                                    <p class="text-[#B11116] italic text-xs sm:text-sm font-semibold">Food Service</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimoni-slide w-full transition-all duration-500 ease-out opacity-0 translate-x-6 pointer-events-none hidden relative z-0"
                        data-testimoni-idx="3">
                        <div
                            class="relative flex flex-col md:flex-row items-center md:items-end bg-white rounded-[28px] border border-red-100 shadow-[0_20px_50px_rgba(177,17,22,0.12)] px-6 pt-6 pb-7 sm:px-8 sm:py-8 md:pl-0 md:pr-12 md:py-9 overflow-visible">
                            <div
                                class="absolute top-0 inset-x-8 h-1.5 rounded-b-full bg-gradient-to-r from-[#B11116] via-[#ff4757] to-[#B11116]">
                            </div>

                            <div class="relative md:w-64 lg:w-72 shrink-0 flex justify-center items-end mb-5 md:mb-0">
                                <div
                                    class="w-40 h-36 sm:w-44 sm:h-40 md:w-48 md:h-44 rounded-t-full rounded-b-3xl bg-gradient-to-b from-[#e02430] to-[#B11116] shadow-lg shadow-red-900/20 relative overflow-hidden flex items-end justify-center">
                                    <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                        class="absolute -right-4 -bottom-4 w-28 object-contain opacity-25 transform -rotate-12 pointer-events-none">
                                </div>
                                <img src="{{ asset('assets/images/karyawan-4.webp') }}"
                                    alt="Derian Felix - Brand Marketing" draggable="false"
                                    class="absolute bottom-0 w-36 sm:w-40 md:w-48 lg:w-52 h-auto object-contain drop-shadow-[0_12px_20px_rgba(45,4,7,0.28)] pointer-events-none">
                            </div>

                            <div class="flex-1 text-center md:text-left relative z-10">
                                <svg class="hidden sm:block absolute -top-4 right-0 w-16 h-16 md:w-20 md:h-20 text-[#B11116]/[0.07] pointer-events-none select-none"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>

                                <p
                                    class="text-slate-800 text-sm sm:text-base md:text-[17px] lg:text-[18px] leading-relaxed font-medium">
                                    “Budaya kebersamaan yang menjunjung tinggi nilai <em>Niat Baik Hasil Baik</em> yang
                                    menjadi landasan utama dalam etos bekerja dan berkarya di PT Sinar Sosro Gunung
                                    Slamat.”
                                </p>
                                <div class="mt-5 inline-flex flex-col md:border-l-4 md:border-[#B11116] md:pl-3.5">
                                    <p class="font-extrabold text-slate-900 text-sm sm:text-base">Derian Felix</p>
                                    <p class="text-[#B11116] italic text-xs sm:text-sm font-semibold">Brand Marketing</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flex items-center justify-center gap-2 mt-8 sm:mt-9" id="testimoniDots">
                <button type="button"
                    class="testimoni-dot w-8 h-2.5 rounded-full bg-[#B11116] transition-all duration-300 cursor-pointer shadow-xs"
                    data-testimoni-target="0" aria-label="Testimoni 1"></button>
                <button type="button"
                    class="testimoni-dot w-2.5 h-2.5 rounded-full bg-red-200 hover:bg-red-300 transition-all duration-300 cursor-pointer shadow-xs"
                    data-testimoni-target="1" aria-label="Testimoni 2"></button>
                <button type="button"
                    class="testimoni-dot w-2.5 h-2.5 rounded-full bg-red-200 hover:bg-red-300 transition-all duration-300 cursor-pointer shadow-xs"
                    data-testimoni-target="2" aria-label="Testimoni 3"></button>
                <button type="button"
                    class="testimoni-dot w-2.5 h-2.5 rounded-full bg-red-200 hover:bg-red-300 transition-all duration-300 cursor-pointer shadow-xs"
                    data-testimoni-target="3" aria-label="Testimoni 4"></button>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jobSearch = document.getElementById('jobSearch');
            const btnSearch = document.getElementById('btnSearch');
            const filterLocation = document.getElementById('filterLocation');
            const filterCategory = document.getElementById('filterCategory');
            const filterBidang = document.getElementById('filterBidang');
            const jobCount = document.getElementById('jobCount');
            const noJobFound = document.getElementById('noJobFound');
            const btnResetFilter = document.getElementById('btnResetFilter');
            const jobCards = document.querySelectorAll('.job-card');

            function updateBidangOptions() {
                if (!filterBidang || jobCards.length === 0) return;

                const searchVal = (jobSearch ? jobSearch.value : '').trim().toLowerCase();
                const locVal = (filterLocation ? filterLocation.value : '').trim().toLowerCase();
                const catVal = (filterCategory ? filterCategory.value : '').trim().toLowerCase();

                const prevSelectedVal = filterBidang.value;
                const availableBidangs = new Map();

                jobCards.forEach(card => {
                    const cardLoc = (card.dataset.location || '').toLowerCase();
                    const cardCat = (card.dataset.category || '').toLowerCase();
                    const cardSearch = (card.dataset.search || '').toLowerCase();
                    const cardBidName = card.dataset.bidangName || '';

                    const matchesLoc = !locVal || cardLoc === locVal;
                    const matchesCat = !catVal || cardCat === catVal;
                    const matchesSearch = !searchVal || cardSearch.includes(searchVal);

                    if (matchesLoc && matchesCat && matchesSearch && cardBidName.trim() !== '') {
                        availableBidangs.set(cardBidName.toLowerCase(), cardBidName);
                    }
                });

                filterBidang.innerHTML = '<option value="">Semua Bidang</option>';
                let stillHasSelected = false;

                availableBidangs.forEach((origName, lowerVal) => {
                    const opt = document.createElement('option');
                    opt.value = origName;
                    opt.textContent = origName;
                    if (prevSelectedVal && prevSelectedVal.toLowerCase() === lowerVal) {
                        opt.selected = true;
                        stillHasSelected = true;
                    }
                    filterBidang.appendChild(opt);
                });

                if (!stillHasSelected && prevSelectedVal !== '') {
                    filterBidang.value = '';
                }
                syncBidangCustomDropdown();
            }

            // Sync Custom Dropdown Options for Bidang dynamically
            function syncBidangCustomDropdown() {
                const bidangDropdown = document.querySelector('.custom-dropdown[data-target="filterBidang"]');
                if (!bidangDropdown || !filterBidang) return;

                const optionsContainer = bidangDropdown.querySelector('.dropdown-options');
                const triggerLabel = bidangDropdown.querySelector('.dropdown-label');
                const trigger = bidangDropdown.querySelector('.dropdown-trigger');
                if (!optionsContainer) return;

                optionsContainer.textContent = '';

                const buildDropdownOption = (value, label, isSelected) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.dataset.value = value;
                    btn.className = `dropdown-option w-full text-left px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-medium ${isSelected ? 'text-[#B11116] bg-red-50/70 font-semibold' : 'text-slate-700 hover:text-[#B11116] hover:bg-red-50/80'} flex items-center justify-between transition cursor-pointer`;

                    const span = document.createElement('span');
                    span.textContent = label;
                    btn.appendChild(span);

                    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    svg.setAttribute('class', `option-check ${isSelected ? '' : 'hidden'} w-4 h-4 text-[#B11116]`);
                    svg.setAttribute('fill', 'currentColor');
                    svg.setAttribute('viewBox', '0 0 20 20');
                    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('fill-rule', 'evenodd');
                    path.setAttribute('d', 'M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z');
                    path.setAttribute('clip-rule', 'evenodd');
                    svg.appendChild(path);
                    btn.appendChild(svg);

                    return btn;
                };

                optionsContainer.appendChild(buildDropdownOption('', 'Semua Bidang', !filterBidang.value));

                Array.from(filterBidang.options).forEach(opt => {
                    if (!opt.value) return;
                    optionsContainer.appendChild(
                        buildDropdownOption(opt.value, opt.textContent, filterBidang.value === opt.value)
                    );
                });

                if (triggerLabel) {
                    triggerLabel.textContent = filterBidang.value || 'Semua Bidang';
                    if (filterBidang.value) {
                        trigger.classList.add('text-slate-800');
                        trigger.classList.remove('text-[#c77a87]');
                    } else {
                        trigger.classList.remove('text-slate-800');
                        trigger.classList.add('text-[#c77a87]');
                    }
                }
            }

            function filterJobs() {
                const searchVal = (jobSearch ? jobSearch.value : '').trim().toLowerCase();
                const locVal = (filterLocation ? filterLocation.value : '').trim().toLowerCase();
                const catVal = (filterCategory ? filterCategory.value : '').trim().toLowerCase();
                const bidVal = (filterBidang ? filterBidang.value : '').trim().toLowerCase();

                let visibleCount = 0;

                jobCards.forEach(card => {
                    const cardLoc = (card.dataset.location || '').toLowerCase();
                    const cardCat = (card.dataset.category || '').toLowerCase();
                    const cardBid = (card.dataset.bidang || '').toLowerCase();
                    const cardSearch = (card.dataset.search || '').toLowerCase();

                    const matchesLoc = !locVal || cardLoc === locVal;
                    const matchesCat = !catVal || cardCat === catVal;
                    const matchesBid = !bidVal || cardBid === bidVal;
                    const matchesSearch = !searchVal || cardSearch.includes(searchVal);

                    if (matchesLoc && matchesCat && matchesBid && matchesSearch) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                if (jobCount) {
                    jobCount.textContent = visibleCount;
                }

                if (noJobFound) {
                    if (visibleCount === 0 && jobCards.length > 0) {
                        noJobFound.classList.remove('hidden');
                    } else {
                        noJobFound.classList.add('hidden');
                    }
                }
            }

            function submitSearchToLowongan() {
                const params = new URLSearchParams();
                if (jobSearch && jobSearch.value.trim()) {
                    params.set('search', jobSearch.value.trim());
                }
                if (filterLocation && filterLocation.value) {
                    params.set('location', filterLocation.value);
                }
                if (filterCategory && filterCategory.value) {
                    params.set('category', filterCategory.value);
                }
                if (filterBidang && filterBidang.value) {
                    params.set('bidang', filterBidang.value);
                }
                const query = params.toString();
                window.location.href = "{{ route('guest.lowongan') }}" + (query ? '?' + query + '#lowongan' : '#lowongan');
            }

            // HCI Search Clear Button (Nielsen Heuristic #3: User Control & Freedom)
            const btnClearSearch = document.getElementById('btnClearSearch');
            if (jobSearch) {
                jobSearch.addEventListener('input', function() {
                    if (btnClearSearch) {
                        if (jobSearch.value.trim().length > 0) {
                            btnClearSearch.classList.remove('hidden');
                        } else {
                            btnClearSearch.classList.add('hidden');
                        }
                    }
                });

                jobSearch.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        submitSearchToLowongan();
                    }
                });
            }

            if (btnClearSearch && jobSearch) {
                btnClearSearch.addEventListener('click', function() {
                    jobSearch.value = '';
                    btnClearSearch.classList.add('hidden');
                    jobSearch.focus();
                    updateBidangOptions();
                    filterJobs();
                });
            }

            if (btnSearch) {
                btnSearch.addEventListener('click', function() {
                    submitSearchToLowongan();
                });
            }

            // Custom Themed Dropdowns Controller
            const customDropdowns = document.querySelectorAll('.custom-dropdown');

            customDropdowns.forEach(dropdown => {
                const targetId = dropdown.dataset.target;
                const hiddenSelect = document.getElementById(targetId);
                const trigger = dropdown.querySelector('.dropdown-trigger');
                const menu = dropdown.querySelector('.dropdown-menu');
                const label = dropdown.querySelector('.dropdown-label');
                const chevron = dropdown.querySelector('.dropdown-chevron');
                const defaultText = label?.dataset.default || 'Pilih';

                if (!trigger || !menu) return;

                function openDropdown() {
                    customDropdowns.forEach(other => {
                        if (other !== dropdown) {
                            other.querySelector('.dropdown-menu')?.classList.add('hidden');
                            other.querySelector('.dropdown-chevron')?.classList.remove(
                                'rotate-180');
                        }
                    });
                    menu.classList.remove('hidden');
                    chevron?.classList.add('rotate-180');
                }

                function closeDropdown() {
                    menu.classList.add('hidden');
                    chevron?.classList.remove('rotate-180');
                }

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (menu.classList.contains('hidden')) {
                        openDropdown();
                    } else {
                        closeDropdown();
                    }
                });

                function updateUiSelection(val, text) {
                    if (label) {
                        label.textContent = val ? text : defaultText;
                        if (val) {
                            label.classList.add('text-slate-800');
                            label.classList.remove('text-[#c77a87]');
                        } else {
                            label.classList.remove('text-slate-800');
                            label.classList.add('text-[#c77a87]');
                        }
                    }

                    dropdown.querySelectorAll('.dropdown-option').forEach(opt => {
                        const optVal = opt.dataset.value;
                        const check = opt.querySelector('.option-check');
                        if (optVal === val) {
                            opt.classList.add('text-[#B11116]', 'bg-red-50/70', 'font-semibold');
                            opt.classList.remove('text-slate-700');
                            check?.classList.remove('hidden');
                        } else {
                            opt.classList.remove('text-[#B11116]', 'bg-red-50/70', 'font-semibold');
                            opt.classList.add('text-slate-700');
                            check?.classList.add('hidden');
                        }
                    });
                }

                dropdown.addEventListener('click', (e) => {
                    const optionBtn = e.target.closest('.dropdown-option');
                    if (optionBtn) {
                        const val = optionBtn.dataset.value;
                        const text = optionBtn.querySelector('span')?.textContent || '';
                        if (hiddenSelect) {
                            hiddenSelect.value = val;
                            hiddenSelect.dispatchEvent(new Event('change'));
                        }
                        updateUiSelection(val, text);
                        closeDropdown();
                    }
                });

                // Sync initial selection
                if (hiddenSelect && hiddenSelect.value) {
                    const currentOpt = hiddenSelect.options[hiddenSelect.selectedIndex];
                    updateUiSelection(hiddenSelect.value, currentOpt ? currentOpt.textContent : hiddenSelect
                        .value);
                }
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.custom-dropdown')) {
                    customDropdowns.forEach(dropdown => {
                        dropdown.querySelector('.dropdown-menu')?.classList.add('hidden');
                        dropdown.querySelector('.dropdown-chevron')?.classList.remove('rotate-180');
                    });
                }
            });

            // Close dropdowns on Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    customDropdowns.forEach(dropdown => {
                        dropdown.querySelector('.dropdown-menu')?.classList.add('hidden');
                        dropdown.querySelector('.dropdown-chevron')?.classList.remove('rotate-180');
                    });
                }
            });

            if (filterLocation) {
                filterLocation.addEventListener('change', function() {
                    updateBidangOptions();
                });
            }

            if (filterCategory) {
                filterCategory.addEventListener('change', function() {
                    updateBidangOptions();
                });
            }

            if (btnResetFilter) {
                btnResetFilter.addEventListener('click', function() {
                    if (jobSearch) {
                        jobSearch.value = '';
                        if (btnClearSearch) btnClearSearch.classList.add('hidden');
                    }
                    if (filterLocation) filterLocation.value = '';
                    if (filterCategory) filterCategory.value = '';
                    if (filterBidang) filterBidang.value = '';

                    // Reset custom dropdown UI labels
                    customDropdowns.forEach(dropdown => {
                        const label = dropdown.querySelector('.dropdown-label');
                        const defaultText = label?.dataset.default || 'Semua';
                        if (label) {
                            label.textContent = defaultText;
                            label.classList.remove('text-slate-800');
                            label.classList.add('text-[#c77a87]');
                        }
                        dropdown.querySelectorAll('.dropdown-option').forEach(opt => {
                            const check = opt.querySelector('.option-check');
                            if (!opt.dataset.value) {
                                opt.classList.add('text-[#B11116]', 'bg-red-50/70',
                                    'font-semibold');
                                opt.classList.remove('text-slate-700');
                                check?.classList.remove('hidden');
                            } else {
                                opt.classList.remove('text-[#B11116]', 'bg-red-50/70',
                                    'font-semibold');
                                opt.classList.add('text-slate-700');
                                check?.classList.add('hidden');
                            }
                        });
                    });

                    updateBidangOptions();
                    filterJobs();
                });
            }

            // Sync with URL params if any
            const urlParams = new URLSearchParams(window.location.search);
            let hasParams = false;
            if (urlParams.get('search') && jobSearch) {
                jobSearch.value = urlParams.get('search');
                hasParams = true;
            }
            if (urlParams.get('location') && filterLocation) {
                filterLocation.value = urlParams.get('location');
                hasParams = true;
            }
            if (urlParams.get('category') && filterCategory) {
                filterCategory.value = urlParams.get('category');
                hasParams = true;
            }
            updateBidangOptions();
            if (urlParams.get('bidang') && filterBidang) {
                filterBidang.value = urlParams.get('bidang');
                hasParams = true;
            }
            filterJobs();

            // Hero Jumbotron Slider (Work Together As A Team & Be Part of Something Bigger)
            const slides = document.querySelectorAll('#jumbotronSlider .slide-item');
            const dots = document.querySelectorAll('#sliderDots .slider-dot');
            const prevBtn = document.getElementById('prevSlideBtn');
            const nextBtn = document.getElementById('nextSlideBtn');
            let currentSlide = 0;
            let slideTimer = null;

            function showSlide(index) {
                if (!slides.length) return;
                currentSlide = (index + slides.length) % slides.length;

                slides.forEach((slide, i) => {
                    if (i === currentSlide) {
                        slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                        slide.classList.add('opacity-100', 'pointer-events-auto', 'z-10');
                    } else {
                        slide.classList.remove('opacity-100', 'pointer-events-auto', 'z-10');
                        slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                    }
                });

                dots.forEach((dot, i) => {
                    if (i === currentSlide) {
                        dot.classList.remove('w-2', 'bg-white/40');
                        dot.classList.add('w-8', 'bg-white');
                    } else {
                        dot.classList.remove('w-8', 'bg-white');
                        dot.classList.add('w-2', 'bg-white/40');
                    }
                });

                // Auto running / pause video pada Slide 3
                const slideVideo = document.getElementById('slideHeroVideoIframe');
                if (slideVideo && slideVideo.contentWindow) {
                    if (currentSlide === 2) {
                        slideVideo.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}',
                            '*');
                    } else {
                        slideVideo.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}',
                            '*');
                    }
                }
            }

            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            function prevSlide() {
                showSlide(currentSlide - 1);
            }

            function startSlideTimer() {
                stopSlideTimer();
                slideTimer = setInterval(nextSlide, 6000);
            }

            function stopSlideTimer() {
                if (slideTimer) {
                    clearInterval(slideTimer);
                    slideTimer = null;
                }
            }

            if (slides.length > 1) {
                dots.forEach((dot, idx) => {
                    dot.addEventListener('click', () => {
                        showSlide(idx);
                        startSlideTimer();
                    });
                });

                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        prevSlide();
                        startSlideTimer();
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        nextSlide();
                        startSlideTimer();
                    });
                }

                const heroSection = document.getElementById('beranda');
                if (heroSection) {
                    heroSection.addEventListener('mouseenter', stopSlideTimer);
                    heroSection.addEventListener('mouseleave', startSlideTimer);

                    // Touch swipe support on mobile
                    let touchStartX = 0;
                    heroSection.addEventListener('touchstart', (e) => {
                        touchStartX = e.changedTouches[0].screenX;
                    }, {
                        passive: true
                    });

                    heroSection.addEventListener('touchend', (e) => {
                        const touchEndX = e.changedTouches[0].screenX;
                        const diff = touchStartX - touchEndX;
                        if (Math.abs(diff) > 45) {
                            if (diff > 0) nextSlide();
                            else prevSlide();
                            startSlideTimer();
                        }
                    }, {
                        passive: true
                    });
                }

                startSlideTimer();
            }
        });
    </script>

    <div id="modalBelumLogin"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all"
        role="dialog" aria-modal="true">
        <div
            class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200 transform transition-all">
            <div class="p-6 text-center">
                <div
                    class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 mx-auto mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900">
                    Masuk ke Akun Diperlukan
                </h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Anda harus masuk (login) ke akun Anda terlebih dahulu untuk dapat melamar posisi <span
                        id="modalLoginJobTitle" class="font-semibold text-slate-800"></span>.
                </p>
            </div>
            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <button type="button" onclick="tutupModalBelumLogin()"
                    class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-semibold text-sm transition cursor-pointer">
                    Batal
                </button>
                <a href="{{ route('guest.login') }}?required=1"
                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#B11116] hover:bg-[#940e13] text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Masuk Sekarang
                </a>
            </div>
        </div>
    </div>

    <div id="modalBelumBiodata"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all"
        role="dialog" aria-modal="true">
        <div
            class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200 transform transition-all">
            <div class="p-6 text-center">
                <div
                    class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 mx-auto mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900">
                    Lengkapi Biodata Anda
                </h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Anda harus melengkapi data biodata pelamar terlebih dahulu sebelum dapat melamar posisi <span
                        id="modalBiodataJobTitle" class="font-semibold text-slate-800"></span>.
                </p>
            </div>
            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <button type="button" onclick="tutupModalBelumBiodata()"
                    class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-semibold text-sm transition cursor-pointer">
                    Batal
                </button>
                <a href="{{ route('biodata.create') }}?required=1"
                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#B11116] hover:bg-[#940e13] text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Isi Biodata Sekarang
                </a>
            </div>
        </div>
    </div>

    <div id="modalKonfirmasiLamar"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all"
        role="dialog" aria-modal="true">
        <div
            class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200 transform transition-all">
            <div class="p-6 text-center">
                <div
                    class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center text-[#B11116] mx-auto mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900">
                    Kirim Lamaran Pekerjaan?
                </h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Apakah Anda yakin ingin mengirimkan lamaran untuk posisi <span id="modalLamarJobTitle"
                        class="font-semibold text-slate-800"></span>?
                </p>
            </div>
            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                <button type="button" onclick="tutupModalLamar()"
                    class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-semibold text-sm transition cursor-pointer">
                    Batal
                </button>
                <button type="button" id="btnSubmitLamar"
                    class="inline-flex items-center justify-center gap-1.5 min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#B11116] hover:bg-[#940e13] text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Ya, Kirim Lamaran
                </button>
            </div>
        </div>
    </div>

    <div id="modalAkunAdmin"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all"
        role="dialog" aria-modal="true">
        <div
            class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200 transform transition-all">
            <div class="p-6 text-center">
                <div
                    class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 mx-auto mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900">
                    Akses Dibatasi
                </h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Anda sedang masuk sebagai <span class="font-semibold text-slate-800">Administrator</span>. Akun
                    Administrator tidak dapat melamar lowongan pekerjaan. Silakan gunakan akun Pelamar untuk melamar
                    lowongan.
                </p>
            </div>
            <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end">
                <button type="button" onclick="tutupModalAkunAdmin()"
                    class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-semibold text-sm transition cursor-pointer">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        function getJobTitle(trigger) {
            if (typeof trigger === 'string') return trigger;
            return (trigger && trigger.dataset && trigger.dataset.title) ? trigger.dataset.title : '';
        }

        function handleBelumLogin(trigger) {
            const title = getJobTitle(trigger);
            const titleEl = document.getElementById('modalLoginJobTitle');
            if (titleEl) titleEl.textContent = title;
            const modal = document.getElementById('modalBelumLogin');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function tutupModalBelumLogin() {
            const modal = document.getElementById('modalBelumLogin');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function handleBelumBiodata(trigger) {
            const title = getJobTitle(trigger);
            const titleEl = document.getElementById('modalBiodataJobTitle');
            if (titleEl) titleEl.textContent = title;
            const modal = document.getElementById('modalBelumBiodata');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function tutupModalBelumBiodata() {
            const modal = document.getElementById('modalBelumBiodata');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function handleAkunAdmin() {
            const modal = document.getElementById('modalAkunAdmin');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function tutupModalAkunAdmin() {
            const modal = document.getElementById('modalAkunAdmin');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        let pendingLamarForm = null;
        let pendingLamarButton = null;

        function konfirmasiLamar(button) {
            const title = getJobTitle(button);
            pendingLamarButton = button;
            pendingLamarForm = button.closest('form');

            const titleEl = document.getElementById('modalLamarJobTitle');
            if (titleEl) {
                titleEl.textContent = title;
            }

            const modal = document.getElementById('modalKonfirmasiLamar');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function tutupModalLamar() {
            const modal = document.getElementById('modalKonfirmasiLamar');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            pendingLamarForm = null;
            pendingLamarButton = null;
        }

        document.getElementById('btnSubmitLamar')?.addEventListener('click', function() {
            if (pendingLamarForm && pendingLamarButton) {
                const submittingLabel = localStorage.getItem('preferred_lang') === 'en' ? 'Submitting...' : 'Mengirim...';
                this.disabled = true;
                this.textContent = submittingLabel;
                pendingLamarButton.disabled = true;
                pendingLamarButton.textContent = submittingLabel;
                pendingLamarForm.submit();
            }
        });

        // Hero Video Modal Functions
        function bukaModalHeroVideo() {
            const modal = document.getElementById('modalHeroVideo');
            const modalIframe = document.getElementById('modalHeroVideoIframe');
            const slideVideo = document.getElementById('slideHeroVideoIframe');

            // Hentikan sejenak video di slide saat modal terbuka
            if (slideVideo && slideVideo.contentWindow) {
                slideVideo.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
            }

            // Muat video ke dalam modal dengan suara aktif
            if (modalIframe && modalIframe.dataset.src) {
                modalIframe.src = modalIframe.dataset.src;
            }

            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function tutupModalHeroVideo() {
            const modal = document.getElementById('modalHeroVideo');
            const modalIframe = document.getElementById('modalHeroVideoIframe');
            const slideVideo = document.getElementById('slideHeroVideoIframe');

            // Kosongkan src iframe modal agar audio segera berhenti
            if (modalIframe) {
                modalIframe.src = '';
            }

            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            // Lanjutkan kembali pemutaran video di slide jika pengguna masih berada di slide 3
            if (typeof currentSlide !== 'undefined' && currentSlide === 2 && slideVideo && slideVideo.contentWindow) {
                slideVideo.contentWindow.postMessage('{"event":"command","func":"playVideo","args":""}', '*');
            }
        }

        // Tutup modal ketika klik area background (backdrop)
        ['modalBelumLogin', 'modalBelumBiodata', 'modalKonfirmasiLamar', 'modalAkunAdmin', 'modalHeroVideo'].forEach(
            function(id) {
                const modalEl = document.getElementById(id);
                if (modalEl) {
                    modalEl.addEventListener('click', function(e) {
                        if (e.target === modalEl) {
                            modalEl.classList.add('hidden');
                            modalEl.classList.remove('flex');
                        }
                    });
                }
            });

        // Tutup modal ketika tombol Escape ditekan
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalBelumLogin();
                tutupModalBelumBiodata();
                tutupModalLamar();
                tutupModalAkunAdmin();
                tutupModalHeroVideo();
            }
        });

        // About Photo-Only Slider Controller (Hanya Gambar yang Bergeser)
        (function() {
            const photoSlides = document.querySelectorAll('.about-photo-slide');
            const photoDots = document.querySelectorAll('.about-photo-dot');
            const prevBtn = document.getElementById('aboutPhotoPrevBtn');
            const nextBtn = document.getElementById('aboutPhotoNextBtn');
            const sliderCard = document.getElementById('aboutPhotoSliderCard');

            if (!photoSlides.length) return;

            let currentPhotoIdx = 0;
            let photoTimer = null;

            function showPhoto(index) {
                if (index < 0) index = photoSlides.length - 1;
                if (index >= photoSlides.length) index = 0;
                currentPhotoIdx = index;

                photoSlides.forEach((slide, i) => {
                    if (i === currentPhotoIdx) {
                        slide.classList.remove('opacity-0', 'pointer-events-none', 'z-0');
                        slide.classList.add('opacity-100', 'z-10');
                    } else {
                        slide.classList.remove('opacity-100', 'z-10');
                        slide.classList.add('opacity-0', 'pointer-events-none', 'z-0');
                    }
                });

                photoDots.forEach((dot, i) => {
                    if (i === currentPhotoIdx) {
                        dot.classList.remove('w-2', 'bg-red-200');
                        dot.classList.add('w-7', 'bg-[#B11116]');
                    } else {
                        dot.classList.remove('w-7', 'bg-[#B11116]');
                        dot.classList.add('w-2', 'bg-red-200');
                    }
                });
            }

            function nextPhoto() {
                showPhoto(currentPhotoIdx + 1);
            }

            function prevPhoto() {
                showPhoto(currentPhotoIdx - 1);
            }

            function startPhotoTimer() {
                stopPhotoTimer();
                photoTimer = setInterval(nextPhoto, 4500);
            }

            function stopPhotoTimer() {
                if (photoTimer) {
                    clearInterval(photoTimer);
                    photoTimer = null;
                }
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    nextPhoto();
                    startPhotoTimer();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    prevPhoto();
                    startPhotoTimer();
                });
            }

            photoDots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    showPhoto(i);
                    startPhotoTimer();
                });
            });

            if (sliderCard) {
                sliderCard.addEventListener('mouseenter', stopPhotoTimer);
                sliderCard.addEventListener('mouseleave', startPhotoTimer);

                let touchStartX = 0;
                sliderCard.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, {
                    passive: true
                });

                sliderCard.addEventListener('touchend', (e) => {
                    const touchEndX = e.changedTouches[0].screenX;
                    const diff = touchStartX - touchEndX;
                    if (Math.abs(diff) > 40) {
                        if (diff > 0) nextPhoto();
                        else prevPhoto();
                        startPhotoTimer();
                    }
                }, {
                    passive: true
                });
            }

            startPhotoTimer();
        })();

        (function() {
            // Infinite Auto-Looping + Manual Drag/Swipe Slider untuk Produk Sosro
            const marqueeViewport = document.getElementById('productMarqueeViewport');
            const marqueeTrack = document.getElementById('productMarqueeTrack');

            if (marqueeViewport && marqueeTrack) {
                let offsetX = 0;
                const autoSpeed = 0.85; // Kecepatan gerak otomatis (px per frame)
                let isDragging = false;
                let startClientX = 0;
                let startOffsetX = 0;

                function getHalfWidth() {
                    return marqueeTrack.scrollWidth / 2;
                }

                function normalizeOffset(val) {
                    const half = getHalfWidth();
                    if (!half || half <= 0) return 0;
                    return ((val % half) + half) % half;
                }

                function renderMarquee() {
                    if (!isDragging) {
                        offsetX = normalizeOffset(offsetX + autoSpeed);
                    }
                    marqueeTrack.style.transform = `translate3d(${-offsetX}px, 0, 0)`;
                    requestAnimationFrame(renderMarquee);
                }

                // Mouse Drag Events
                marqueeViewport.addEventListener('mousedown', (e) => {
                    isDragging = true;
                    startClientX = e.clientX;
                    startOffsetX = offsetX;
                });

                window.addEventListener('mousemove', (e) => {
                    if (!isDragging) return;
                    const deltaX = e.clientX - startClientX;
                    offsetX = normalizeOffset(startOffsetX - deltaX);
                }, {
                    passive: true
                });

                window.addEventListener('mouseup', () => {
                    if (isDragging) {
                        isDragging = false;
                    }
                });

                // Touch Swipe Events (Mobile / Tablet)
                marqueeViewport.addEventListener('touchstart', (e) => {
                    if (!e.touches || !e.touches.length) return;
                    isDragging = true;
                    startClientX = e.touches[0].clientX;
                    startOffsetX = offsetX;
                }, {
                    passive: true
                });

                marqueeViewport.addEventListener('touchmove', (e) => {
                    if (!isDragging || !e.touches || !e.touches.length) return;
                    const deltaX = e.touches[0].clientX - startClientX;
                    offsetX = normalizeOffset(startOffsetX - deltaX);
                }, {
                    passive: true
                });

                marqueeViewport.addEventListener('touchend', () => {
                    isDragging = false;
                }, {
                    passive: true
                });

                marqueeViewport.addEventListener('touchcancel', () => {
                    isDragging = false;
                }, {
                    passive: true
                });

                // Trackpad / Horizontal Wheel Support
                marqueeViewport.addEventListener('wheel', (e) => {
                    if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
                        e.preventDefault();
                        offsetX = normalizeOffset(offsetX + e.deltaX);
                    }
                }, {
                    passive: false
                });

                requestAnimationFrame(renderMarquee);
            }

            // Slider Testimoni Karyawan ("APA KATA KARYAWAN KAMI?") - 3 Orang
            const testimoniSlides = document.querySelectorAll('#testimoni-karyawan .testimoni-slide');
            const testimoniDots = document.querySelectorAll('#testimoniDots .testimoni-dot');
            const testimoniPrevBtn = document.getElementById('testimoniPrevBtn');
            const testimoniNextBtn = document.getElementById('testimoniNextBtn');
            const testimoniArea = document.getElementById('testimoniSliderArea');
            let currentTestimoniIdx = 0;
            let testimoniTimer = null;

            function showTestimoniSlide(index) {
                if (!testimoniSlides.length) return;
                currentTestimoniIdx = (index + testimoniSlides.length) % testimoniSlides.length;

                testimoniSlides.forEach((slide, i) => {
                    if (i === currentTestimoniIdx) {
                        slide.classList.remove('hidden', 'opacity-0', 'translate-x-6', 'pointer-events-none',
                            'z-0');
                        slide.classList.add('opacity-100', 'translate-x-0', 'z-10');
                    } else {
                        slide.classList.remove('opacity-100', 'translate-x-0', 'z-10');
                        slide.classList.add('hidden', 'opacity-0', 'translate-x-6', 'pointer-events-none',
                            'z-0');
                    }
                });

                testimoniDots.forEach((dot, i) => {
                    if (i === currentTestimoniIdx) {
                        dot.classList.remove('w-2.5', 'bg-red-200', 'hover:bg-red-300');
                        dot.classList.add('w-8', 'bg-[#B11116]');
                    } else {
                        dot.classList.remove('w-8', 'bg-[#B11116]');
                        dot.classList.add('w-2.5', 'bg-red-200', 'hover:bg-red-300');
                    }
                });
            }

            function nextTestimoni() {
                showTestimoniSlide(currentTestimoniIdx + 1);
            }

            function prevTestimoni() {
                showTestimoniSlide(currentTestimoniIdx - 1);
            }

            function startTestimoniTimer() {
                stopTestimoniTimer();
                testimoniTimer = setInterval(nextTestimoni, 6000);
            }

            function stopTestimoniTimer() {
                if (testimoniTimer) {
                    clearInterval(testimoniTimer);
                    testimoniTimer = null;
                }
            }

            if (testimoniSlides.length > 1) {
                if (testimoniPrevBtn) {
                    testimoniPrevBtn.addEventListener('click', () => {
                        prevTestimoni();
                        startTestimoniTimer();
                    });
                }

                if (testimoniNextBtn) {
                    testimoniNextBtn.addEventListener('click', () => {
                        nextTestimoni();
                        startTestimoniTimer();
                    });
                }

                testimoniDots.forEach((dot, idx) => {
                    dot.addEventListener('click', () => {
                        showTestimoniSlide(idx);
                        startTestimoniTimer();
                    });
                });

                if (testimoniArea) {
                    testimoniArea.addEventListener('mouseenter', stopTestimoniTimer);
                    testimoniArea.addEventListener('mouseleave', startTestimoniTimer);

                    let touchStartX = 0;
                    testimoniArea.addEventListener('touchstart', (e) => {
                        if (e.changedTouches && e.changedTouches.length) {
                            touchStartX = e.changedTouches[0].screenX;
                        }
                    }, {
                        passive: true
                    });

                    testimoniArea.addEventListener('touchend', (e) => {
                        if (e.changedTouches && e.changedTouches.length) {
                            const diff = touchStartX - e.changedTouches[0].screenX;
                            if (Math.abs(diff) > 40) {
                                if (diff > 0) nextTestimoni();
                                else prevTestimoni();
                                startTestimoniTimer();
                            }
                        }
                    }, {
                        passive: true
                    });
                }

                startTestimoniTimer();
            }
        })();

        /* PROGRAM KAMI: 3D Flip Card & Scroll Trigger Interaction */
        (function() {
            const programSection = document.getElementById('program-kami');
            const flipCards = document.querySelectorAll('.program-flip-card');

            if (!programSection || !flipCards.length) return;

            let hasTeased = false;

            // Intersection Observer untuk mendeteksi ketika section masuk viewport
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            programSection.classList.add('in-view');

                            // Jalankan efek intip (teaser peek) sekali saat pengguna scroll sampai ke section
                            if (!hasTeased) {
                                hasTeased = true;
                                flipCards.forEach((card, index) => {
                                    setTimeout(() => {
                                        card.classList.add('teaser-peek');
                                        setTimeout(() => {
                                            card.classList.remove(
                                                'teaser-peek');
                                        }, 850);
                                    }, index * 200 + 150);
                                });
                            }
                        }
                    });
                }, {
                    threshold: 0.2,
                    rootMargin: '0px 0px -40px 0px'
                });

                observer.observe(programSection);
            } else {
                // Fallback untuk browser tanpa IntersectionObserver
                programSection.classList.add('in-view');
            }
        })();

        (function initBerandaPortalCoverflow() {
            const root = document.getElementById('berandaPortalCoverflow');
            if (!root) return;

            const cards = Array.from(root.querySelectorAll('[data-beranda-portal-card]'));
            const dots = Array.from(root.querySelectorAll('[data-beranda-portal-dot]'));
            const prevBtn = document.getElementById('berandaPortalPrev');
            const nextBtn = document.getElementById('berandaPortalNext');
            const titleEl = document.getElementById('berandaPortalTitle');
            const summaryEl = document.getElementById('berandaPortalSummary');
            const linkEl = document.getElementById('berandaPortalLink');
            let activeIdx = 1;

            const render = () => {
                const total = cards.length;
                if (!total) return;
                const leftIdx = (activeIdx - 1 + total) % total;
                const rightIdx = (activeIdx + 1) % total;

                cards.forEach((card, idx) => {
                    if (idx === activeIdx) {
                        card.dataset.pos = 'center';
                    } else if (idx === leftIdx) {
                        card.dataset.pos = 'left';
                    } else if (idx === rightIdx) {
                        card.dataset.pos = 'right';
                    } else {
                        card.dataset.pos = 'hidden';
                    }
                });

                dots.forEach((dot, idx) => {
                    const active = idx === activeIdx;
                    dot.className = 'cursor-pointer h-2 rounded-full transition-all duration-300 ' + (
                        active ? 'w-8 bg-white' : 'w-2 bg-white/40 hover:bg-white/70'
                    );
                });

                const current = cards[activeIdx];
                if (current) {
                    const tr = (txt) => (typeof window.translateSosroPhrase === 'function' ? window.translateSosroPhrase(txt) : txt);
                    if (titleEl) titleEl.textContent = current.dataset.title || '';
                    if (summaryEl) summaryEl.textContent = tr(current.dataset.summary || '');
                    if (linkEl) {
                        linkEl.textContent = tr(current.dataset.cta || 'Kunjungi');
                        linkEl.href = current.dataset.url || '#';
                    }
                }
            };

            window.addEventListener('sosro:language-changed', render);

            cards.forEach((card, idx) => {
                card.addEventListener('click', () => {
                    if (idx !== activeIdx) {
                        activeIdx = idx;
                        render();
                    }
                });
            });

            prevBtn?.addEventListener('click', () => {
                activeIdx = (activeIdx - 1 + cards.length) % cards.length;
                render();
            });

            nextBtn?.addEventListener('click', () => {
                activeIdx = (activeIdx + 1) % cards.length;
                render();
            });

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    activeIdx = idx;
                    render();
                });
            });

            let portalSwipeStartX = 0;
            root.addEventListener('touchstart', (e) => {
                portalSwipeStartX = e.changedTouches[0].clientX;
            }, { passive: true });
            root.addEventListener('touchend', (e) => {
                const dx = e.changedTouches[0].clientX - portalSwipeStartX;
                if (Math.abs(dx) > 40) {
                    activeIdx = dx < 0
                        ? (activeIdx + 1) % cards.length
                        : (activeIdx - 1 + cards.length) % cards.length;
                    render();
                }
            }, { passive: true });

            render();
        })();
    </script>

    <div id="modalHeroVideo"
        class="fixed inset-0 z-[110] hidden items-center justify-center p-4 sm:p-6 md:p-8 bg-slate-950/85 backdrop-blur-md transition-all"
        role="dialog" aria-modal="true">
        <div class="relative w-full max-w-5xl bg-black rounded-3xl overflow-hidden shadow-2xl border border-white/20">
            <button type="button" onclick="tutupModalHeroVideo()" aria-label="Tutup Video"
                class="absolute top-4 right-4 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-black/70 text-white hover:bg-black/95 transition border border-white/25 cursor-pointer shadow-lg hover:scale-105">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="aspect-video w-full flex items-center justify-center bg-black text-white relative">
                <iframe id="modalHeroVideoIframe" class="w-full h-full object-cover" src=""
                    data-src="https://www.youtube.com/embed/e7Nu2X_7NjQ?si=_mqjSo5AN_Hsws5V&autoplay=1&controls=1&rel=0&modestbranding=1"
                    title="Sosro Story Theater Video" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
@endsection
