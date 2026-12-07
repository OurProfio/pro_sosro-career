@extends('guest.layouts.index')

@section('title', 'Program')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .font-brand-scope,
        #beranda-program,
        #beranda-program button,
        #beranda-program a,
        #niat-baik-hasil-baik,
        #detail-program,
        #testimoni-program {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .font-display-title,
        #beranda-program h1,
        #niat-baik-hasil-baik h2,
        #detail-program h2,
        #testimoni-program h2 {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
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
            pointer-events: none;
        }

        .map-switch-track {
            position: relative;
            display: inline-grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            padding: 4px;
            border-radius: 9999px;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            box-shadow: inset 0 2px 5px rgba(15, 23, 42, 0.12);
            min-width: 268px;
        }

        .map-switch-thumb {
            position: absolute;
            top: 4px;
            left: 4px;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            border-radius: 9999px;
            background: linear-gradient(180deg, #c9181e 0%, #9f0e13 100%);
            box-shadow: 0 4px 12px rgba(177, 17, 22, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: transform 280ms cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }

        .map-switch-track[data-state="kpw"] .map-switch-thumb {
            transform: translateX(100%);
        }

        .map-switch-btn {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: color 220ms ease;
            cursor: pointer;
            user-select: none;
        }

        .map-switch-led {
            width: 7px;
            height: 7px;
            border-radius: 9999px;
            background: #94a3b8;
            transition: background-color 220ms ease, box-shadow 220ms ease;
        }

        .map-switch-btn[aria-pressed="true"] .map-switch-led {
            background: #fde047;
            box-shadow: 0 0 8px rgba(253, 224, 71, 0.9);
        }
    </style>

    <section id="beranda-program"
        class="relative w-full min-h-[560px] sm:min-h-[600px] md:min-h-[640px] lg:min-h-[680px] bg-[#B11116] overflow-hidden flex items-center justify-center pt-28 pb-16 md:pt-32 md:pb-20">

        <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-[#8f090d] via-[#B11116] to-[#cf162a]"></div>

            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[620px] md:w-[920px] h-[420px] md:h-[580px] rounded-full bg-radial from-[#ff5e3a]/22 via-[#e81928]/25 to-transparent blur-3xl"></div>
            <div class="absolute -top-24 inset-x-0 mx-auto w-[480px] md:w-[680px] h-[320px] rounded-full bg-radial from-[#5c0407]/65 to-transparent blur-3xl"></div>

            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="programHorizonBack" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#df1a26" stop-opacity="0.72" />
                        <stop offset="50%" stop-color="#9e0e13" stop-opacity="0.88" />
                        <stop offset="100%" stop-color="#df1a26" stop-opacity="0.72" />
                    </linearGradient>
                    <linearGradient id="programHorizonFront" x1="50%" y1="0%" x2="50%" y2="100%">
                        <stop offset="0%" stop-color="#e8202d" stop-opacity="0.85" />
                        <stop offset="100%" stop-color="#78070b" stop-opacity="0.95" />
                    </linearGradient>
                </defs>

                <circle cx="720" cy="300" r="240" stroke="white" stroke-width="1.2" stroke-dasharray="6 10" opacity="0.16" />
                <circle cx="720" cy="300" r="370" stroke="white" stroke-width="1" stroke-dasharray="4 12" opacity="0.12" />

                <path d="M0,455 C320,535 510,390 720,390 C930,390 1120,535 1440,455 L1440,600 L0,600 Z"
                    fill="url(#programHorizonBack)" />
                <path d="M0,510 C340,565 530,445 720,445 C910,445 1100,565 1440,510 L1440,600 L0,600 Z"
                    fill="url(#programHorizonFront)" />
            </svg>

            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -left-10 bottom-10 md:left-6 md:bottom-14 w-40 sm:w-52 md:w-64 object-contain pointer-events-none select-none opacity-20 transform -rotate-12">
            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                class="absolute -right-10 bottom-10 md:right-6 md:bottom-14 w-40 sm:w-52 md:w-64 object-contain pointer-events-none select-none opacity-20 transform -scale-x-100 -rotate-12">
        </div>

        <div class="relative z-20 max-w-4xl mx-auto px-6 md:px-12 w-full text-center">
            <h1 data-i18n-key="program_hero_title" style="font-weight: 800;"
                class="font-display-title text-2xl sm:text-4xl md:text-5xl lg:text-[3.25rem] text-white font-extrabold uppercase leading-[1.14] tracking-tight drop-shadow-md">
                PELUANG MENANTI, MARI BERKEMBANG BERSAMA
            </h1>

            <p data-i18n-key="program_hero_desc"
                class="text-white/95 text-sm sm:text-base md:text-lg mt-5 md:mt-6 max-w-2xl mx-auto font-normal leading-relaxed drop-shadow-sm">
                Ikuti kegiatan dan program kami di PT Sinar Sosro Gunung Slamat untuk berkembang, memperluas jaringan, dan meraih kesuksesan bersama.
            </p>
        </div>
    </section>

    @php
        $programItems = [
            [
                'number' => 1,
                'short_title' => "Management\nTrainee",
                'title' => 'MANAGEMENT TRAINEE',
                'title_i18n' => 'prog_mt_title',
                'cover' => 'cukul/cukul-diskusi-peta.jpg',
                'prefix' => 'Program ',
                'highlight' => 'Management Trainee PT Sinar Sosro Gunung Slamat',
                'suffix' => ' merupakan jalur percepatan karier bagi fresh graduate dari berbagai jurusan melalui pelatihan terstruktur dan penugasan lintas unit kerja, guna menyiapkan talenta muda menjadi pemimpin masa depan perusahaan.',
                'desc_i18n' => 'prog_mt_desc',
                'gallery' => [
                    ['image' => 'cukul/cukul-diskusi-peta.jpg', 'alt' => 'Sesi pembekalan Management Trainee'],
                    ['image' => 'cukul/cukul-diskusi-gazebo.jpg', 'alt' => 'Kolaborasi proyek Management Trainee'],
                    ['image' => 'cukul/cukul-briefing-pabrik.jpg', 'alt' => 'Kegiatan orientasi pabrik Management Trainee'],
                    ['image' => 'cukul/cukul-kebun-panorama.jpg', 'alt' => 'Pengenalan lini bisnis dan perkebunan teh Sosro'],
                ],
                'testi_heading' => 'APA KATA MANAGEMENT TRAINEE KAMI?',
                'testi_heading_i18n' => 'prog_mt_testi_title',
                'testimonials' => [
                    ['name' => 'Ahmad Dhani', 'role' => 'MARKETING', 'image' => 'karyawan-4.png', 'quote' => '"Bergabung di SGS dengan filosofi \"Niat Baik Hasil Baik\" membantu saya menerapkan prinsip ini di dunia FMCG. Budaya kekeluargaan di SGS membuat proses belajar sangat bermakna."'],
                    ['name' => 'Rizky Pratama', 'role' => 'SUPPLY CHAIN', 'image' => 'karyawan-3.png', 'quote' => '"Rotasi lintas pabrik dan cabang membuka wawasan saya secara menyeluruh tentang operasional industri minuman berskala nasional."'],
                    ['name' => 'April Riya E.', 'role' => 'PRODUCT PORTFOLIO', 'image' => 'karyawan-1.png', 'quote' => '"Mentoring langsung dari para pemimpin berpengalaman memberi saya kepercayaan diri untuk mengambil tanggung jawab strategis sejak awal karier."'],
                    ['name' => 'Adeline C.', 'role' => 'FINANCE & ACCOUNTING', 'image' => 'karyawan-2.png', 'quote' => '"Program terstruktur ini menantang saya bertumbuh cepat sekaligus menanamkan nilai integritas dan kolaborasi tim."'],
                ],
            ],
            [
                'number' => 2,
                'short_title' => "Guru\nMagang",
                'title' => 'GURU MAGANG',
                'title_i18n' => 'prog_gm_title',
                'cover' => 'cukul/cukul-briefing-pabrik.jpg',
                'prefix' => 'Program ',
                'highlight' => 'Guru Magang PT Sinar Sosro Gunung Slamat',
                'suffix' => ' mendukung peningkatan kompetensi guru produktif SMK melalui pengalaman industri dan praktik kerja langsung, sekaligus membuka peluang PKL bagi siswa SMK yang selaras dengan kebutuhan dunia kerja.',
                'desc_i18n' => 'prog_gm_desc',
                'gallery' => [
                    ['image' => 'cukul/cukul-pabrik-teh.jpg', 'alt' => 'Kunjungan fasilitas pabrik Program Guru Magang'],
                    ['image' => 'cukul/cukul-pelayuan-pabrik.jpg', 'alt' => 'Praktik dan wawasan proses pelayuan teh'],
                    ['image' => 'cukul/cukul-alur-produksi.jpg', 'alt' => 'Observasi alur produksi industri'],
                    ['image' => 'cukul/cukul-tim-jas-lab.jpg', 'alt' => 'Diskusi standar kualitas bersama tim Sosro'],
                ],
                'testi_heading' => 'APA KATA GURU MAGANG KAMI?',
                'testi_heading_i18n' => 'prog_gm_testi_title',
                'testimonials' => [
                    ['name' => 'Suko Drajat', 'role' => 'SMK MITRA INDUSTRI', 'image' => 'karyawan-3.png', 'quote' => '"Pengalaman praktik langsung di fasilitas produksi Sosro memberi wawasan standar industri terkini untuk kami bawa kembali ke ruang kelas."'],
                    ['name' => 'Nadia Putri', 'role' => 'TEKNIK OTOMASI', 'image' => 'karyawan-1.png', 'quote' => '"Tim mentor sangat terbuka membagikan standar keselamatan kerja dan teknologi otomasi yang dibutuhkan lulusan SMK saat ini."'],
                    ['name' => 'Bagas Prakoso', 'role' => 'TEKNIK PEMESINAN', 'image' => 'karyawan-4.png', 'quote' => '"Sinergi antara PT Sinar Sosro Gunung Slamat dan sekolah vokasi sangat membantu menjembatani kurikulum dengan kebutuhan dunia kerja nyata."'],
                    ['name' => 'Rina Kartika', 'role' => 'QUALITY ASSURANCE', 'image' => 'karyawan-2.png', 'quote' => '"Program ini memperkuat kompetensi praktis guru sekaligus membuka jalur pemagangan berkualitas bagi siswa kami."'],
                ],
            ],
            [
                'number' => 3,
                'short_title' => "Pemagangan\nSales",
                'title' => 'PEMAGANGAN SALES',
                'title_i18n' => 'prog_ps_title',
                'cover' => 'cukul/cukul-operasional-lapangan.jpg',
                'prefix' => 'Program ',
                'highlight' => 'Pemagangan Sales PT Sinar Sosro Gunung Slamat',
                'suffix' => ' membekali talenta muda dengan keterampilan penjualan lapangan, strategi distribusi produk, dan pemahaman pasar FMCG secara langsung bersama tim komersial berpengalaman.',
                'desc_i18n' => 'prog_ps_desc',
                'gallery' => [
                    ['image' => 'cukul/cukul-operasional-lapangan.jpg', 'alt' => 'Briefing operasional lapangan'],
                    ['image' => 'cukul/cukul-penimbangan-teh.jpg', 'alt' => 'Pemantauan kualitas bahan baku lapangan'],
                    ['image' => 'cukul/cukul-kunjungan-kebun.jpg', 'alt' => 'Kunjungan dan koordinasi tim area'],
                    ['image' => 'cukul/cukul-drone-kebun.jpg', 'alt' => 'Jangkauan perkebunan Sinar Sosro Gunung Slamat'],
                ],
                'testi_heading' => 'APA KATA PEMAGANGAN SALES KAMI?',
                'testi_heading_i18n' => 'prog_ps_testi_title',
                'testimonials' => [
                    ['name' => 'Dimas Saputra', 'role' => 'SALES & DISTRIBUTION', 'image' => 'karyawan-4.png', 'quote' => '"Terjun langsung ke pasar membuat saya paham teknik negosiasi, pengelolaan outlet, dan ritme distribusi FMCG yang sesungguhnya."'],
                    ['name' => 'Fajar Nugroho', 'role' => 'GENERAL TRADE', 'image' => 'karyawan-3.png', 'quote' => '"Pendampingan supervisor lapangan sangat membantu saya berkembang dari nol hingga percaya diri mencapai target tim."'],
                    ['name' => 'Clara Wijaya', 'role' => 'MODERN TRADE', 'image' => 'karyawan-1.png', 'quote' => '"Setiap hari selalu ada tantangan baru dan kesempatan belajar cara membangun relasi jangka panjang dengan mitra."'],
                    ['name' => 'Melati Kusuma', 'role' => 'AREA PROMOTION', 'image' => 'karyawan-2.png', 'quote' => '"Budaya kerja yang suportif membuat saya menikmati proses belajar strategi pemasaran langsung di lapangan."'],
                ],
            ],
            [
                'number' => 4,
                'short_title' => 'Internship',
                'title' => 'INTERNSHIP',
                'title_i18n' => 'prog_int_title',
                'cover' => 'cukul/cukul-tim-jas-lab.jpg',
                'prefix' => 'Program ',
                'highlight' => 'Internship PT Sinar Sosro Gunung Slamat',
                'suffix' => ' memberikan kesempatan bagi mahasiswa aktif dan lulusan baru untuk terlibat langsung dalam proyek nyata lintas departemen bersama para mentor profesional.',
                'desc_i18n' => 'prog_int_desc',
                'gallery' => [
                    ['image' => 'cukul/cukul-tim-jas-lab.jpg', 'alt' => 'Kolaborasi peserta Internship bersama mentor'],
                    ['image' => 'cukul/cukul-pucuk-teh.jpg', 'alt' => 'Pengenalan bahan baku pucuk teh pilihan'],
                    ['image' => 'cukul/cukul-pemetik-lereng.jpg', 'alt' => 'Eksplorasi aktivitas perkebunan teh'],
                    ['image' => 'cukul/cukul-pemetik-luas.jpg', 'alt' => 'Menjadi bagian dari keluarga Insan Sosro'],
                ],
                'testi_heading' => 'APA KATA INTERNSHIP KAMI?',
                'testi_heading_i18n' => 'prog_int_testi_title',
                'testimonials' => [
                    ['name' => 'Kevin Hartanto', 'role' => 'HUMAN CAPITAL', 'image' => 'karyawan-4.png', 'quote' => '"Selama magang saya dipercaya menangani proyek rekrutmen nyata dan mendapat umpan balik konstruktif setiap minggu."'],
                    ['name' => 'Sinta Maharani', 'role' => 'BUSINESS DEVELOPMENT', 'image' => 'karyawan-2.png', 'quote' => '"Lingkungan kerjanya ramah dan kolaboratif; ide dari anak magang pun benar-benar didengarkan dalam diskusi tim."'],
                    ['name' => 'Yusuf Maulana', 'role' => 'INFORMATION TECHNOLOGY', 'image' => 'karyawan-3.png', 'quote' => '"Saya belajar langsung bagaimana sistem digital mendukung proses bisnis perusahaan FMCG berskala besar."'],
                    ['name' => 'Aulia Rahman', 'role' => 'BRAND MARKETING', 'image' => 'karyawan-1.png', 'quote' => '"Pengalaman internship di SGS menjadi pijakan karier terbaik sebelum memasuki dunia kerja penuh waktu."'],
                ],
            ],
        ];
    @endphp

    <section id="niat-baik-hasil-baik" class="relative w-full bg-white pt-16 pb-10 sm:pt-20 sm:pb-12 overflow-hidden">
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            <div class="flex flex-col md:flex-row md:items-stretch gap-8 md:gap-10">
                <div class="flex-1 grid grid-cols-2 sm:flex sm:flex-row gap-3 md:gap-4 h-auto sm:h-[290px] md:h-[320px]"
                    id="programAccordionGrid">
                    @foreach ($programItems as $idx => $item)
                        @php $isActive = $idx === 0; @endphp
                        <button type="button"
                            data-program-card="{{ $idx }}"
                            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                            class="program-accordion-card group relative h-48 sm:h-full rounded-2xl overflow-hidden cursor-pointer text-left transition-[flex-grow,box-shadow,transform] duration-500 ease-out focus:outline-none {{ $isActive ? 'sm:flex-[2.6] shadow-xl ring-2 ring-[#B11116]/30' : 'sm:flex-1 shadow-md hover:shadow-lg' }}">

                            <img src="{{ asset('assets/images/' . $item['cover']) }}"
                                alt="{{ $item['title'] }}"
                                class="program-card-img absolute inset-0 w-full h-full object-cover transition-all duration-500 {{ $isActive ? 'grayscale-0 opacity-100 scale-100' : 'grayscale opacity-50 scale-105' }}">

                            <div
                                class="program-card-overlay-collapsed absolute inset-0 bg-gradient-to-b from-white/95 via-[#d86b6f]/75 to-[#B11116] transition-opacity duration-500 {{ $isActive ? 'opacity-0' : 'opacity-100' }}">
                            </div>

                            <div
                                class="program-card-overlay-expanded absolute inset-0 bg-gradient-to-t from-[#B11116] via-[#B11116]/45 to-transparent transition-opacity duration-500 {{ $isActive ? 'opacity-100' : 'opacity-0' }}">
                            </div>

                            <div
                                class="program-card-collapsed absolute inset-x-0 bottom-5 px-2 flex flex-col items-center text-center text-white transition-all duration-300 {{ $isActive ? 'opacity-0 pointer-events-none translate-y-2' : 'opacity-100 translate-y-0' }}">
                                <span class="text-3xl sm:text-4xl font-extrabold leading-none drop-shadow-xs">
                                    {{ $item['number'] }}
                                </span>
                                <span class="w-[1.5px] h-6 bg-white/85 my-2"></span>
                                <span class="text-[11px] sm:text-xs font-bold leading-tight whitespace-pre-line drop-shadow-xs">
                                    {{ $item['short_title'] }}
                                </span>
                            </div>

                            <div
                                class="program-card-expanded absolute inset-x-0 bottom-0 p-4 sm:p-5 flex items-end gap-3 text-white transition-all duration-400 {{ $isActive ? 'opacity-100 translate-y-0' : 'opacity-0 pointer-events-none translate-y-3' }}">
                                <span class="text-4xl sm:text-5xl font-extrabold leading-none drop-shadow-sm shrink-0">
                                    {{ $item['number'] }}
                                </span>
                                <span class="w-[2px] h-10 bg-white/90 shrink-0 mb-0.5"></span>
                                <span class="text-base sm:text-lg font-bold leading-tight whitespace-pre-line drop-shadow-sm">
                                    {{ $item['short_title'] }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

    <section id="detail-program" class="relative w-full bg-white py-10 sm:py-12 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10">
            @foreach ($programItems as $idx => $item)
                <div class="program-detail-panel {{ $idx === 0 ? 'block opacity-100' : 'hidden opacity-0' }} transition-opacity duration-300"
                    data-program-detail="{{ $idx }}">
                    <div class="text-center max-w-3xl mx-auto">
                        <h2 data-i18n-key="{{ $item['title_i18n'] }}" style="font-weight: 800;"
                            class="font-display-title text-xl sm:text-2xl md:text-[1.65rem] font-extrabold text-slate-950 uppercase tracking-tight">
                            {{ $item['title'] }}
                        </h2>
                        <p class="mt-4 text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                            {{ $item['prefix'] }}<strong class="font-semibold text-slate-900">{{ $item['highlight'] }}</strong>{{ $item['suffix'] }}
                        </p>
                    </div>

                    @if ($idx === 0)
                        {{-- Pencapaian Management Trainee (Gaya 2 — Banner Merah Sosro + Ornamen & Daun Teh) --}}
                        <div id="mtCounterBanner"
                            class="max-w-5xl mx-auto mt-9 sm:mt-11 relative rounded-3xl bg-gradient-to-r from-[#8f0c11] via-[#B11116] to-[#cf1b22] text-white p-7 sm:p-10 shadow-[0_20px_50px_rgba(177,17,22,0.28)] overflow-hidden">
                            <div class="pointer-events-none absolute inset-0 opacity-15"
                                style="background-image: radial-gradient(#ffffff 1.2px, transparent 1.2px); background-size: 22px 22px;">
                            </div>
                            <div class="pointer-events-none absolute -top-16 -left-16 w-56 h-56 rounded-full bg-white/10 blur-2xl"></div>
                            <div class="pointer-events-none absolute -bottom-20 -right-12 w-64 h-64 rounded-full bg-black/15 blur-2xl"></div>

                            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                class="pointer-events-none select-none absolute -bottom-8 -left-6 w-40 sm:w-48 object-contain opacity-[0.14] -rotate-12 brightness-200">
                            <img src="{{ asset('assets/images/sosro-ornament.png') }}" alt=""
                                class="pointer-events-none select-none absolute -top-8 -right-6 w-36 sm:w-44 object-contain opacity-[0.12] rotate-12 brightness-200">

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
                                    <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold leading-tight drop-shadow-xs">
                                        Mencetak Pemimpin Masa Depan Sosro
                                    </h3>
                                    <p class="mt-2 text-xs sm:text-sm text-red-100/90 leading-relaxed">
                                        Program akselerasi kepemimpinan lintas fungsi PT Sinar Sosro Gunung Slamat.
                                    </p>
                                </div>
                                <div class="md:col-span-7 grid grid-cols-2 gap-4 sm:gap-6">
                                    <div class="relative px-5 py-6 text-center overflow-hidden">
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
                                    <div class="relative px-5 py-6 text-center overflow-hidden">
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

                        <div id="peta-lokasi-mt" class="mt-8 sm:mt-10">
                            {{-- Switch Lampu Filter Peta: Pabrik vs KPW (HO tampil di keduanya) --}}
                            <div class="flex flex-col items-center gap-2 mb-4">
                                <div id="mapSwitchTrack" class="map-switch-track" data-state="pabrik" role="group" aria-label="Pilih tampilan peta lokasi">
                                    <span class="map-switch-thumb" aria-hidden="true"></span>
                                    <button type="button" data-map-filter="pabrik" aria-pressed="true"
                                        class="map-filter-btn map-switch-btn text-white">
                                        <span>Pabrik</span>
                                    </button>
                                    <button type="button" data-map-filter="kpw" aria-pressed="false"
                                        class="map-filter-btn map-switch-btn text-slate-600">
                                        <span>Wilayah</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Interactive Map Canvas --}}
                            <div class="relative rounded-2xl bg-[#f8fafc] border border-slate-200/90 p-2 sm:p-4 overflow-hidden">
                                {{-- Active Selection Detail Card (Top Right — hidden until hover) --}}
                                <div id="mapActiveCard"
                                    class="hidden opacity-0 pointer-events-none transition-opacity duration-150 relative z-20 mb-3 sm:mb-0 sm:absolute sm:top-5 sm:right-5 sm:w-72 bg-white border border-slate-200 border-l-[3px] border-l-[#B11116] rounded-lg shadow-[0_6px_20px_rgba(15,23,42,0.08)] overflow-hidden">
                                    <div class="px-4 py-3.5 flex items-start gap-3">
                                        <img src="{{ asset('assets/images/tutup-botol-sosro-v2.svg') }}" alt=""
                                            class="w-11 h-14 object-contain shrink-0 -mt-0.5 select-none">
                                        <div class="min-w-0 flex-1">
                                            <p id="mapActiveTitle" class="text-sm font-bold text-slate-900 leading-snug">Deli Serdang</p>
                                            <p id="mapActiveRegion" class="mt-0.5 text-xs text-slate-500 leading-snug">Sumatera Utara</p>
                                        </div>
                                    </div>
                                    <div class="px-4 py-2 bg-[#faf8f8] border-t border-slate-100">
                                        <span id="mapActiveCategory" class="text-xs font-semibold text-[#B11116]">Pabrik Ready to Drink</span>
                                    </div>
                                </div>

                                <div class="relative z-10 w-full">
                                    <svg id="indonesiaMapSvg" viewBox="0 0 1000 383" class="w-full h-auto select-none" role="img"
                                        aria-label="Peta Indonesia Lokasi Pabrik dan Kantor Penjualan PT Sinar Sosro Gunung Slamat">
                                        <defs>
                                            <linearGradient id="indoLandGrad" x1="0" y1="0" x2="1" y2="1">
                                                <stop offset="0%" stop-color="#e2e8f0" />
                                                <stop offset="50%" stop-color="#cbd5e1" />
                                                <stop offset="100%" stop-color="#dbeafe" />
                                            </linearGradient>
                                            <filter id="landShadow" x="-5%" y="-5%" width="110%" height="110%">
                                                <feDropShadow dx="0" dy="2" stdDeviation="2.5" flood-color="#0f172a" flood-opacity="0.12" />
                                            </filter>
                                            <filter id="capShadow" x="-40%" y="-40%" width="180%" height="180%">
                                                <feDropShadow dx="0" dy="1.4" stdDeviation="1.4" flood-color="#0f172a" flood-opacity="0.38" />
                                            </filter>
                                        </defs>

                                        {{-- Accurate Province-Level Indonesia Archipelago Map --}}
                                        <x-indonesia-map-paths />

                                        {{-- Location Dots Layer (rendered dynamically by JS) --}}
                                        <g id="mapDotsLayer"></g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 sm:gap-5 max-w-4xl mx-auto mt-9 sm:mt-11">
                        @foreach ($item['gallery'] as $photo)
                            <div class="group relative aspect-square rounded-2xl overflow-hidden bg-[#B11116]/10 shadow-md hover:shadow-xl transition-all duration-300">
                                <img src="{{ asset('assets/images/' . $photo['image']) }}"
                                    alt="{{ $photo['alt'] }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="testimoni-program" class="relative w-full bg-white pt-8 pb-16 sm:pt-10 sm:pb-24 overflow-hidden">
        <div class="max-w-5xl mx-auto px-6 md:px-10">
            @foreach ($programItems as $idx => $item)
                <div class="program-testimoni-panel {{ $idx === 0 ? 'block opacity-100' : 'hidden opacity-0' }} transition-opacity duration-300"
                    data-program-testimoni="{{ $idx }}">
                    <h2 data-i18n-key="{{ $item['testi_heading_i18n'] }}" style="font-weight: 800;"
                        class="font-display-title text-xl sm:text-2xl md:text-[1.65rem] font-extrabold text-slate-950 uppercase tracking-tight text-center mb-9 sm:mb-11">
                        {{ $item['testi_heading'] }}
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                        @foreach ($item['testimonials'] as $testi)
                            <div
                                class="group relative bg-white rounded-2xl border border-red-200/80 hover:border-[#B11116] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
                                <div
                                    class="bg-[#B11116] text-white text-center font-extrabold text-xs uppercase tracking-wide overflow-hidden max-h-0 opacity-0 group-hover:max-h-10 group-hover:py-2 group-hover:opacity-100 transition-all duration-300 px-3">
                                    {{ $testi['name'] }}
                                </div>

                                <div class="px-4 pt-6 pb-6 text-center flex-1 flex flex-col items-center">
                                    <div class="w-20 h-20 rounded-full overflow-hidden bg-slate-200 border-2 border-slate-100 shadow-xs shrink-0">
                                        <img src="{{ asset('assets/images/' . $testi['image']) }}"
                                            alt="{{ $testi['name'] }}"
                                            class="w-full h-full object-cover object-top">
                                    </div>

                                    <p class="mt-4 text-[#B11116] font-extrabold text-sm uppercase tracking-tight">
                                        {{ $testi['role'] }}
                                    </p>

                                    <p class="mt-2 text-slate-600 text-xs leading-relaxed">
                                        {{ $testi['quote'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('.program-accordion-card');
            const detailPanels = document.querySelectorAll('.program-detail-panel');
            const testiPanels = document.querySelectorAll('.program-testimoni-panel');
            if (!cards.length) return;

            let activeIdx = 0;

            function activateProgram(targetIdx) {
                if (targetIdx === activeIdx || targetIdx < 0 || targetIdx >= cards.length) {
                    return;
                }

                cards.forEach((card, idx) => {
                    const isCurrent = idx === targetIdx;
                    card.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');

                    card.classList.toggle('sm:flex-[2.6]', isCurrent);
                    card.classList.toggle('shadow-xl', isCurrent);
                    card.classList.toggle('ring-2', isCurrent);
                    card.classList.toggle('ring-[#B11116]/30', isCurrent);

                    card.classList.toggle('sm:flex-1', !isCurrent);
                    card.classList.toggle('shadow-md', !isCurrent);

                    const img = card.querySelector('.program-card-img');
                    if (img) {
                        img.classList.toggle('grayscale-0', isCurrent);
                        img.classList.toggle('opacity-100', isCurrent);
                        img.classList.toggle('scale-100', isCurrent);
                        img.classList.toggle('grayscale', !isCurrent);
                        img.classList.toggle('opacity-50', !isCurrent);
                        img.classList.toggle('scale-105', !isCurrent);
                    }

                    const collapsedOverlay = card.querySelector('.program-card-overlay-collapsed');
                    const expandedOverlay = card.querySelector('.program-card-overlay-expanded');
                    if (collapsedOverlay) {
                        collapsedOverlay.classList.toggle('opacity-0', isCurrent);
                        collapsedOverlay.classList.toggle('opacity-100', !isCurrent);
                    }
                    if (expandedOverlay) {
                        expandedOverlay.classList.toggle('opacity-100', isCurrent);
                        expandedOverlay.classList.toggle('opacity-0', !isCurrent);
                    }

                    const collapsedContent = card.querySelector('.program-card-collapsed');
                    const expandedContent = card.querySelector('.program-card-expanded');
                    if (collapsedContent) {
                        collapsedContent.classList.toggle('opacity-0', isCurrent);
                        collapsedContent.classList.toggle('pointer-events-none', isCurrent);
                        collapsedContent.classList.toggle('translate-y-2', isCurrent);
                        collapsedContent.classList.toggle('opacity-100', !isCurrent);
                        collapsedContent.classList.toggle('translate-y-0', !isCurrent);
                    }
                    if (expandedContent) {
                        expandedContent.classList.toggle('opacity-100', isCurrent);
                        expandedContent.classList.toggle('translate-y-0', isCurrent);
                        expandedContent.classList.toggle('opacity-0', !isCurrent);
                        expandedContent.classList.toggle('pointer-events-none', !isCurrent);
                        expandedContent.classList.toggle('translate-y-3', !isCurrent);
                    }
                });

                const switchPanels = (panels) => {
                    panels.forEach((panel, idx) => {
                        const isCurrent = idx === targetIdx;
                        if (isCurrent) {
                            panel.classList.remove('hidden', 'opacity-0');
                            panel.classList.add('block', 'opacity-100');
                        } else {
                            panel.classList.remove('block', 'opacity-100');
                            panel.classList.add('hidden', 'opacity-0');
                        }
                    });
                };

                switchPanels(detailPanels);
                switchPanels(testiPanels);
                activeIdx = targetIdx;
            }

            cards.forEach((card) => {
                const idx = Number(card.getAttribute('data-program-card'));
                card.addEventListener('mouseenter', () => activateProgram(idx));
                card.addEventListener('click', () => activateProgram(idx));
                card.addEventListener('focus', () => activateProgram(idx));
            });

            // ================= PETA LOKASI INDONESIA (MT) =================
            const dotsLayer = document.getElementById('mapDotsLayer');
            if (dotsLayer) {
                const sosroLocations = [
                    { id: 'ho-jakarta', name: 'Head Office (Graha Rekso)', type: 'ho', region: 'Kelapa Gading, Jakarta Utara', x: 258.5, y: 265.2 },

                    { id: 'rtd-deli', name: 'Deli Serdang', type: 'rtd', region: 'Sumatera Utara', x: 90.5, y: 62.3 },
                    { id: 'rtd-palembang', name: 'Palembang', type: 'rtd', region: 'Sumatera Selatan', x: 216.2, y: 201.2 },
                    { id: 'rtd-cakung', name: 'Cakung', type: 'rtd', region: 'DKI Jakarta', x: 262.8, y: 269.3 },
                    { id: 'rtd-sentul', name: 'TPA Sentul', type: 'rtd', region: 'Bogor, Jawa Barat', x: 260.9, y: 277.4 },
                    { id: 'rtd-cibitung', name: 'Cibitung', type: 'rtd', region: 'Bekasi, Jawa Barat', x: 267.7, y: 271.0 },
                    { id: 'rtd-purbalingga', name: 'TPA Purbalingga', type: 'rtd', region: 'Jawa Tengah', x: 314.1, y: 295.0 },
                    { id: 'rtd-ungaran', name: 'Ungaran', type: 'rtd', region: 'Semarang, Jawa Tengah', x: 336.2, y: 289.7 },
                    { id: 'rtd-mojokerto', name: 'Mojokerto', type: 'rtd', region: 'Jawa Timur', x: 379.4, y: 296.7 },
                    { id: 'rtd-gianyar', name: 'Gianyar', type: 'rtd', region: 'Bali', x: 440.9, y: 319.5 },

                    { id: 'rts-slawi', name: 'Pabrik Slawi', type: 'rts', region: 'Tegal, Jawa Tengah', x: 309.4, y: 286.3 },

                    { id: 'kpw-sumut', name: 'Sumatera Utara & NAD', type: 'kpw', region: 'KPW Wilayah Sumut & NAD', x: 82.0, y: 61.4 },
                    { id: 'kpw-sumbagsel', name: 'Sumatera Bagian Selatan & Babel', type: 'kpw', region: 'KPW Wilayah Sumbagsel & Babel', x: 208.6, y: 197.4 },
                    { id: 'kpw-jakarta', name: 'Jakarta & Banten', type: 'kpw', region: 'KPW Wilayah Jakarta & Banten', x: 253.3, y: 269.1 },
                    { id: 'kpw-jabar', name: 'Jawa Barat', type: 'kpw', region: 'KPW Wilayah Jawa Barat', x: 276.9, y: 284.8 },
                    { id: 'kpw-jateng', name: 'Jawa Tengah', type: 'kpw', region: 'KPW Wilayah Jawa Tengah', x: 336.7, y: 286.1 },
                    { id: 'kpw-jatim', name: 'Jawa Timur', type: 'kpw', region: 'KPW Wilayah Jawa Timur', x: 386.2, y: 292.1 },
                    { id: 'kpw-bali', name: 'Bali & Nusa Tenggara', type: 'kpw', region: 'KPW Wilayah Bali & Nusra', x: 436.2, y: 321.8 },
                    { id: 'kpw-kalsul', name: 'Kalimantan & Sulawesi', type: 'kpw', region: 'KPW Wilayah Kalimantan & Sulawesi', x: 528.3, y: 247.2 },
                ];

                const sosroCapSvgUrl = @json(asset('assets/images/tutup-botol-sosro-v2.svg'));
                const typeMeta = {
                    ho: { label: 'Head Office (Kantor Pusat)' },
                    rtd: { label: 'Pabrik Ready to Drink' },
                    rts: { label: 'Pabrik Ready to Serve' },
                    kpw: { label: 'Kantor Penjualan (KPW)' },
                };

                const switchTrackEl = document.getElementById('mapSwitchTrack');
                const filterBtns = Array.from(document.querySelectorAll('.map-filter-btn'));
                const activeCardEl = document.getElementById('mapActiveCard');
                const activeCategoryEl = document.getElementById('mapActiveCategory');
                const activeTitleEl = document.getElementById('mapActiveTitle');
                const activeRegionEl = document.getElementById('mapActiveRegion');

                let activeFilter = 'pabrik';
                let activeMapId = null;

                const updateActiveCard = (loc) => {
                    if (!loc) return;
                    const meta = typeMeta[loc.type];
                    if (activeCategoryEl) activeCategoryEl.textContent = meta.label;
                    if (activeTitleEl) activeTitleEl.textContent = loc.name;
                    if (activeRegionEl) activeRegionEl.textContent = loc.region;
                    if (activeCardEl) {
                        activeCardEl.classList.remove('hidden', 'opacity-0');
                        activeCardEl.classList.add('opacity-100');
                    }

                    document.querySelectorAll('[data-dir-item]').forEach((item) => {
                        const isSelected = item.dataset.dirItem === loc.id;
                        item.className = isSelected
                            ? 'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md bg-red-50/80 border-l-2 border-[#B11116] text-[#B11116] font-semibold transition select-none'
                            : 'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md border-l-2 border-transparent text-slate-700 hover:bg-slate-50 font-medium transition select-none';
                    });
                };

                const hideActiveCard = () => {
                    activeMapId = null;
                    if (activeCardEl) {
                        activeCardEl.classList.add('hidden', 'opacity-0');
                        activeCardEl.classList.remove('opacity-100');
                    }
                    document.querySelectorAll('[data-dir-item]').forEach((item) => {
                        item.className = 'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md border-l-2 border-transparent text-slate-700 hover:bg-slate-50 font-medium transition select-none';
                    });
                };

                const updateFilterButtons = () => {
                    if (switchTrackEl) {
                        switchTrackEl.dataset.state = activeFilter;
                    }
                    filterBtns.forEach((btn) => {
                        const isAct = btn.dataset.mapFilter === activeFilter;
                        btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
                        btn.className = isAct
                            ? 'map-filter-btn map-switch-btn text-white'
                            : 'map-filter-btn map-switch-btn text-slate-600 hover:text-slate-900';
                    });
                };

                const matchesFilter = (loc) => {
                    if (loc.type === 'ho') return true;
                    if (activeFilter === 'pabrik') return loc.type === 'rtd' || loc.type === 'rts';
                    return loc.type === activeFilter;
                };

                const renderDots = () => {
                    dotsLayer.innerHTML = '';
                    const svgNS = 'http://www.w3.org/2000/svg';
                    const capRatio = 1077.2 / 850.4;
                    const baseW = 20;
                    const hoverW = 27;

                    const visible = sosroLocations.filter(matchesFilter);
                    visible.sort((a, b) => (a.id === activeMapId ? 1 : b.id === activeMapId ? -1 : 0));

                    visible.forEach((loc, idx) => {
                        const g = document.createElementNS(svgNS, 'g');
                        g.setAttribute('class', 'outline-none select-none');
                        g.style.outline = 'none';

                        const pulse = document.createElementNS(svgNS, 'circle');
                        pulse.setAttribute('cx', loc.x);
                        pulse.setAttribute('cy', loc.y);
                        pulse.setAttribute('r', '8.2');
                        pulse.setAttribute('fill', '#B11116');
                        pulse.setAttribute('class', 'map-dot-pulse');
                        pulse.style.pointerEvents = 'none';
                        pulse.style.animationDelay = `${((idx % 6) * 0.32).toFixed(2)}s`;
                        g.appendChild(pulse);

                        const baseH = baseW * capRatio;
                        const hoverH = hoverW * capRatio;
                        const capImg = document.createElementNS(svgNS, 'image');
                        capImg.setAttribute('href', sosroCapSvgUrl);
                        capImg.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href', sosroCapSvgUrl);
                        capImg.setAttribute('x', (loc.x - baseW / 2).toFixed(2));
                        capImg.setAttribute('y', (loc.y - baseH * 0.46).toFixed(2));
                        capImg.setAttribute('width', baseW.toFixed(2));
                        capImg.setAttribute('height', baseH.toFixed(2));
                        capImg.setAttribute('filter', 'url(#capShadow)');
                        capImg.style.pointerEvents = 'none';
                        g.appendChild(capImg);

                        // Area hover/klik bulat presisi tepat di lingkaran logo tutup botol (bukan kotak persegi)
                        const hitArea = document.createElementNS(svgNS, 'circle');
                        hitArea.setAttribute('cx', loc.x);
                        hitArea.setAttribute('cy', loc.y);
                        hitArea.setAttribute('r', '9.5');
                        hitArea.setAttribute('fill', 'transparent');
                        hitArea.style.cursor = 'pointer';
                        g.appendChild(hitArea);

                        const highlightPin = () => {
                            activeMapId = loc.id;
                            dotsLayer.appendChild(g);
                            updateActiveCard(loc);
                            capImg.setAttribute('width', hoverW.toFixed(2));
                            capImg.setAttribute('height', hoverH.toFixed(2));
                            capImg.setAttribute('x', (loc.x - hoverW / 2).toFixed(2));
                            capImg.setAttribute('y', (loc.y - hoverH * 0.46).toFixed(2));
                            hitArea.setAttribute('r', '12.5');
                        };

                        const resetPin = () => {
                            capImg.setAttribute('width', baseW.toFixed(2));
                            capImg.setAttribute('height', baseH.toFixed(2));
                            capImg.setAttribute('x', (loc.x - baseW / 2).toFixed(2));
                            capImg.setAttribute('y', (loc.y - baseH * 0.46).toFixed(2));
                            hitArea.setAttribute('r', '9.5');
                            hideActiveCard();
                        };

                        hitArea.addEventListener('mouseenter', highlightPin);
                        hitArea.addEventListener('click', highlightPin);
                        hitArea.addEventListener('mouseleave', resetPin);

                        dotsLayer.appendChild(g);
                    });
                };

                const renderDirectory = () => {
                    ['ho', 'rtd', 'rts', 'kpw'].forEach((type) => {
                        const ul = document.querySelector(`[data-dir-list="${type}"]`);
                        if (!ul) return;
                        ul.innerHTML = '';
                        sosroLocations
                            .filter((l) => l.type === type)
                            .forEach((loc) => {
                                const li = document.createElement('li');
                                li.innerHTML = `
                                    <div data-dir-item="${loc.id}"
                                        class="w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md border-l-2 border-transparent text-slate-700 hover:bg-slate-50 font-medium transition select-none">
                                        <span>${loc.name}</span>
                                        <span class="text-[11px] text-slate-400 shrink-0">${loc.region.replace('KPW Wilayah ', '')}</span>
                                    </div>
                                `;
                                const dirItem = li.querySelector('[data-dir-item]');
                                dirItem.addEventListener('mouseenter', () => {
                                    activeMapId = loc.id;
                                    updateActiveCard(loc);
                                });
                                dirItem.addEventListener('mouseleave', () => {
                                    hideActiveCard();
                                });
                                ul.appendChild(li);
                            });
                    });
                };

                filterBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        activeFilter = btn.dataset.mapFilter || 'all';
                        updateFilterButtons();
                        hideActiveCard();
                        renderDots();
                    });
                });

                renderDirectory();
                renderDots();
            }

            // ================= ANIMASI SCRAMBLE COUNTER MT (1.5 DETIK) =================
            const mtCounterBanner = document.getElementById('mtCounterBanner');
            const scrambleCounters = Array.from(document.querySelectorAll('[data-scramble-counter]'));
            if (mtCounterBanner && scrambleCounters.length) {
                const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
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

                        const interval = 32 + progress * 48;
                        if (now - lastTick >= interval) {
                            lastTick = now;
                            let out = '';
                            for (let i = 0; i < digits; i++) {
                                const lockThreshold = 0.65 + (i / digits) * 0.30;
                                out += progress >= lockThreshold
                                    ? targetStr[i]
                                    : Math.floor(Math.random() * 10);
                            }
                            el.textContent = out;
                        }

                        const rafId = requestAnimationFrame(step);
                        activeScrambleFrames.set(el, rafId);
                    };

                    const rafId = requestAnimationFrame(step);
                    activeScrambleFrames.set(el, rafId);
                };

                if ('IntersectionObserver' in window) {
                    let playedOnce = false;
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting && !playedOnce) {
                                playedOnce = true;
                                scrambleCounters.forEach((el) => runScrambleCounter(el));
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.25 });
                    observer.observe(mtCounterBanner);
                } else {
                    scrambleCounters.forEach((el) => runScrambleCounter(el));
                }
            }
        });
    </script>
@endsection
