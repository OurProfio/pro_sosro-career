@extends('guest.layouts.index')

@section('title', 'Program')

@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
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
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 9999px;
            font-size: 13px;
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

        @keyframes mtTestiProgress {
            from {
                transform: scaleX(0);
            }

            to {
                transform: scaleX(1);
            }
        }

        .mt-testi-progress-bar {
            transform-origin: left center;
            transform: scaleX(0);
        }

        .mt-testi-progress-bar.is-running {
            animation: mtTestiProgress 8000ms linear forwards;
        }

        @media (min-width: 768px) {
            .program-gallery-strip {
                display: flex;
                gap: 0.85rem;
                height: 270px;
            }

            .program-gallery-item {
                flex: 1 1 0%;
                min-width: 0;
                height: 100%;
                transition: flex-grow 420ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 260ms ease;
            }

            .program-gallery-item:hover,
            .program-gallery-item:focus-visible {
                flex-grow: 2.8;
            }
        }

        @media (min-width: 1024px) {
            .program-gallery-strip {
                height: 300px;
            }
        }
    </style>

    <section id="beranda-program"
        class="relative w-full min-h-[560px] sm:min-h-[600px] md:min-h-[640px] lg:min-h-[680px] bg-[#B11116] overflow-hidden flex items-center justify-center pt-28 pb-16 md:pt-32 md:pb-20">

        <div class="absolute inset-0 w-full h-full pointer-events-none select-none overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-[#8f090d] via-[#B11116] to-[#cf162a]"></div>

            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[620px] md:w-[920px] h-[420px] md:h-[580px] rounded-full bg-radial from-[#ff5e3a]/22 via-[#e81928]/25 to-transparent blur-3xl">
            </div>
            <div
                class="absolute -top-24 inset-x-0 mx-auto w-[480px] md:w-[680px] h-[320px] rounded-full bg-radial from-[#5c0407]/65 to-transparent blur-3xl">
            </div>

            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1440 600" preserveAspectRatio="none" fill="none"
                xmlns="http://www.w3.org/2000/svg">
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

                <circle cx="720" cy="300" r="240" stroke="white" stroke-width="1.2" stroke-dasharray="6 10"
                    opacity="0.16" />
                <circle cx="720" cy="300" r="370" stroke="white" stroke-width="1" stroke-dasharray="4 12"
                    opacity="0.12" />

                <path d="M0,455 C320,535 510,390 720,390 C930,390 1120,535 1440,455 L1440,600 L0,600 Z"
                    fill="url(#programHorizonBack)" />
                <path d="M0,510 C340,565 530,445 720,445 C910,445 1100,565 1440,510 L1440,600 L0,600 Z"
                    fill="url(#programHorizonFront)" />
            </svg>

            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute -left-10 bottom-10 md:left-6 md:bottom-14 w-40 sm:w-52 md:w-64 object-contain pointer-events-none select-none opacity-20 transform -rotate-12">
            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                class="absolute -right-10 bottom-10 md:right-6 md:bottom-14 w-40 sm:w-52 md:w-64 object-contain pointer-events-none select-none opacity-20 transform -scale-x-100 -rotate-12">
        </div>

        <div class="relative z-20 max-w-4xl mx-auto px-6 md:px-12 w-full text-center">
            <h1 data-i18n-key="program_hero_title" style="font-weight: 800;"
                class="font-display-title text-2xl sm:text-4xl md:text-5xl lg:text-[3.25rem] text-white font-extrabold leading-[1.14] tracking-tight drop-shadow-md">
                Peluang Menanti, Mari Berkembang Bersama
            </h1>

            <p data-i18n-key="program_hero_desc"
                class="text-white/95 text-sm sm:text-base md:text-lg mt-5 md:mt-6 max-w-2xl mx-auto font-normal leading-relaxed drop-shadow-sm">
                Ikuti kegiatan dan program kami di PT Sinar Sosro Gunung Slamat untuk berkembang, memperluas jaringan, dan
                meraih kesuksesan bersama.
            </p>
        </div>
    </section>

    @php
        $programItems = [
            [
                'number' => 1,
                'short_title' => "Management\nTrainee",
                'title' => 'Management Trainee',
                'title_i18n' => 'prog_mt_title',
                'cover' => 'mt/mt-1.webp',
                'prefix' => 'Program ',
                'highlight' => 'Management Trainee PT Sinar Sosro Gunung Slamat',
                'suffix' =>
                    ' merupakan jalur percepatan karier bagi fresh graduate dari berbagai jurusan melalui pelatihan terstruktur dan penugasan lintas unit kerja, guna menyiapkan talenta muda menjadi pemimpin masa depan perusahaan.',
                'desc_i18n' => 'prog_mt_desc',
                'gallery' => [
                    ['image' => 'mt/mt-1.webp', 'alt' => 'Kebersamaan Management Trainee di ruang #SebotolKebaikan'],
                    ['image' => 'mt/mt-2.webp', 'alt' => 'Kunjungan pabrik dan gudang distribusi Management Trainee'],
                    [
                        'image' => 'mt/mt-3.webp',
                        'alt' => 'Sesi pembekalan dan diskusi Management Trainee di kantor pusat',
                    ],
                    ['image' => 'mt/mt-4.webp', 'alt' => 'Momen kebersamaan dan bonding angkatan Management Trainee'],
                ],
                'testi_heading' => 'Apa Kata Management Trainee Kami?',
                'testi_heading_i18n' => 'prog_mt_testi_title',
                'testimonials' => [
                    [
                        'name' => 'Hary Yantaro',
                        'role' => 'MT Batch 11',
                        'image' => 'testimoni-hary.webp',
                        'paragraphs' => [
                            'Program MT di PT Sinar Sosro Gunung Slamat itu paket lengkap! Mulai dari training intensif, sampai diberi kepercayaan langsung untuk bertanggung jawab terhadap aksi nyata di lapangan. Tantangannya seru, ilmunya bermanfaat, dan support system-nya luar biasa! MT Sinar Sosro Gunung Slamat worth it banget!',
                        ],
                    ],
                    [
                        'name' => 'Bagas Dwi Putera',
                        'role' => 'MT Batch 9',
                        'image' => 'testimoni-bagas.webp',
                        'paragraphs' => [
                            'Selama mengikuti program MT di PT Sinar Sosro Gunung Slamat, kita memperoleh kesempatan diberikan insight langsung dari seluruh Direksi dari setiap divisi. Pengalaman ini juga memberikan banyak ilmu serta perspektif baru. Selain itu, program ini juga memberikan kita peluang yang besar untuk dapat ditempatkan di mana saja.',
                        ],
                    ],
                    [
                        'name' => 'Akbar Putra Andika',
                        'role' => 'MT Batch 10',
                        'image' => 'testimoni-akbar.webp',
                        'paragraphs' => [
                            'Menjadi bagian dari PT Sinar Sosro Gunung Slamat sebagai Management Trainee Batch 10 merupakan sebuah kehormatan dan pengalaman yang sangat berarti. Setiap proses memberikan pembelajaran, wawasan, dan pengalaman berharga untuk terus berkembang, baik secara profesional maupun personal. Sebuah perjalanan berharga untuk terus belajar, bertumbuh, dan memberikan kontribusi terbaik.',
                            'This is more than just a career journey, this is a journey of growth, learning, and becoming better. #SosroAhlinyaTeh',
                        ],
                    ],
                    [
                        'name' => 'Apta Bagas',
                        'role' => 'MT Batch 8',
                        'image' => 'testimoni-apta.webp',
                        'paragraphs' => [
                            'Program Management Trainee di PT Sinar Sosro Gunung Slamat menjadi pengalaman belajar yang sangat berharga bagi saya, karena saya berkesempatan mendapatkan insight langsung dari direksi yang memperluas wawasan dan memperdalam pemahaman saya. Serta didampingi oleh mentor yang selalu memberikan dukungan dan arahan. Selain itu, saya dipercaya untuk menjalankan project yang menantang untuk melatih kemampuan critical thinking saya.',
                        ],
                    ],
                ],
            ],
            [
                'number' => 2,
                'short_title' => "Guru\nMagang",
                'title' => 'Guru Magang',
                'title_i18n' => 'prog_gm_title',
                'cover' => 'guru-magang/cover-guru-magang.webp',
                'prefix' => 'Program ',
                'highlight' => 'Guru Magang PT Sinar Sosro Gunung Slamat',
                'suffix' =>
                    ' mendukung peningkatan kompetensi guru produktif SMK melalui pengalaman industri dan praktik kerja langsung, sekaligus membuka peluang PKL bagi siswa SMK yang selaras dengan kebutuhan dunia kerja.',
                'desc_i18n' => 'prog_gm_desc',
                'gallery' => [
                    [
                        'image' => 'guru-magang/guru-magang-1.webp',
                        'alt' => 'Pembukaan Pelatihan Guru Magang PT Sinar Sosro Gunung Slamat',
                    ],
                    [
                        'image' => 'guru-magang/guru-magang-2.webp',
                        'alt' => 'Pemaparan materi industri Program Guru Magang',
                    ],
                    [
                        'image' => 'guru-magang/guru-magang-3.webp',
                        'alt' => 'Diskusi dan pembagian perlengkapan peserta Guru Magang',
                    ],
                    [
                        'image' => 'guru-magang/guru-magang-4.webp',
                        'alt' => 'Peserta Guru Magang menyimak sesi pelatihan',
                    ],
                    [
                        'image' => 'guru-magang/guru-magang-5.webp',
                        'alt' => 'Sesi interaksi dan sharing bersama tim Sosro',
                    ],
                ],
                'testi_heading' => 'Apa Kata Guru Magang Kami?',
                'testi_heading_i18n' => 'prog_gm_testi_title',
                'testimonials' => [
                    [
                        'name' => 'Risandy Arfisyaputra',
                        'role' => 'Guru / Staff Sarana Prasarana',
                        'school' => 'SMK Islam AA Jakarta Barat',
                        'initials' => 'RA',
                        'school_photo' => 'guru-magang/smk-islam-aa.webp',
                        'school_photo_alt' => 'Kunjungan Guru Magang SMK Islam AA Jakarta Barat di Pabrik Sosro',
                        'kesan' =>
                            'Saat mengikuti Guru Magang di Sosro sangat menyenangkan dan banyak ilmu yang saya dapat. Saya jadi lebih tahu jenis-jenis teh dan juga diajak berkeliling di Pabrik Sosro Cibitung dengan fasilitas dan teknologi yang sangat canggih.',
                        'pesan' => 'Semoga program Guru Magang bisa diadakan lagi. Terima kasih.',
                    ],
                    [
                        'name' => 'Moh. Arif Rahmatulloh',
                        'role' => 'Guru DKV',
                        'school' => 'SMK Tanjung Priok 1',
                        'initials' => 'MA',
                        'school_photo' => 'guru-magang/smk-tanjung-priok-1-a.webp',
                        'school_photo_alt' =>
                            'Kegiatan Guru Magang SMK Tanjung Priok 1 di PT Sinar Sosro Gunung Slamat',
                        'kesan' =>
                            'Selama kami magang di Sosro, banyak informasi yang saya dapat—mulai dari bagaimana awal mula Sosro berdiri, bahan-bahan yang digunakan, hingga proses produksi menjadi minuman kemasan botol maupun kotak.',
                        'pesan' =>
                            'Jaga mutu dan bahan-bahan yang digunakan agar kesegaran dan kualitas tetap menjadi nomor 1 di Indonesia.',
                    ],
                    [
                        'name' => 'Kusnadi, ST',
                        'role' => 'Guru Kreativitas, Inovasi & Kewirausahaan',
                        'school' => 'SMK Tanjung Priok 1',
                        'initials' => 'KS',
                        'school_photo' => 'guru-magang/smk-tanjung-priok-1-b.webp',
                        'school_photo_alt' =>
                            'Kunjungan Guru Magang SMK Tanjung Priok 1 di PT Sinar Sosro Gunung Slamat',
                        'kesan' =>
                            'Selama 3 hari magang di PT Sinar Sosro Gunung Slamat, saya terkesan dengan keramahan tim, budaya disiplin, penerapan K3, standar higienitas, serta Quality Control yang ketat dari bahan baku hingga distribusi. Pengalaman ini menjadi bekal berharga untuk menyelaraskan kurikulum sekolah dengan kebutuhan industri (DUDI).',
                        'pesan' =>
                            'Semoga kemitraan dengan dunia pendidikan semakin erat melalui program guru magang, PKL siswa, maupun guru tamu, dan PT Sinar Sosro Gunung Slamat senantiasa berinovasi serta menjaga kualitas terbaiknya.',
                    ],
                ],
            ],
            [
                'number' => 3,
                'short_title' => "Pemagangan\nSales",
                'title' => 'Pemagangan Sales',
                'title_i18n' => 'prog_ps_title',
                'cover' => 'pemagangan-sales/sales-1.webp',
                'prefix' => 'Program ',
                'highlight' => 'Pemagangan Sales PT Sinar Sosro Gunung Slamat',
                'suffix' =>
                    ' membekali talenta muda dengan keterampilan penjualan lapangan, strategi distribusi produk, dan pemahaman pasar FMCG secara langsung bersama tim komersial berpengalaman.',
                'desc_i18n' => 'prog_ps_desc',
                'gallery' => [
                    [
                        'image' => 'pemagangan-sales/sales-1.webp',
                        'alt' => 'Briefing pagi peserta Pemagangan Sales sebelum distribusi',
                    ],
                    [
                        'image' => 'pemagangan-sales/sales-2.webp',
                        'alt' => 'Persiapan dan penataan produk pada armada motoris',
                    ],
                    [
                        'image' => 'pemagangan-sales/sales-3.webp',
                        'alt' => 'Koordinasi operasional gudang dan tim distribusi',
                    ],
                    [
                        'image' => 'pemagangan-sales/sales-4.webp',
                        'alt' => 'Pengenalan produk dan pembekalan teknis penjualan lapangan',
                    ],
                    [
                        'image' => 'pemagangan-sales/sales-5.webp',
                        'alt' => 'Kebersamaan peserta dan tim Pemagangan Sales PT Sinar Sosro Gunung Slamat',
                    ],
                ],
                'testi_heading' => 'Apa Kata Pemagangan Sales Kami?',
                'testi_heading_i18n' => 'prog_ps_testi_title',
                'testimonials' => [
                    [
                        'name' => 'Aji Tresna',
                        'role' => 'Sales Motoris',
                        'image' => 'testimoni-aji.webp',
                        'paragraphs' => [
                            'Bekerja bukan hanya tentang mencapai target, tetapi tentang tumbuh bersama orang-orang hebat. Suasana yang positif, komunikasi yang terbuka, dan dukungan yang nyata menjadikan setiap tantangan sebagai peluang untuk berkembang.',
                        ],
                    ],
                    [
                        'name' => 'Lalu Rusli',
                        'role' => 'Sales Magang',
                        'image' => 'testimoni-rusli.webp',
                        'paragraphs' => [
                            'Program Sales Magang mengasah kemampuan kinerja saya menjadi lebih baik dan efisien. Ditambah lingkungan dan rekan kerja yang mau saling membantu satu sama lain, serta atasan yang selalu membimbing dari yang tidak bisa menjadi bisa.',
                        ],
                    ],
                    [
                        'name' => 'Rijal Azmi',
                        'role' => 'Sales Motoris',
                        'image' => 'testimoni-rijal.webp',
                        'paragraphs' => [
                            'Selama mengikuti program Sales Magang, saya mendapatkan banyak ilmu dan pengalaman baru. Lingkungan kerja yang produktif dan kooperatif juga sangat membantu saya dalam mengembangkan kemampuan serta meningkatkan kepercayaan diri.',
                        ],
                    ],
                    [
                        'name' => 'Aloysius Fernando',
                        'role' => 'Sales Motoris',
                        'image' => 'testimoni-aloysius.webp',
                        'paragraphs' => [
                            'Program ini melatih kemampuan komunikasi dan negosiasi saya secara langsung. Bertemu banyak customer setiap hari memberi pengalaman berharga sekaligus memperluas jaringan relasi saya.',
                        ],
                    ],
                ],
            ],
            [
                'number' => 4,
                'short_title' => 'Internship',
                'title' => 'Internship',
                'title_i18n' => 'prog_int_title',
                'cover' => 'internship/intern-2.webp',
                'prefix' => 'Program ',
                'highlight' => 'Internship PT Sinar Sosro Gunung Slamat',
                'suffix' =>
                    ' memberikan kesempatan bagi mahasiswa aktif dan lulusan baru untuk terlibat langsung dalam proyek nyata lintas departemen bersama para mentor profesional.',
                'desc_i18n' => 'prog_int_desc',
                'gallery' => [
                    [
                        'image' => 'internship/intern-1.webp',
                        'alt' => 'Kolaborasi proyek dan diskusi peserta Internship di kantor pusat',
                    ],
                    [
                        'image' => 'internship/intern-2.webp',
                        'alt' => 'Kebersamaan peserta Internship PT Sinar Sosro Gunung Slamat',
                    ],
                    [
                        'image' => 'internship/intern-3.webp',
                        'alt' => 'Diskusi dan kolaborasi proyek peserta Internship di kantor pusat',
                    ],
                    [
                        'image' => 'internship/intern-4.webp',
                        'alt' => 'Kegiatan lapangan dan kebersamaan peserta Internship PT Sinar Sosro Gunung Slamat',
                    ],
                    [
                        'image' => 'internship/intern-5.webp',
                        'alt' => 'Kunjungan peserta Internship ke Perkebunan Cukul Pabrik Pengolahan Teh Hitam CTC',
                    ],
                ],
                'testi_heading' => 'Apa Kata Internship Kami?',
                'testi_heading_i18n' => 'prog_int_testi_title',
                'testimonials' => [
                    [
                        'name' => 'Faruchrunisa Zahra',
                        'role' => 'IPB University - Intern Marketing Event and Activation',
                        'image' => 'testimoni-faruchrunisa.webp',
                        'paragraphs' => [
                            'Menjalani magang di PT Sinar Sosro Gunung Slamat menjadi pengalaman berharga untuk belajar dan berkembang. Saya belajar tentang pentingnya komunikasi, kerja sama lintas divisi, serta keberanian dalam mengambil tanggung jawab. Dukungan tim dan lingkungan kerja yang suportif, termasuk melalui sesi tea time bulanan bersama pembicara inspiratif, semakin memperluas wawasan saya. Terima kasih telah memberikan kesempatan untuk mencoba, belajar, dan bertumbuh.',
                        ],
                    ],
                    [
                        'name' => 'Aulia Adam Firmansyah',
                        'role' => 'Politeknik APP - Intern Supply Chain',
                        'image' => 'testimoni-aulia-adam.webp',
                        'paragraphs' => [
                            'Lingkungan kerja yang berjalan dengan data dan pengalaman profesional, serta mengedepankan komunikasi dan memberikan kesempatan belajar yang luas.',
                        ],
                    ],
                    [
                        'name' => 'Alexandra Aldrich Prajitno',
                        'role' => 'Binus University - HC Wilayah Intern',
                        'image' => 'testimoni-alexandra.webp',
                        'paragraphs' => [
                            'Banyak sekali hal baru yang saya pelajari selama di sini. Lingkungan pekerjaan yang sangat suportif, seru, dan baik serta mentor saya yang sangat sabar dalam mengajari dan menjawab setiap pertanyaan saya saat saya merasa kesulitan. Tidak hanya itu, saya diajarkan banyak hal, tidak hanya perihal yang gampang tetapi juga pekerjaan atau perihal yang kompleks. Hal tersebut membuat saya merasa sangat terdukung dan berkembang selama menjalani internship di sini.',
                        ],
                    ],
                    [
                        'name' => 'Marcella Saputra',
                        'role' => 'Universitas Tarumanagara - Intern HC',
                        'image' => 'testimoni-marcella.webp',
                        'paragraphs' => [
                            'Merupakan pengalaman yang berharga untuk saya karena pernah menjadi bagian dari keluarga SGS. Lingkungannya sangat suportif dan saya telah mendapatkan banyak pelajaran berharga selama melaksanakan magang di sini.',
                        ],
                    ],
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
                        <button type="button" data-program-card="{{ $idx }}"
                            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
                            class="program-accordion-card group relative h-48 sm:h-full rounded-2xl overflow-hidden cursor-pointer text-left transition-[flex-grow,box-shadow,transform] duration-500 ease-out focus:outline-none {{ $isActive ? 'sm:flex-[2.6] shadow-xl ring-2 ring-[#B11116]/30' : 'sm:flex-1 shadow-md hover:shadow-lg' }}">

                            <img src="{{ asset('assets/images/' . $item['cover']) }}?v={{ @filemtime(public_path('assets/images/' . $item['cover'])) ?: 1 }}" alt="{{ $item['title'] }}"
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
                                <span
                                    class="text-[11px] sm:text-xs font-bold leading-tight whitespace-pre-line drop-shadow-xs">
                                    {{ $item['short_title'] }}
                                </span>
                            </div>

                            <div
                                class="program-card-expanded absolute inset-x-0 bottom-0 p-3 sm:p-5 flex flex-col items-start justify-end gap-1 sm:flex-row sm:items-end sm:gap-3 text-white transition-all duration-400 {{ $isActive ? 'opacity-100 translate-y-0' : 'opacity-0 pointer-events-none translate-y-3' }}">
                                <span class="text-2xl sm:text-5xl font-extrabold leading-none drop-shadow-sm shrink-0">
                                    {{ $item['number'] }}
                                </span>
                                <span class="h-[2px] w-6 sm:w-[2px] sm:h-10 bg-white/90 shrink-0 mb-0.5"></span>
                                <span
                                    class="text-sm sm:text-lg font-bold leading-tight whitespace-pre-line drop-shadow-sm">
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
                            class="font-display-title text-xl sm:text-2xl md:text-[1.65rem] font-extrabold text-slate-950 tracking-tight">
                            {{ $item['title'] }}
                        </h2>
                        <p class="mt-4 text-slate-700 text-sm sm:text-base leading-relaxed font-normal">
                            {{ $item['prefix'] }}<strong
                                class="font-semibold text-slate-900">{{ $item['highlight'] }}</strong>{{ $item['suffix'] }}
                        </p>
                    </div>

                    @if ($idx === 0)
                        {{-- Pencapaian Management Trainee (Banner Merah Sosro + Ornamen & Daun Teh) --}}
                        <div id="mtCounterBanner"
                            class="max-w-5xl mx-auto mt-9 sm:mt-11 relative rounded-3xl bg-gradient-to-r from-[#8f0c11] via-[#B11116] to-[#cf1b22] text-white px-7 py-8 sm:px-10 sm:py-10 shadow-[0_20px_50px_rgba(177,17,22,0.28)] overflow-hidden">
                            {{-- Subtle dot texture --}}
                            <div class="pointer-events-none absolute inset-0 opacity-[0.12]"
                                style="background-image: radial-gradient(#ffffff 1.1px, transparent 1.1px); background-size: 22px 22px;">
                            </div>
                            {{-- Soft ambient glows --}}
                            <div
                                class="pointer-events-none absolute -top-20 -left-16 w-60 h-60 rounded-full bg-white/10 blur-3xl">
                            </div>
                            <div
                                class="pointer-events-none absolute -bottom-24 -right-14 w-64 h-64 rounded-full bg-black/20 blur-3xl">
                            </div>

                            {{-- Ornamen Sosro di sudut kiri bawah & kanan atas --}}
                            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                                class="pointer-events-none select-none absolute -bottom-10 -left-8 w-40 sm:w-48 object-contain opacity-[0.13] -rotate-12 brightness-200">
                            <img src="{{ asset('assets/images/sosro-ornament.webp') }}" alt=""
                                class="pointer-events-none select-none absolute -top-10 -right-8 w-36 sm:w-44 object-contain opacity-[0.11] rotate-12 brightness-200">

                            {{-- Aksen daun teh halus (tidak menabrak teks/angka) --}}
                            <svg class="pointer-events-none select-none absolute top-2 left-[40%] w-16 h-16 text-white/[0.08] -rotate-12"
                                viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40zM16 48c6-10 16-20 28-28-10 10-20 20-26 30l-2-2z" />
                            </svg>
                            <svg class="pointer-events-none select-none absolute -bottom-4 right-[22%] w-20 h-20 text-white/[0.08] rotate-45"
                                viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M52 10C34 10 18 20 12 38c-1.5 4.5-2 9-2 14 5 0 9.5-.5 14-2 18-6 28-22 28-40zM16 48c6-10 16-20 28-28-10 10-20 20-26 30l-2-2z" />
                            </svg>

                            <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-7 md:gap-8 items-center">
                                <div class="md:col-span-5 text-center md:text-left">
                                    <h3 class="text-2xl sm:text-3xl font-extrabold leading-tight drop-shadow-xs">
                                        Mencetak Pemimpin Masa Depan Sosro
                                    </h3>
                                    <p class="mt-2.5 text-xs sm:text-sm text-red-100/90 leading-relaxed">
                                        Program akselerasi kepemimpinan lintas fungsi PT Sinar Sosro Gunung Slamat.
                                    </p>
                                </div>
                                <div class="md:col-span-7 grid grid-cols-2 divide-x divide-white/20">
                                    <div class="px-4 sm:px-6 py-2 text-center">
                                        <div class="flex items-baseline justify-center gap-1">
                                            <span data-scramble-counter data-target="116" data-duration="1500"
                                                class="tabular-nums text-4xl sm:text-5xl font-extrabold text-white tracking-tight leading-none transition-transform duration-200">
                                                000
                                            </span>
                                            <span class="text-xl sm:text-2xl font-extrabold text-red-200">+</span>
                                        </div>
                                        <p class="mt-2.5 text-xs sm:text-sm font-semibold text-red-50/95">Total Lulusan MT
                                        </p>
                                    </div>
                                    <div class="px-4 sm:px-6 py-2 text-center">
                                        <div class="flex items-baseline justify-center gap-1.5">
                                            <span data-scramble-counter data-target="14" data-duration="1500"
                                                class="tabular-nums text-4xl sm:text-5xl font-extrabold text-white tracking-tight leading-none transition-transform duration-200">
                                                00
                                            </span>
                                        </div>
                                        <p class="mt-2.5 text-xs sm:text-sm font-semibold text-red-50/95">Total Batch MT
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="peta-lokasi-mt" class="mt-8 sm:mt-10">
                            {{-- Switch Lampu Filter Peta: Pabrik vs KPW (HO tampil di keduanya) --}}
                            <div class="flex flex-col items-center gap-2 mb-4">
                                <div id="mapSwitchTrack" class="map-switch-track" data-state="pabrik" role="group"
                                    aria-label="Pilih tampilan peta lokasi">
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
                            <div
                                class="relative rounded-2xl bg-[#f8fafc] border border-slate-200/90 p-2 sm:p-4 overflow-hidden">
                                {{-- Active Selection Detail Card (Top Right — hidden until hover) --}}
                                <div id="mapActiveCard"
                                    class="hidden opacity-0 sm:pointer-events-none transition-opacity duration-150 relative z-20 mb-3 sm:mb-0 sm:absolute sm:top-5 sm:right-5 sm:w-72 bg-white border border-slate-200 border-l-[3px] border-l-[#B11116] rounded-lg shadow-[0_6px_20px_rgba(15,23,42,0.08)] overflow-hidden">
                                    <div class="px-4 py-3.5 flex items-start gap-3">
                                        <img src="{{ asset('assets/images/tutup-botol-sosro-v2.svg') }}" alt=""
                                            class="w-11 h-14 object-contain shrink-0 -mt-0.5 select-none">
                                        <div class="min-w-0 flex-1">
                                            <p id="mapActiveTitle" class="text-sm font-bold text-slate-900 leading-snug">
                                                Deli Serdang</p>
                                            <p id="mapActiveRegion" class="mt-0.5 text-xs text-slate-500 leading-snug">
                                                Sumatera Utara</p>
                                        </div>
                                        <button type="button" id="mapActiveClose" aria-label="Tutup detail lokasi"
                                            class="sm:hidden shrink-0 w-10 h-10 -mr-2 -mt-1.5 flex items-center justify-center rounded-full text-slate-500 hover:text-slate-800 hover:bg-slate-100 text-xl font-bold transition cursor-pointer">
                                            &times;
                                        </button>
                                    </div>
                                    <div class="px-4 py-2 bg-[#faf8f8] border-t border-slate-100">
                                        <span id="mapActiveCategory" class="text-xs font-semibold text-[#B11116]">Pabrik
                                            Ready to Drink</span>
                                    </div>
                                </div>

                                <div class="relative z-10 w-full">
                                    <svg id="indonesiaMapSvg" viewBox="0 0 1000 383" class="w-full h-auto select-none"
                                        role="img"
                                        aria-label="Peta Indonesia Lokasi Pabrik dan Kantor Penjualan PT Sinar Sosro Gunung Slamat">
                                        <defs>
                                            <linearGradient id="indoLandGrad" x1="0" y1="0"
                                                x2="1" y2="1">
                                                <stop offset="0%" stop-color="#e2e8f0" />
                                                <stop offset="50%" stop-color="#cbd5e1" />
                                                <stop offset="100%" stop-color="#dbeafe" />
                                            </linearGradient>
                                            <filter id="landShadow" x="-5%" y="-5%" width="110%" height="110%">
                                                <feDropShadow dx="0" dy="2" stdDeviation="2.5"
                                                    flood-color="#0f172a" flood-opacity="0.12" />
                                            </filter>
                                            <filter id="capShadow" x="-40%" y="-40%" width="180%" height="180%">
                                                <feDropShadow dx="0" dy="1.4" stdDeviation="1.4"
                                                    flood-color="#0f172a" flood-opacity="0.38" />
                                            </filter>
                                        </defs>

                                        {{-- Accurate Province-Level Indonesia Archipelago Map --}}
                                        <x-indonesia-map-paths />

                                        {{-- Location Dots Layer (rendered dynamically by JS) --}}
                                        <g id="mapDotsLayer"></g>
                                    </svg>
                                </div>
                            </div>
                            <div id="mapMobileChips" class="sm:hidden mt-3 flex flex-wrap gap-1.5" aria-label="Pilih lokasi pada peta"></div>
                        </div>
                    @endif

                    <div class="program-gallery-strip grid grid-cols-2 gap-3.5 max-w-5xl mx-auto mt-9 sm:mt-11"
                        data-gallery-group="{{ $idx }}">
                        @foreach ($item['gallery'] as $pIdx => $photo)
                            @php
                                $photoUrl = asset('assets/images/' . $photo['image']) . '?v=' . (@filemtime(public_path('assets/images/' . $photo['image'])) ?: 1);
                            @endphp
                            <button type="button" data-lightbox-trigger data-lightbox-group="{{ $idx }}"
                                data-lightbox-index="{{ $pIdx }}"
                                data-lightbox-src="{{ $photoUrl }}"
                                data-lightbox-alt="{{ $photo['alt'] }}" aria-label="Perbesar foto: {{ $photo['alt'] }}"
                                class="program-gallery-item group relative aspect-square md:aspect-auto rounded-2xl overflow-hidden bg-[#B11116]/10 shadow-md hover:shadow-xl cursor-zoom-in text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2">
                                <img src="{{ $photoUrl }}" alt="{{ $photo['alt'] }}"
                                    class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/75 via-slate-950/25 to-transparent px-3.5 py-3 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-250 flex items-end justify-between gap-2">
                                    <span
                                        class="text-white text-xs font-semibold leading-snug line-clamp-2">{{ $photo['alt'] }}</span>
                                    <span
                                        class="w-7 h-7 rounded-full bg-white/90 text-[#B11116] flex items-center justify-center shrink-0 shadow-sm"
                                        aria-hidden="true">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2.4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zM11 8v6M8 11h6" />
                                        </svg>
                                    </span>
                                </div>
                            </button>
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
                        class="font-display-title text-xl sm:text-2xl md:text-[1.65rem] font-extrabold text-slate-950 tracking-tight text-center mb-9 sm:mb-11">
                        {{ $item['testi_heading'] }}
                    </h2>

                    @if ($idx === 0 || $idx === 2 || $idx === 3)
                        {{-- Testimoni Panggung Fokus (Master–Detail, Menu Bawah + Auto-Rotate 8s) --}}
                        @php $hasMultipleTesti = count($item['testimonials']) > 1; @endphp
                        <div data-focus-testi-stage="{{ $idx }}" class="max-w-4xl mx-auto space-y-5">
                            <div
                                class="relative rounded-3xl bg-[#faf9f9] border border-slate-200/90 p-7 sm:p-10 flex flex-col justify-between min-h-[280px]">
                                <svg class="w-9 h-9 text-[#B11116]/20 mb-4 shrink-0" viewBox="0 0 36 36"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M14.5 16.5H8.5C8.7 12.1 10.9 9.5 14.8 8.3L13.5 5.2C7.4 7.1 4.5 11.7 4.5 19V29.5H14.5V16.5ZM31.5 16.5H25.5C25.7 12.1 27.9 9.5 31.8 8.3L30.5 5.2C24.4 7.1 21.5 11.7 21.5 19V29.5H31.5V16.5Z" />
                                </svg>

                                @foreach ($item['testimonials'] as $tIdx => $testi)
                                    <div id="focus-testi-{{ $idx }}-panel-{{ $tIdx }}" role="tabpanel"
                                        aria-labelledby="focus-testi-{{ $idx }}-tab-{{ $tIdx }}"
                                        data-focus-testi-panel="{{ $tIdx }}"
                                        class="{{ $tIdx === 0 ? 'block' : 'hidden' }} flex-1 flex flex-col justify-between">
                                        <div class="max-w-[66ch] space-y-4">
                                            @foreach ($testi['paragraphs'] as $pIdx => $paragraph)
                                                <p
                                                    class="{{ $pIdx === 0 ? 'text-base sm:text-[17px] text-slate-800 leading-[1.75] font-normal' : 'text-sm sm:text-base text-[#B11116] font-semibold italic leading-relaxed' }}">
                                                    {{ $paragraph }}
                                                </p>
                                            @endforeach
                                        </div>

                                        <div
                                            class="mt-7 pt-5 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-4">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ asset('assets/images/' . $testi['image']) }}"
                                                    alt="{{ $testi['name'] }}"
                                                    class="w-11 h-11 rounded-full object-cover object-top border border-slate-200 shrink-0">
                                                <div>
                                                    <p class="text-sm font-bold text-slate-950">{{ $testi['name'] }}</p>
                                                    <p class="text-xs font-semibold text-[#B11116]">{{ $testi['role'] }}
                                                    </p>
                                                </div>
                                            </div>
                                            @if ($hasMultipleTesti)
                                                <div class="flex items-center gap-2">
                                                    <button type="button" data-focus-testi-prev
                                                        aria-label="Testimoni sebelumnya"
                                                        class="cursor-pointer w-11 h-11 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2.2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 19l-7-7 7-7" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" data-focus-testi-next
                                                        aria-label="Testimoni berikutnya"
                                                        class="cursor-pointer w-11 h-11 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2.2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            @if ($hasMultipleTesti)
                                <div class="grid grid-cols-1 {{ count($item['testimonials']) === 3 ? 'sm:grid-cols-3' : (count($item['testimonials']) > 3 ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2') }} gap-3.5"
                                    role="tablist" aria-label="Pilih testimoni {{ $item['title'] }}">
                                    @foreach ($item['testimonials'] as $tIdx => $testi)
                                        <button type="button" role="tab"
                                            id="focus-testi-{{ $idx }}-tab-{{ $tIdx }}"
                                            aria-controls="focus-testi-{{ $idx }}-panel-{{ $tIdx }}"
                                            aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}"
                                            data-focus-testi-tab="{{ $tIdx }}"
                                            class="mt-testi-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-4 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 {{ $tIdx === 0 ? 'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]' : 'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40' }}">
                                            <div class="flex items-center gap-3.5">
                                                <img src="{{ asset('assets/images/' . $testi['image']) }}"
                                                    alt="{{ $testi['name'] }}"
                                                    class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 {{ $tIdx === 0 ? 'ring-white/60' : 'ring-slate-100' }}">
                                                <div class="min-w-0">
                                                    <p
                                                        class="mt-testi-tab-name text-sm font-bold truncate {{ $tIdx === 0 ? 'text-white' : 'text-slate-900' }}">
                                                        {{ $testi['name'] }}
                                                    </p>
                                                    <p
                                                        class="mt-testi-tab-role text-xs font-medium mt-0.5 truncate {{ $tIdx === 0 ? 'text-red-100' : 'text-slate-500' }}">
                                                        {{ $testi['role'] }}
                                                    </p>
                                                </div>
                                            </div>
                                            <span aria-hidden="true"
                                                class="mt-testi-progress-bar pointer-events-none absolute bottom-0 left-0 right-0 h-[3px] bg-white/75 {{ $tIdx === 0 ? 'opacity-100' : 'opacity-0' }}"></span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @elseif ($idx === 1)
                        {{-- Testimoni Guru Magang — Opsi A: Panggung Split (Foto Sekolah Kiri + Kesan & Pesan Kanan + Tab Bawah) --}}
                        <div id="gmTestimoniStage" class="max-w-4xl mx-auto space-y-5">
                            <div
                                class="relative rounded-3xl bg-[#faf9f9] border border-slate-200/90 overflow-hidden shadow-[0_10px_30px_rgba(15,23,42,0.05)]">
                                @foreach ($item['testimonials'] as $gIdx => $s)
                                    <div id="gm-testi-panel-{{ $gIdx }}" role="tabpanel"
                                        aria-labelledby="gm-testi-tab-{{ $gIdx }}"
                                        data-gm-testi-panel="{{ $gIdx }}"
                                        class="{{ $gIdx === 0 ? 'grid' : 'hidden' }} grid-cols-1 md:grid-cols-12">
                                        {{-- Foto Sekolah (Kiri 5 Kolom) --}}
                                        <div
                                            class="md:col-span-5 relative min-h-[230px] sm:min-h-[280px] md:min-h-[340px] max-h-[340px] md:max-h-none bg-slate-200 overflow-hidden">
                                            <img src="{{ asset('assets/images/' . $s['school_photo']) }}"
                                                alt="{{ $s['school_photo_alt'] }}" class="w-full h-full object-cover">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/15 to-transparent">
                                            </div>
                                            <div class="absolute bottom-4 left-4 right-4">
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-[#B11116] text-xs font-bold shadow-sm">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2.2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 14l9-5-9-5-9 5 9 5z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 14l6.16-3.422A12.083 12.083 0 0112 21a12.083 12.083 0 01-6.16-10.422L12 14z" />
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
                                                        {{ $s['kesan'] }}
                                                    </p>
                                                </div>

                                                <div class="rounded-2xl bg-white border border-red-100 px-4 py-3">
                                                    <p class="text-xs font-bold text-[#B11116] mb-1">Pesan</p>
                                                    <p class="text-sm text-slate-700 leading-relaxed font-medium">
                                                        {{ $s['pesan'] }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div
                                                class="mt-6 pt-4 border-t border-slate-200/80 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-[#B11116] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                                        {{ $s['initials'] }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-bold text-slate-950 truncate">
                                                            {{ $s['name'] }}</p>
                                                        <p class="text-xs text-slate-500 truncate">{{ $s['role'] }}</p>
                                                    </div>
                                                </div>
                                                <div class="flex items-center gap-2 shrink-0">
                                                    <button type="button" data-gm-testi-prev
                                                        aria-label="Sekolah sebelumnya"
                                                        class="cursor-pointer w-11 h-11 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2.2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15 19l-7-7 7-7" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" data-gm-testi-next
                                                        aria-label="Sekolah berikutnya"
                                                        class="cursor-pointer w-11 h-11 rounded-full border border-slate-200 bg-white hover:border-[#B11116] hover:text-[#B11116] text-slate-600 flex items-center justify-center transition">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor" stroke-width="2.2">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="grid grid-cols-1 {{ count($item['testimonials']) === 3 ? 'sm:grid-cols-3' : (count($item['testimonials']) > 3 ? 'sm:grid-cols-2 lg:grid-cols-4' : 'sm:grid-cols-2') }} gap-3.5"
                                role="tablist" aria-label="Pilih sekolah Guru Magang">
                                @foreach ($item['testimonials'] as $gIdx => $s)
                                    <button type="button" role="tab" id="gm-testi-tab-{{ $gIdx }}"
                                        aria-controls="gm-testi-panel-{{ $gIdx }}"
                                        aria-selected="{{ $gIdx === 0 ? 'true' : 'false' }}"
                                        data-gm-testi-tab="{{ $gIdx }}"
                                        class="gm-testi-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-3.5 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 {{ $gIdx === 0 ? 'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]' : 'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40' }}">
                                        <div class="flex items-center gap-3.5">
                                            <img src="{{ asset('assets/images/' . $s['school_photo']) }}"
                                                alt="{{ $s['school'] }}"
                                                class="w-14 h-11 rounded-xl object-cover shrink-0 ring-2 {{ $gIdx === 0 ? 'ring-white/50' : 'ring-slate-100' }}">
                                            <div class="min-w-0">
                                                <p
                                                    class="gm-testi-tab-school text-sm font-bold truncate {{ $gIdx === 0 ? 'text-white' : 'text-slate-900' }}">
                                                    {{ $s['school'] }}
                                                </p>
                                                <p
                                                    class="gm-testi-tab-teacher text-xs font-medium mt-0.5 truncate {{ $gIdx === 0 ? 'text-red-100' : 'text-slate-500' }}">
                                                    {{ $s['name'] }}
                                                </p>
                                            </div>
                                        </div>
                                        <span aria-hidden="true"
                                            class="mt-testi-progress-bar pointer-events-none absolute bottom-0 left-0 right-0 h-[3px] bg-white/75 {{ $gIdx === 0 ? 'opacity-100' : 'opacity-0' }}"></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                            @foreach ($item['testimonials'] as $testi)
                                <div
                                    class="group relative bg-white rounded-2xl border border-red-200/80 hover:border-[#B11116] shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
                                    <div
                                        class="bg-[#B11116] text-white text-center font-extrabold text-xs uppercase tracking-wide overflow-hidden max-h-0 opacity-0 group-hover:max-h-10 group-hover:py-2 group-hover:opacity-100 transition-all duration-300 px-3">
                                        {{ $testi['name'] }}
                                    </div>

                                    <div class="px-4 pt-6 pb-6 text-center flex-1 flex flex-col items-center">
                                        <div
                                            class="w-20 h-20 rounded-full overflow-hidden bg-slate-200 border-2 border-slate-100 shadow-xs shrink-0">
                                            <img src="{{ asset('assets/images/' . $testi['image']) }}"
                                                alt="{{ $testi['name'] }}" class="w-full h-full object-cover object-top">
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
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Lightbox Galeri Foto Program --}}
    <div id="programGalleryLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto galeri"
        class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-950/90 backdrop-blur-sm p-4 sm:p-8">
        <button type="button" id="lightboxCloseBtn" aria-label="Tutup pratinjau"
            class="cursor-pointer z-20 absolute top-4 right-4 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-black/60 hover:bg-black/80 border border-white/25 text-white flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <button type="button" id="lightboxPrevBtn" aria-label="Foto sebelumnya"
            class="cursor-pointer z-20 absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-black/80 border border-white/25 text-white flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button type="button" id="lightboxNextBtn" aria-label="Foto berikutnya"
            class="cursor-pointer z-20 absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-black/80 border border-white/25 text-white flex items-center justify-center transition">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <div class="flex flex-col items-center max-w-[92vw] max-h-[88vh]">
            <img id="lightboxImage" src="" alt=""
                class="max-h-[76vh] max-w-[min(90vw,1024px)] w-auto h-auto object-contain rounded-2xl shadow-2xl select-none">
            <div class="mt-3.5 text-center px-4">
                <p id="lightboxCaption" class="text-white text-sm sm:text-base font-semibold"></p>
                <p id="lightboxCounter" class="mt-0.5 text-white/65 text-xs font-medium"></p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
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

            // ================= LIGHTBOX GALERI FOTO PROGRAM =================
            const lightboxEl = document.getElementById('programGalleryLightbox');
            const lightboxImg = document.getElementById('lightboxImage');
            const lightboxCaption = document.getElementById('lightboxCaption');
            const lightboxCounter = document.getElementById('lightboxCounter');
            const lightboxCloseBtn = document.getElementById('lightboxCloseBtn');
            const lightboxPrevBtn = document.getElementById('lightboxPrevBtn');
            const lightboxNextBtn = document.getElementById('lightboxNextBtn');

            if (lightboxEl && lightboxImg) {
                let currentGroupItems = [];
                let currentPhotoIdx = 0;

                const renderLightbox = () => {
                    const item = currentGroupItems[currentPhotoIdx];
                    if (!item) return;
                    lightboxImg.src = item.dataset.lightboxSrc || '';
                    lightboxImg.alt = item.dataset.lightboxAlt || '';
                    if (lightboxCaption) lightboxCaption.textContent = item.dataset.lightboxAlt || '';
                    if (lightboxCounter) lightboxCounter.textContent =
                        `${currentPhotoIdx + 1} / ${currentGroupItems.length}`;
                };

                const openLightbox = (groupId, photoIdx) => {
                    currentGroupItems = Array.from(document.querySelectorAll(
                        `[data-lightbox-trigger][data-lightbox-group="${groupId}"]`));
                    if (!currentGroupItems.length) return;
                    currentPhotoIdx = ((photoIdx % currentGroupItems.length) + currentGroupItems.length) %
                        currentGroupItems.length;
                    renderLightbox();
                    lightboxEl.classList.remove('hidden');
                    lightboxEl.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                };

                const closeLightbox = () => {
                    lightboxEl.classList.add('hidden');
                    lightboxEl.classList.remove('flex');
                    document.body.style.overflow = '';
                };

                document.querySelectorAll('[data-lightbox-trigger]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        openLightbox(btn.dataset.lightboxGroup, Number(btn.dataset.lightboxIndex));
                    });
                });

                lightboxCloseBtn?.addEventListener('click', closeLightbox);
                lightboxPrevBtn?.addEventListener('click', () => {
                    if (!currentGroupItems.length) return;
                    currentPhotoIdx = (currentPhotoIdx - 1 + currentGroupItems.length) % currentGroupItems
                        .length;
                    renderLightbox();
                });
                lightboxNextBtn?.addEventListener('click', () => {
                    if (!currentGroupItems.length) return;
                    currentPhotoIdx = (currentPhotoIdx + 1) % currentGroupItems.length;
                    renderLightbox();
                });

                lightboxEl.addEventListener('click', (e) => {
                    if (e.target === lightboxEl) closeLightbox();
                });

                let lightboxSwipeX = 0;
                lightboxEl.addEventListener('touchstart', (e) => {
                    lightboxSwipeX = e.changedTouches[0].clientX;
                }, { passive: true });
                lightboxEl.addEventListener('touchend', (e) => {
                    const dx = e.changedTouches[0].clientX - lightboxSwipeX;
                    if (Math.abs(dx) > 45 && currentGroupItems.length > 1) {
                        if (dx < 0) lightboxNextBtn?.click();
                        else lightboxPrevBtn?.click();
                    }
                }, { passive: true });

                document.addEventListener('keydown', (e) => {
                    if (lightboxEl.classList.contains('hidden')) return;
                    if (e.key === 'Escape') closeLightbox();
                    else if (e.key === 'ArrowLeft') lightboxPrevBtn?.click();
                    else if (e.key === 'ArrowRight') lightboxNextBtn?.click();
                });
            }

            // ================= TESTIMONI PANGGUNG FOKUS (MT & PEMAGANGAN SALES + AUTO-ROTATE 8s) =================
            document.querySelectorAll('[data-focus-testi-stage]').forEach((stage) => {
                const stageTabs = Array.from(stage.querySelectorAll('[data-focus-testi-tab]'));
                const stagePanels = Array.from(stage.querySelectorAll('[data-focus-testi-panel]'));
                if (stageTabs.length <= 1 || stagePanels.length <= 1) return;

                const AUTO_MS = 8000;
                const prefersReducedMotion = (window.matchMedia && window.matchMedia(
                    '(prefers-reduced-motion: reduce)').matches) || (window.matchMedia && window.matchMedia(
                    '(pointer: coarse)').matches);
                let activeIdxLocal = 0;
                let autoTimer = null;
                let remainingMs = AUTO_MS;
                let cycleStartedAt = 0;
                let isPaused = false;

                const restartBars = () => {
                    stageTabs.forEach((tab, idx) => {
                        const bar = tab.querySelector('.mt-testi-progress-bar');
                        if (!bar) return;
                        bar.classList.remove('is-running');
                        bar.style.animationPlayState = 'running';
                        if (idx === activeIdxLocal && !prefersReducedMotion) {
                            bar.classList.remove('opacity-0');
                            bar.classList.add('opacity-100');
                            void bar.offsetWidth;
                            bar.classList.add('is-running');
                            if (isPaused) {
                                bar.style.animationPlayState = 'paused';
                            }
                        } else {
                            bar.classList.remove('opacity-100');
                            bar.classList.add('opacity-0');
                        }
                    });
                };

                const scheduleAuto = (delayMs = AUTO_MS) => {
                    if (autoTimer) {
                        clearTimeout(autoTimer);
                        autoTimer = null;
                    }
                    if (prefersReducedMotion || isPaused) return;
                    remainingMs = delayMs;
                    cycleStartedAt = Date.now();
                    autoTimer = setTimeout(() => {
                        setStageTesti(activeIdxLocal + 1);
                    }, delayMs);
                };

                const pauseAuto = () => {
                    if (isPaused || prefersReducedMotion) return;
                    isPaused = true;
                    if (autoTimer) {
                        clearTimeout(autoTimer);
                        autoTimer = null;
                        remainingMs = Math.max(400, remainingMs - (Date.now() - cycleStartedAt));
                    }
                    const activeBar = stageTabs[activeIdxLocal]?.querySelector(
                        '.mt-testi-progress-bar');
                    if (activeBar) activeBar.style.animationPlayState = 'paused';
                };

                const resumeAuto = () => {
                    if (!isPaused || prefersReducedMotion) return;
                    isPaused = false;
                    const activeBar = stageTabs[activeIdxLocal]?.querySelector(
                        '.mt-testi-progress-bar');
                    if (activeBar) activeBar.style.animationPlayState = 'running';
                    scheduleAuto(remainingMs);
                };

                const setStageTesti = (targetIdx) => {
                    const count = stageTabs.length;
                    activeIdxLocal = ((targetIdx % count) + count) % count;

                    stageTabs.forEach((tab, idx) => {
                        const isAct = idx === activeIdxLocal;
                        tab.setAttribute('aria-selected', isAct ? 'true' : 'false');
                        tab.className =
                            'mt-testi-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-4 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 ' +
                            (
                                isAct ?
                                'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]' :
                                'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40'
                            );

                        const img = tab.querySelector('img');
                        if (img) {
                            img.className =
                                'w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ' +
                                (isAct ? 'ring-white/60' : 'ring-slate-100');
                        }
                        const nameEl = tab.querySelector('.mt-testi-tab-name');
                        if (nameEl) {
                            nameEl.className = 'mt-testi-tab-name text-sm font-bold truncate ' +
                                (isAct ? 'text-white' : 'text-slate-900');
                        }
                        const roleEl = tab.querySelector('.mt-testi-tab-role');
                        if (roleEl) {
                            roleEl.className =
                                'mt-testi-tab-role text-xs font-medium mt-0.5 truncate ' + (
                                    isAct ? 'text-red-100' : 'text-slate-500');
                        }
                    });

                    stagePanels.forEach((panel, idx) => {
                        panel.classList.toggle('hidden', idx !== activeIdxLocal);
                        panel.classList.toggle('block', idx === activeIdxLocal);
                    });

                    remainingMs = AUTO_MS;
                    restartBars();
                    scheduleAuto(AUTO_MS);
                };

                stageTabs.forEach((tab) => {
                    const idx = Number(tab.dataset.focusTestiTab);
                    tab.addEventListener('click', () => setStageTesti(idx));
                    tab.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                            e.preventDefault();
                            setStageTesti(activeIdxLocal + 1);
                            stageTabs[activeIdxLocal]?.focus();
                        } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                            e.preventDefault();
                            setStageTesti(activeIdxLocal - 1);
                            stageTabs[activeIdxLocal]?.focus();
                        }
                    });
                });

                stage.querySelectorAll('[data-focus-testi-prev]').forEach((btn) => {
                    btn.addEventListener('click', () => setStageTesti(activeIdxLocal - 1));
                });
                stage.querySelectorAll('[data-focus-testi-next]').forEach((btn) => {
                    btn.addEventListener('click', () => setStageTesti(activeIdxLocal + 1));
                });

                stage.addEventListener('mouseenter', pauseAuto);
                stage.addEventListener('mouseleave', resumeAuto);
                stage.addEventListener('focusin', pauseAuto);
                stage.addEventListener('focusout', (e) => {
                    if (!stage.contains(e.relatedTarget)) {
                        resumeAuto();
                    }
                });

                restartBars();
                scheduleAuto(AUTO_MS);
            });

            // ================= TESTIMONI GURU MAGANG (SPLIT SHOWCASE + AUTO-ROTATE 8s) =================
            const gmTestiStage = document.getElementById('gmTestimoniStage');
            const gmTestiTabs = Array.from(document.querySelectorAll('[data-gm-testi-tab]'));
            const gmTestiPanels = Array.from(document.querySelectorAll('[data-gm-testi-panel]'));
            if (gmTestiStage && gmTestiTabs.length && gmTestiPanels.length) {
                const GM_AUTO_MS = 8000;
                const prefersReducedMotion = (window.matchMedia && window.matchMedia(
                    '(prefers-reduced-motion: reduce)').matches) || (window.matchMedia && window.matchMedia(
                    '(pointer: coarse)').matches);
                let gmActive = 0;
                let gmTimer = null;
                let gmRemaining = GM_AUTO_MS;
                let gmStartedAt = 0;
                let gmPaused = false;

                const restartGmBars = () => {
                    gmTestiTabs.forEach((tab, idx) => {
                        const bar = tab.querySelector('.mt-testi-progress-bar');
                        if (!bar) return;
                        bar.classList.remove('is-running');
                        bar.style.animationPlayState = 'running';
                        if (idx === gmActive && !prefersReducedMotion) {
                            bar.classList.remove('opacity-0');
                            bar.classList.add('opacity-100');
                            void bar.offsetWidth;
                            bar.classList.add('is-running');
                            if (gmPaused) bar.style.animationPlayState = 'paused';
                        } else {
                            bar.classList.remove('opacity-100');
                            bar.classList.add('opacity-0');
                        }
                    });
                };

                const scheduleGm = (delay = GM_AUTO_MS) => {
                    if (gmTimer) {
                        clearTimeout(gmTimer);
                        gmTimer = null;
                    }
                    if (prefersReducedMotion || gmPaused) return;
                    gmRemaining = delay;
                    gmStartedAt = Date.now();
                    gmTimer = setTimeout(() => setGmTesti(gmActive + 1), delay);
                };

                const pauseGm = () => {
                    if (gmPaused || prefersReducedMotion) return;
                    gmPaused = true;
                    if (gmTimer) {
                        clearTimeout(gmTimer);
                        gmTimer = null;
                        gmRemaining = Math.max(400, gmRemaining - (Date.now() - gmStartedAt));
                    }
                    const bar = gmTestiTabs[gmActive]?.querySelector('.mt-testi-progress-bar');
                    if (bar) bar.style.animationPlayState = 'paused';
                };

                const resumeGm = () => {
                    if (!gmPaused || prefersReducedMotion) return;
                    gmPaused = false;
                    const bar = gmTestiTabs[gmActive]?.querySelector('.mt-testi-progress-bar');
                    if (bar) bar.style.animationPlayState = 'running';
                    scheduleGm(gmRemaining);
                };

                const setGmTesti = (targetIdx) => {
                    const count = gmTestiTabs.length;
                    gmActive = ((targetIdx % count) + count) % count;

                    gmTestiTabs.forEach((tab, idx) => {
                        const isAct = idx === gmActive;
                        tab.setAttribute('aria-selected', isAct ? 'true' : 'false');
                        tab.className =
                            'gm-testi-tab relative overflow-hidden cursor-pointer text-left w-full rounded-2xl p-3.5 border transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116] focus-visible:ring-offset-2 ' +
                            (
                                isAct ?
                                'bg-[#B11116] border-[#B11116] text-white shadow-[0_12px_30px_rgba(177,17,22,0.22)]' :
                                'bg-white border-slate-200 text-slate-800 hover:border-red-200 hover:bg-red-50/40'
                            );
                        const img = tab.querySelector('img');
                        if (img) img.className = 'w-14 h-11 rounded-xl object-cover shrink-0 ring-2 ' +
                            (isAct ? 'ring-white/50' : 'ring-slate-100');
                        const schoolEl = tab.querySelector('.gm-testi-tab-school');
                        if (schoolEl) schoolEl.className =
                            'gm-testi-tab-school text-sm font-bold truncate ' + (isAct ? 'text-white' :
                                'text-slate-900');
                        const teacherEl = tab.querySelector('.gm-testi-tab-teacher');
                        if (teacherEl) teacherEl.className =
                            'gm-testi-tab-teacher text-xs font-medium mt-0.5 truncate ' + (isAct ?
                                'text-red-100' : 'text-slate-500');
                    });

                    gmTestiPanels.forEach((panel, idx) => {
                        panel.classList.toggle('hidden', idx !== gmActive);
                        panel.classList.toggle('grid', idx === gmActive);
                    });

                    gmRemaining = GM_AUTO_MS;
                    restartGmBars();
                    scheduleGm(GM_AUTO_MS);
                };

                gmTestiTabs.forEach((tab) => {
                    const idx = Number(tab.dataset.gmTestiTab);
                    tab.addEventListener('click', () => setGmTesti(idx));
                    tab.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                            e.preventDefault();
                            setGmTesti(gmActive + 1);
                            gmTestiTabs[gmActive]?.focus();
                        } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                            e.preventDefault();
                            setGmTesti(gmActive - 1);
                            gmTestiTabs[gmActive]?.focus();
                        }
                    });
                });

                document.querySelectorAll('[data-gm-testi-prev]').forEach((btn) => btn.addEventListener('click',
                    () => setGmTesti(gmActive - 1)));
                document.querySelectorAll('[data-gm-testi-next]').forEach((btn) => btn.addEventListener('click',
                    () => setGmTesti(gmActive + 1)));

                gmTestiStage.addEventListener('mouseenter', pauseGm);
                gmTestiStage.addEventListener('mouseleave', resumeGm);
                gmTestiStage.addEventListener('focusin', pauseGm);
                gmTestiStage.addEventListener('focusout', (e) => {
                    if (!gmTestiStage.contains(e.relatedTarget)) resumeGm();
                });

                restartGmBars();
                scheduleGm(GM_AUTO_MS);
            }

            // ================= PETA LOKASI INDONESIA (MT) =================
            const dotsLayer = document.getElementById('mapDotsLayer');
            if (dotsLayer) {
                const sosroLocations = [{
                        id: 'ho-jakarta',
                        name: 'Head Office (Graha Rekso)',
                        type: 'ho',
                        region: 'Kelapa Gading, Jakarta Utara',
                        x: 258.5,
                        y: 265.2,
                        callout: {
                            x: 236,
                            y: 226
                        }
                    },

                    {
                        id: 'rtd-deli',
                        name: 'Deli Serdang',
                        type: 'rtd',
                        region: 'Sumatera Utara',
                        x: 90.5,
                        y: 62.3
                    },
                    {
                        id: 'rtd-palembang',
                        name: 'Palembang',
                        type: 'rtd',
                        region: 'Sumatera Selatan',
                        x: 216.2,
                        y: 201.2
                    },
                    {
                        id: 'rtd-cakung',
                        name: 'Cakung',
                        type: 'rtd',
                        region: 'DKI Jakarta',
                        x: 262.8,
                        y: 269.3,
                        callout: {
                            x: 267,
                            y: 226
                        }
                    },
                    {
                        id: 'rtd-sentul',
                        name: 'TPA Sentul',
                        type: 'rtd',
                        region: 'Bogor, Jawa Barat',
                        x: 260.9,
                        y: 277.4,
                        callout: {
                            x: 242,
                            y: 314
                        }
                    },
                    {
                        id: 'rtd-cibitung',
                        name: 'Cibitung',
                        type: 'rtd',
                        region: 'Bekasi, Jawa Barat',
                        x: 267.7,
                        y: 271.0,
                        callout: {
                            x: 294,
                            y: 244
                        }
                    },
                    {
                        id: 'rtd-purbalingga',
                        name: 'TPA Purbalingga',
                        type: 'rtd',
                        region: 'Jawa Tengah',
                        x: 314.1,
                        y: 295.0
                    },
                    {
                        id: 'rtd-ungaran',
                        name: 'Ungaran',
                        type: 'rtd',
                        region: 'Semarang, Jawa Tengah',
                        x: 336.2,
                        y: 289.7
                    },
                    {
                        id: 'rtd-mojokerto',
                        name: 'Mojokerto',
                        type: 'rtd',
                        region: 'Jawa Timur',
                        x: 379.4,
                        y: 296.7
                    },
                    {
                        id: 'rtd-gianyar',
                        name: 'Gianyar',
                        type: 'rtd',
                        region: 'Bali',
                        x: 440.9,
                        y: 319.5
                    },

                    {
                        id: 'rts-slawi',
                        name: 'Pabrik Slawi',
                        type: 'rts',
                        region: 'Tegal, Jawa Tengah',
                        x: 309.4,
                        y: 286.3
                    },

                    {
                        id: 'kpw-sumut',
                        name: 'Sumatera Utara & NAD',
                        type: 'kpw',
                        region: 'Wilayah Sumut & NAD',
                        x: 82.0,
                        y: 61.4
                    },
                    {
                        id: 'kpw-sumbagsel',
                        name: 'Sumatera Bagian Selatan & Babel',
                        type: 'kpw',
                        region: 'Wilayah Sumbagsel & Babel',
                        x: 208.6,
                        y: 197.4
                    },
                    {
                        id: 'kpw-jakarta',
                        name: 'Jakarta & Banten',
                        type: 'kpw',
                        region: 'Wilayah Jakarta & Banten',
                        x: 253.3,
                        y: 269.1,
                        callout: {
                            x: 226,
                            y: 298
                        }
                    },
                    {
                        id: 'kpw-jabar',
                        name: 'Jawa Barat',
                        type: 'kpw',
                        region: 'Wilayah Jawa Barat',
                        x: 276.9,
                        y: 284.8
                    },
                    {
                        id: 'kpw-jateng',
                        name: 'Jawa Tengah',
                        type: 'kpw',
                        region: 'Wilayah Jawa Tengah',
                        x: 336.7,
                        y: 286.1
                    },
                    {
                        id: 'kpw-jatim',
                        name: 'Jawa Timur',
                        type: 'kpw',
                        region: 'Wilayah Jawa Timur',
                        x: 386.2,
                        y: 292.1
                    },
                    {
                        id: 'kpw-bali',
                        name: 'Bali & Nusa Tenggara',
                        type: 'kpw',
                        region: 'Wilayah Bali & Nusra',
                        x: 436.2,
                        y: 321.8
                    },
                    {
                        id: 'kpw-kalsul',
                        name: 'Kalimantan & Sulawesi',
                        type: 'kpw',
                        region: 'Wilayah Kalimantan & Sulawesi',
                        x: 528.3,
                        y: 247.2
                    },
                ];

                const sosroCapSvgUrl = @json(asset('assets/images/tutup-botol-sosro-v2.svg'));
                const typeMeta = {
                    ho: {
                        label: 'Head Office (Kantor Pusat)'
                    },
                    rtd: {
                        label: 'Pabrik Ready to Drink'
                    },
                    rts: {
                        label: 'Pabrik Ready to Serve'
                    },
                    kpw: {
                        label: 'Kantor Penjualan Wilayah'
                    },
                };

                const switchTrackEl = document.getElementById('mapSwitchTrack');
                const filterBtns = Array.from(document.querySelectorAll('.map-filter-btn'));
                const activeCardEl = document.getElementById('mapActiveCard');
                const activeCloseBtn = document.getElementById('mapActiveClose');
                const mobileChipsEl = document.getElementById('mapMobileChips');
                const mapSvgEl = document.getElementById('indonesiaMapSvg');
                const activeCategoryEl = document.getElementById('mapActiveCategory');
                const activeTitleEl = document.getElementById('mapActiveTitle');
                const activeRegionEl = document.getElementById('mapActiveRegion');
                const isCoarseMapPointer = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;

                let activeFilter = 'pabrik';
                let activeMapId = null;

                const syncMobileChipsHighlight = () => {
                    if (!mobileChipsEl) return;
                    mobileChipsEl.querySelectorAll('[data-mobile-chip]').forEach((chip) => {
                        const isSel = chip.dataset.mobileChip === activeMapId;
                        chip.className = isSel
                            ? 'cursor-pointer min-h-[38px] px-3 py-1.5 rounded-full text-xs font-semibold bg-[#B11116] text-white border border-[#B11116] shadow-xs transition'
                            : 'cursor-pointer min-h-[38px] px-3 py-1.5 rounded-full text-xs font-medium bg-white text-slate-700 border border-slate-200 hover:border-red-200 hover:text-[#B11116] transition';
                    });
                };

                const updateActiveCard = (loc) => {
                    if (!loc) return;
                    const meta = typeMeta[loc.type];
                    const tr = (txt) => (typeof window.translateSosroPhrase === 'function' ? window
                        .translateSosroPhrase(txt) : txt);
                    if (activeCategoryEl) activeCategoryEl.textContent = tr(meta.label);
                    if (activeTitleEl) activeTitleEl.textContent = loc.name;
                    if (activeRegionEl) activeRegionEl.textContent = loc.region;
                    if (activeCardEl) {
                        activeCardEl.classList.remove('hidden', 'opacity-0');
                        activeCardEl.classList.add('opacity-100');
                    }

                    syncMobileChipsHighlight();

                    document.querySelectorAll('[data-dir-item]').forEach((item) => {
                        const isSelected = item.dataset.dirItem === loc.id;
                        item.className = isSelected ?
                            'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md bg-red-50/80 border-l-2 border-[#B11116] text-[#B11116] font-semibold transition select-none' :
                            'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md border-l-2 border-transparent text-slate-700 hover:bg-slate-50 font-medium transition select-none';
                    });
                };

                const hideActiveCard = () => {
                    activeMapId = null;
                    if (activeCardEl) {
                        activeCardEl.classList.add('hidden', 'opacity-0');
                        activeCardEl.classList.remove('opacity-100');
                    }
                    syncMobileChipsHighlight();
                    document.querySelectorAll('[data-dir-item]').forEach((item) => {
                        item.className =
                            'w-full text-left flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-md border-l-2 border-transparent text-slate-700 hover:bg-slate-50 font-medium transition select-none';
                    });
                };

                const updateFilterButtons = () => {
                    if (switchTrackEl) {
                        switchTrackEl.dataset.state = activeFilter;
                    }
                    filterBtns.forEach((btn) => {
                        const isAct = btn.dataset.mapFilter === activeFilter;
                        btn.setAttribute('aria-pressed', isAct ? 'true' : 'false');
                        btn.className = isAct ?
                            'map-filter-btn map-switch-btn text-white' :
                            'map-filter-btn map-switch-btn text-slate-600 hover:text-slate-900';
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

                    const visible = sosroLocations.filter(matchesFilter);
                    visible.sort((a, b) => (a.id === activeMapId ? 1 : b.id === activeMapId ? -1 : 0));

                    visible.forEach((loc, idx) => {
                        const hasCallout = Boolean(loc.callout);
                        const px = hasCallout ? loc.callout.x : loc.x;
                        const py = hasCallout ? loc.callout.y : loc.y;
                        const pinScale = hasCallout ? 0.96 : 1;
                        const baseW = 20 * pinScale;
                        const baseH = baseW * capRatio;

                        let calloutLine = null;
                        if (hasCallout) {
                            calloutLine = document.createElementNS(svgNS, 'line');
                            calloutLine.setAttribute('x1', loc.x);
                            calloutLine.setAttribute('y1', loc.y);
                            calloutLine.setAttribute('x2', px);
                            calloutLine.setAttribute('y2', py);
                            calloutLine.setAttribute('stroke', '#B11116');
                            calloutLine.setAttribute('stroke-width', '1.15');
                            calloutLine.setAttribute('stroke-dasharray', '2.5 2');
                            calloutLine.setAttribute('opacity', '0.65');
                            calloutLine.style.pointerEvents = 'none';
                            dotsLayer.appendChild(calloutLine);

                            const anchorDot = document.createElementNS(svgNS, 'circle');
                            anchorDot.setAttribute('cx', loc.x);
                            anchorDot.setAttribute('cy', loc.y);
                            anchorDot.setAttribute('r', '2.8');
                            anchorDot.setAttribute('fill', '#B11116');
                            anchorDot.setAttribute('stroke', '#ffffff');
                            anchorDot.setAttribute('stroke-width', '1');
                            anchorDot.style.pointerEvents = 'none';
                            dotsLayer.appendChild(anchorDot);
                        }

                        const g = document.createElementNS(svgNS, 'g');
                        g.setAttribute('class', 'outline-none select-none');
                        g.style.outline = 'none';

                        const pulse = document.createElementNS(svgNS, 'circle');
                        pulse.setAttribute('cx', px);
                        pulse.setAttribute('cy', py);
                        pulse.setAttribute('r', (6 * pinScale).toFixed(2));
                        pulse.setAttribute('fill', '#B11116');
                        pulse.setAttribute('opacity', '0.28');
                        pulse.setAttribute('class', 'map-dot-pulse');
                        pulse.style.pointerEvents = 'none';
                        pulse.style.animationDelay = `${((idx % 6) * 0.32).toFixed(2)}s`;
                        g.appendChild(pulse);

                        const capImg = document.createElementNS(svgNS, 'image');
                        capImg.setAttribute('href', sosroCapSvgUrl);
                        capImg.setAttributeNS('http://www.w3.org/1999/xlink', 'xlink:href',
                            sosroCapSvgUrl);
                        capImg.setAttribute('x', (px - baseW / 2).toFixed(2));
                        capImg.setAttribute('y', (py - baseH / 2).toFixed(2));
                        capImg.setAttribute('width', baseW.toFixed(2));
                        capImg.setAttribute('height', baseH.toFixed(2));
                        capImg.setAttribute('filter', 'url(#capShadow)');
                        capImg.style.pointerEvents = 'none';
                        g.appendChild(capImg);

                        // Area hover/klik bulat dengan target sentuh lebih luas di perangkat mobile
                        const hitArea = document.createElementNS(svgNS, 'circle');
                        hitArea.setAttribute('cx', px);
                        hitArea.setAttribute('cy', py);
                        hitArea.setAttribute('r', ((isCoarseMapPointer ? 16 : 9.5) * pinScale).toFixed(2));
                        hitArea.setAttribute('fill', 'transparent');
                        hitArea.style.cursor = 'pointer';
                        g.appendChild(hitArea);

                        const highlightPin = () => {
                            activeMapId = loc.id;
                            dotsLayer.appendChild(g);
                            if (calloutLine) {
                                calloutLine.setAttribute('opacity', '1');
                            }
                            updateActiveCard(loc);
                        };

                        const resetPin = () => {
                            if (calloutLine) {
                                calloutLine.setAttribute('opacity', '0.65');
                            }
                            hideActiveCard();
                        };

                        hitArea.addEventListener('click', (e) => {
                            e.stopPropagation();
                            highlightPin();
                        });
                        if (!isCoarseMapPointer) {
                            hitArea.addEventListener('mouseenter', highlightPin);
                            hitArea.addEventListener('mouseleave', resetPin);
                        }

                        dotsLayer.appendChild(g);
                    });

                    if (mobileChipsEl) {
                        mobileChipsEl.innerHTML = '';
                        visible.forEach((loc) => {
                            const chip = document.createElement('button');
                            chip.type = 'button';
                            chip.dataset.mobileChip = loc.id;
                            chip.textContent = loc.name;
                            chip.addEventListener('click', () => {
                                activeMapId = loc.id;
                                updateActiveCard(loc);
                            });
                            mobileChipsEl.appendChild(chip);
                        });
                        syncMobileChipsHighlight();
                    }
                };

                activeCloseBtn?.addEventListener('click', () => hideActiveCard());
                mapSvgEl?.addEventListener('click', (e) => {
                    if (!dotsLayer.contains(e.target)) {
                        hideActiveCard();
                    }
                });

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
                                        <span class="text-[11px] text-slate-400 shrink-0">${loc.region.replace('Wilayah ', '')}</span>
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
                const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)')
                    .matches;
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
                                out += progress >= lockThreshold ?
                                    targetStr[i] :
                                    Math.floor(Math.random() * 10);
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
                    }, {
                        threshold: 0.25
                    });
                    observer.observe(mtCounterBanner);
                } else {
                    scrambleCounters.forEach((el) => runScrambleCounter(el));
                }
            }
        });
    </script>
@endsection
