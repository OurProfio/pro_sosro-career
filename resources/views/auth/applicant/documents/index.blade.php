@extends('auth.applicant.layouts.index')

@section('title', 'Kelengkapan Berkas Calon Karyawan')

@section('content')
    @php
        $totalCount = count($definitions);
        $optionalCount = $totalCount - $requiredCount;
        $uploadedOptionalCount = collect($definitions)
            ->filter(fn (array $def, string $type): bool => ! $def['required'] && $uploadedDocuments->has($type))
            ->count();

        $isBankFilled = filled(old('bank_account', $applicant->bank_account));
        $totalRequiredTargets = $requiredCount + 1;
        $completedRequiredTargets = $uploadedRequiredCount + ($isBankFilled ? 1 : 0);
        $progressPercent = $totalRequiredTargets > 0 ? (int) round(($completedRequiredTargets / $totalRequiredTargets) * 100) : 0;
        $isAllRequiredComplete = $completedRequiredTargets >= $totalRequiredTargets;

        $identitasKeys = ['ktp', 'sim', 'npwp'];
        $keluargaKeys = ['kk', 'akta_kelahiran', 'pas_foto'];
        $pendidikanBcaKeys = ['buku_tabungan_bca', 'ijazah', 'transkrip_nilai'];
        $opsionalKeys = ['bpjs_kesehatan', 'bpjs_ketenagakerjaan', 'buku_nikah', 'paklaring'];

        $countUploadedIn = fn (array $keys): int => collect($keys)->filter(fn (string $k): bool => $uploadedDocuments->has($k))->count();

        $identitasDone = $countUploadedIn($identitasKeys);
        $keluargaDone = $countUploadedIn($keluargaKeys);
        $pendidikanDone = $countUploadedIn($pendidikanBcaKeys) + ($isBankFilled ? 1 : 0);
        $opsionalDone = $countUploadedIn($opsionalKeys);

        $hasOptionalErrors = collect($opsionalKeys)->contains(fn (string $k): bool => $errors->has('documents.' . $k));

        $chunks = [
            [
                'id' => 'imk-chunk-identitas',
                'key' => 'identitas',
                'title' => 'Grup 1 — Identitas & Legalitas',
                'subtitle' => 'Seret file langsung ke baris dokumen atau klik tombol Unggah.',
                'badge' => '3 Wajib',
                'is_optional' => false,
                'keys' => $identitasKeys,
            ],
            [
                'id' => 'imk-chunk-keluarga',
                'key' => 'keluarga',
                'title' => 'Grup 2 — Dokumen Keluarga & Pas Foto',
                'subtitle' => 'Perhatikan ketentuan foto batik berlatar polos pada slot Pas Foto.',
                'badge' => '3 Wajib',
                'is_optional' => false,
                'keys' => $keluargaKeys,
            ],
            [
                'id' => 'imk-chunk-pendidikan',
                'key' => 'pendidikan',
                'title' => 'Grup 3 — Rekening Payroll BCA & Pendidikan',
                'subtitle' => 'Nomor rekening BCA disatukan berdekatan dengan unggah bukti tabungan BCA.',
                'badge' => 'Rekening + 3 Wajib',
                'is_optional' => false,
                'keys' => $pendidikanBcaKeys,
            ],
            [
                'id' => 'imk-chunk-opsional',
                'key' => 'opsional',
                'title' => 'Grup 4 — Dokumen Tambahan / Opsional',
                'subtitle' => 'Klik untuk membuka jika memiliki BPJS Kesehatan, BPJS TK, Buku Nikah, atau Paklaring.',
                'badge' => '4 Opsional (Tidak Wajib)',
                'is_optional' => true,
                'keys' => $opsionalKeys,
            ],
        ];
    @endphp

    <div class="py-8 md:py-10 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto font-figtree space-y-6">
        <header class="relative overflow-hidden bg-white rounded-2xl border border-slate-200 shadow-xs">
            <div class="h-1.5 w-full bg-gradient-to-r from-[#B11116] via-[#dc2626] to-[#B11116]"></div>
            <div class="p-5 sm:p-7 space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#B11116] bg-red-50 border border-red-100 px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#B11116]"></span>
                                <span>Tahap Pengumpulan Berkas Calon Karyawan</span>
                            </span>

                            @if ($canUpload && $activeApplication)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold {{ $activeApplication->status === 'accepted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    {{ $activeApplication->status === 'accepted' ? 'Diterima (Terkunci)' : 'Tahap: Lengkapi Dokumen' }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Kelengkapan <span class="text-[#B11116]">Dokumen &amp; Rekening BCA</span>
                        </h1>

                        @if ($canUpload && $activeApplication)
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                <span class="font-bold text-slate-900">{{ $activeApplication->job?->title ?? 'Lamaran Aktif' }}</span>
                                <span class="text-slate-300">•</span>
                                <span class="font-medium">{{ $activeApplication->job?->office?->name ?? $activeApplication->job?->location ?? '-' }}</span>
                            </div>
                        @else
                            <p class="text-slate-500 text-sm">
                                Pastikan seluruh hasil scan atau foto dokumen asli terbaca dengan jelas sebelum disimpan.
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <a href="{{ route('applications.index') }}"
                            class="px-4 py-2.5 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl transition inline-flex items-center gap-2 shadow-2xs">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            <span>Riwayat Lamaran</span>
                        </a>
                        <a href="{{ route('applicant.dashboard') }}"
                            class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </div>
                </div>

                @if ($canUpload)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Kesiapan Kelengkapan Berkas</p>
                                <p id="imkDocOverallText" class="text-base font-extrabold text-slate-900 mt-0.5 tabular-nums">
                                    {{ $completedRequiredTargets }} dari {{ $totalRequiredTargets }} syarat wajib selesai
                                </p>
                            </div>
                            <span id="imkDocPercentBadge"
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold {{ $isAllRequiredComplete ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-[#B11116] border-red-200' }} border tabular-nums self-start sm:self-auto">
                                {{ $progressPercent }}% Wajib Lengkap
                            </span>
                        </div>

                        <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                            <div id="imkDocProgressBar"
                                class="h-full {{ $isAllRequiredComplete ? 'bg-emerald-600' : 'bg-[#B11116]' }} transition-all duration-300 rounded-full"
                                style="width: {{ $progressPercent }}%"></div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                            <a href="#imk-chunk-identitas"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-700 truncate">1. Identitas</span>
                                <span id="imkPillIdentitas"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $identitasDone >= 3 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} tabular-nums shrink-0">
                                    {{ $identitasDone }}/3
                                </span>
                            </a>
                            <a href="#imk-chunk-keluarga"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-700 truncate">2. Keluarga &amp; Foto</span>
                                <span id="imkPillKeluarga"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $keluargaDone >= 3 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} tabular-nums shrink-0">
                                    {{ $keluargaDone }}/3
                                </span>
                            </a>
                            <a href="#imk-chunk-pendidikan"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-700 truncate">3. Pendidikan &amp; BCA</span>
                                <span id="imkPillPendidikan"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $pendidikanDone >= 4 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} tabular-nums shrink-0">
                                    {{ $pendidikanDone }}/4
                                </span>
                            </a>
                            <a href="#imk-chunk-opsional"
                                class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-700 truncate">4. Opsional</span>
                                <span id="imkPillOpsional"
                                    class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $opsionalDone > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }} tabular-nums shrink-0">
                                    {{ $opsionalDone }}/{{ $optionalCount }}
                                </span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </header>

        @if (! $canUpload)
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-10 max-w-3xl mx-auto">
                <div class="text-center max-w-xl mx-auto">
                    <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-4 shadow-2xs">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">
                        Tahap Pengumpulan Dokumen Belum Dibuka
                    </h2>
                    <p class="text-slate-600 text-sm mt-2 leading-relaxed">
                        Halaman unggah berkas dan informasi rekening BCA akan terbuka secara otomatis setelah lamaran Anda dinyatakan lolos ke tahap
                        <strong class="text-slate-900">Lengkapi Dokumen</strong> oleh tim HC – Recruitment.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-extrabold shrink-0">
                            1
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-emerald-900">Biodata Pelamar</p>
                            <p class="text-[11px] text-emerald-700">Lengkapi profil &amp; lamar posisi</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500 text-white flex items-center justify-center text-xs font-extrabold shrink-0">
                            2
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-amber-900">Seleksi &amp; MCU</p>
                            <p class="text-[11px] text-amber-700">Evaluasi oleh tim HC &amp; User</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-300 text-slate-700 flex items-center justify-center text-xs font-extrabold shrink-0">
                            3
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800">Lengkapi Dokumen</p>
                            <p class="text-[11px] text-slate-500">Unggah 13 berkas &amp; rekening BCA</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('applications.index') }}"
                        class="px-5 py-2.5 bg-[#B11116] hover:bg-red-800 text-white font-bold text-xs rounded-xl shadow-xs transition inline-flex items-center gap-2">
                        <span>Pantau Status Lamaran</span>
                    </a>
                    <a href="{{ route('biodata.index') }}"
                        class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition inline-flex items-center gap-2">
                        <span>Lihat Biodata Saya</span>
                    </a>
                </div>
            </section>
        @else
            <form id="documentsUploadForm" action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                @foreach ($chunks as $chunk)
                    @if ($chunk['is_optional'])
                        <details id="{{ $chunk['id'] }}"
                            @if ($uploadedOptionalCount > 0 || $hasOptionalErrors) open @endif
                            class="group rounded-2xl border border-slate-200 overflow-hidden bg-white shadow-xs scroll-mt-6">
                            <summary class="px-5 py-4 bg-slate-50 hover:bg-slate-100/70 flex items-center justify-between gap-3 cursor-pointer list-none transition [&::-webkit-details-marker]:hidden">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $chunk['title'] }}</h2>
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200 text-slate-700">{{ $chunk['badge'] }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $chunk['subtitle'] }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 shrink-0">
                                    <span class="group-open:hidden">Buka</span>
                                    <span class="hidden group-open:inline">Tutup</span>
                                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </summary>
                            <div class="divide-y divide-slate-100 border-t border-slate-200">
                    @else
                        <section id="{{ $chunk['id'] }}" class="rounded-2xl border border-slate-200 overflow-hidden bg-white shadow-xs scroll-mt-6">
                            <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">{{ $chunk['title'] }}</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $chunk['subtitle'] }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#B11116] border border-red-200 shrink-0">{{ $chunk['badge'] }}</span>
                            </div>

                            @if ($chunk['id'] === 'imk-chunk-pendidikan')
                                <div id="rekening-bca" class="p-4 sm:px-5 bg-blue-50/40 border-b border-slate-200 scroll-mt-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <label for="bank_code_display" class="text-xs font-bold text-slate-700">Kode Bank</label>
                                                <span class="text-[11px] font-semibold text-slate-500">Terkunci</span>
                                            </div>
                                            <input id="bank_code_display" type="text" value="BCA" readonly
                                                class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-700 font-bold text-sm cursor-not-allowed">
                                            <p class="text-xs text-slate-500">Payroll khusus Bank Central Asia.</p>
                                        </div>

                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between">
                                                <label for="bank_account" class="text-xs font-bold text-slate-700">
                                                    Nomor Rekening BCA <span class="text-[#B11116]">*</span>
                                                </label>
                                                <span id="imk_bank_counter" class="text-xs font-semibold tabular-nums text-slate-500">
                                                    {{ strlen((string) old('bank_account', $applicant->bank_account)) }} / 8–20 digit
                                                </span>
                                            </div>
                                            <input id="bank_account" name="bank_account" type="text" inputmode="numeric" maxlength="20"
                                                value="{{ old('bank_account', $applicant->bank_account) }}"
                                                placeholder="Ketik 8–20 digit no. rekening..."
                                                aria-describedby="imk_bank_msg"
                                                @disabled(! $canModify)
                                                class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('bank_account') ? 'border-red-500 ring-2 ring-red-100' : 'border-slate-300' }} bg-white text-slate-900 text-sm font-semibold focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none transition disabled:bg-slate-100">
                                            @if ($errors->has('bank_account'))
                                                <x-input-error :messages="$errors->get('bank_account')" />
                                            @else
                                                <p id="imk_bank_msg" class="text-xs text-slate-500 flex items-center gap-1.5">
                                                    Angka sesuai buku tabungan atau m-Banking BCA.
                                                </p>
                                            @endif
                                        </div>

                                        <div class="space-y-1">
                                            <label for="account_name" class="text-xs font-bold text-slate-700 block">
                                                Nama Pemilik Rekening BCA
                                            </label>
                                            <input id="account_name" name="account_name" type="text"
                                                value="{{ old('account_name', $applicant->account_name ?: $applicant->name) }}"
                                                placeholder="Sesuai buku tabungan / m-Banking BCA"
                                                @disabled(! $canModify)
                                                class="w-full px-3.5 py-2 rounded-xl border {{ $errors->has('account_name') ? 'border-red-500 ring-2 ring-red-100' : 'border-slate-300' }} bg-white text-slate-900 text-sm font-semibold focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none transition disabled:bg-slate-100">
                                            @if ($errors->has('account_name'))
                                                <x-input-error :messages="$errors->get('account_name')" />
                                            @else
                                                <p class="text-xs text-slate-500">Kosongkan untuk otomatis mengikuti nama lengkap Anda.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="divide-y divide-slate-100">
                    @endif

                    @foreach ($chunk['keys'] as $type)
                        @php
                            $def = $definitions[$type];
                            $uploadedDoc = $uploadedDocuments->get($type);
                            $formatText = strtoupper(implode('/', $def['mimes']));
                            $isHighlight = in_array($type, ['buku_tabungan_bca', 'pas_foto'], true);
                            $hasServerError = $errors->has('documents.' . $type);
                        @endphp
                        <div id="card-{{ $type }}"
                            class="imk-doc-row p-4 sm:px-5 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3 scroll-mt-6 {{ $hasServerError ? 'bg-red-50/40' : ($uploadedDoc ? 'bg-emerald-50/35' : '') }}"
                            data-imk-doc="{{ $type }}"
                            data-label="{{ $def['label'] }}"
                            data-required="{{ $def['required'] ? '1' : '0' }}"
                            data-chunk="{{ $chunk['key'] }}"
                            data-mimes="{{ implode(',', $def['mimes']) }}"
                            data-server-uploaded="{{ $uploadedDoc ? '1' : '0' }}"
                            data-server-name="{{ $uploadedDoc?->original_name ?? '' }}"
                            data-server-size="{{ $uploadedDoc?->formatted_size ?? '' }}"
                            data-server-updated="{{ $uploadedDoc?->updated_at?->diffForHumans() ?? '' }}">

                            <div class="flex items-start gap-3 min-w-0 flex-1">
                                <span data-row-status-icon
                                    class="mt-0.5 w-6 h-6 rounded-full flex items-center justify-center shrink-0 transition {{ $hasServerError ? 'border-2 border-red-500 bg-red-50 text-red-600' : ($uploadedDoc ? 'bg-emerald-600 text-white' : 'border-2 border-slate-300 bg-white text-slate-400') }}">
                                    @if ($hasServerError)
                                        <span class="text-xs font-extrabold">!</span>
                                    @elseif ($uploadedDoc)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @else
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900">
                                            {{ $def['label'] }}
                                            @if ($def['required'])
                                                <span class="text-[#B11116]">*</span>
                                            @endif
                                        </span>
                                        <span class="text-xs text-slate-500">{{ $formatText }} • Maks 5 MB</span>
                                        @if ($type === 'pas_foto')
                                            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">Batik &amp; Latar Polos</span>
                                        @elseif ($type === 'buku_tabungan_bca')
                                            <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">Bisa SS m-Banking BCA</span>
                                        @endif
                                    </div>

                                    @if ($hasServerError)
                                        <div data-row-feedback>
                                            <x-input-error :messages="$errors->get('documents.' . $type)" />
                                        </div>
                                    @elseif ($uploadedDoc)
                                        <p data-row-feedback class="text-xs text-emerald-700 font-semibold leading-snug">
                                            ✓ {{ $uploadedDoc->original_name }} ({{ $uploadedDoc->formatted_size }}) • {{ $uploadedDoc->updated_at?->diffForHumans() }}
                                        </p>
                                    @else
                                        <p data-row-feedback class="hidden text-xs leading-snug"></p>
                                    @endif

                                    <p class="text-xs {{ $isHighlight ? 'text-amber-800 font-medium' : 'text-slate-500' }} leading-snug">
                                        {{ $def['note'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0 pl-9 sm:pl-0">
                                <div class="flex flex-wrap items-center gap-2" data-row-actions>
                                    @if ($uploadedDoc)
                                        <a href="{{ route('documents.show', $uploadedDoc) }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition shadow-2xs">
                                            Lihat
                                        </a>
                                        @if ($canModify)
                                            <label for="doc_{{ $type }}"
                                                class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                                Ganti
                                            </label>
                                            <button type="button"
                                                data-delete-url="{{ route('documents.destroy', $uploadedDoc) }}" data-doc-label="{{ $def['label'] }}" onclick="bukaModalHapusDokumen(this.dataset.deleteUrl, this.dataset.docLabel)"
                                                class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-[#B11116] border border-red-100 text-xs font-bold cursor-pointer transition">
                                                Hapus
                                            </button>
                                        @endif
                                    @elseif ($canModify)
                                        <label for="doc_{{ $type }}"
                                            class="inline-flex items-center min-h-[40px] px-4 py-2 sm:py-1.5 rounded-xl {{ $def['required'] ? 'bg-[#B11116] hover:bg-red-800' : 'bg-slate-700 hover:bg-slate-900' }} text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                            Unggah
                                        </label>
                                    @endif
                                </div>

                                @if ($canModify)
                                    <div class="hidden flex-wrap items-center gap-2" data-queued-actions>
                                        <button type="button" data-action-preview="{{ $type }}"
                                            class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-white border border-amber-200 hover:bg-amber-50 text-amber-900 text-xs font-bold cursor-pointer transition shadow-2xs">
                                            Pratinjau
                                        </button>
                                        <label for="doc_{{ $type }}"
                                            class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                            Ganti
                                        </label>
                                        <button type="button" data-action-cancel="{{ $type }}"
                                            class="inline-flex items-center min-h-[40px] px-3.5 py-2 sm:py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-[#B11116] border border-red-100 text-xs font-bold cursor-pointer transition">
                                            Batal
                                        </button>
                                    </div>

                                    <input type="file" id="doc_{{ $type }}" name="documents[{{ $type }}]"
                                        accept="{{ $def['accept'] }}"
                                        data-doc-input="{{ $type }}"
                                        class="sr-only">
                                @endif
                            </div>
                        </div>
                    @endforeach

                    @if ($chunk['is_optional'])
                            </div>
                        </details>
                    @else
                            </div>
                        </section>
                    @endif
                @endforeach

                @if ($canModify)
                    <div class="bg-white/95 backdrop-blur-md rounded-2xl border border-slate-200 shadow-lg p-3 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-4 sticky bottom-3 sm:bottom-4 z-20">
                        <div class="space-y-0.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <p id="imkDocSubmitSummary" class="text-xs font-bold {{ $isAllRequiredComplete ? 'text-emerald-700' : 'text-slate-800' }}">
                                    @if ($isAllRequiredComplete)
                                        Semua syarat wajib lengkap — Siap Simpan.
                                    @else
                                        Masih kurang {{ $totalRequiredTargets - $completedRequiredTargets }} syarat wajib ({{ $requiredCount - $uploadedRequiredCount }} dokumen{{ $isBankFilled ? '' : ' + Rekening BCA' }}).
                                    @endif
                                </p>
                                <span id="queuedFilesBadge" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                                    0 berkas baru dipilih
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Berkas yang sudah terunggah sebelumnya tidak akan hilang jika tidak Anda pilih ulang.
                            </p>
                        </div>
                        <button type="submit" id="btnSubmitDocuments"
                            class="px-6 py-3 rounded-xl bg-[#B11116] hover:bg-red-800 text-white font-bold text-xs shadow-md transition inline-flex items-center justify-center gap-2 cursor-pointer active:scale-95 shrink-0 disabled:opacity-70 disabled:cursor-wait">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span id="btnSubmitDocumentsLabel">Simpan Dokumen &amp; Rekening</span>
                        </button>
                    </div>
                @endif
            </form>

            @if ($canModify)
                <form id="deleteDocumentForm" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>

                <div id="modalHapusDokumen"
                    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-all"
                    role="dialog" aria-modal="true" aria-labelledby="modalHapusTitle">
                    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                        <div class="p-6 text-center">
                            <div class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center text-[#B11116] mx-auto mb-4 shadow-2xs">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 id="modalHapusTitle" class="text-base font-bold text-slate-900">
                                Hapus Berkas Dokumen?
                            </h3>
                            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                Apakah Anda yakin ingin menghapus berkas <span id="modalHapusDocLabel" class="font-bold text-slate-800"></span> yang sudah diunggah?
                            </p>
                        </div>
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                            <button type="button" onclick="tutupModalHapusDokumen()"
                                class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-bold text-xs transition cursor-pointer">
                                Batal
                            </button>
                            <button type="button" id="btnConfirmHapusDokumen"
                                class="px-5 py-2 rounded-xl bg-[#B11116] hover:bg-red-800 text-white font-bold text-xs shadow-2xs transition cursor-pointer">
                                Ya, Hapus Berkas
                            </button>
                        </div>
                    </div>
                </div>

                <div id="imkDocPreviewModal"
                    class="fixed inset-0 z-[110] hidden items-center justify-center p-4 bg-slate-900/65 backdrop-blur-xs"
                    role="dialog" aria-modal="true" aria-labelledby="imkPreviewModalTitle">
                    <div class="bg-white w-full max-w-lg max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200">
                        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pratinjau Berkas Terpilih</p>
                                <h3 id="imkPreviewModalTitle" class="text-sm font-bold text-slate-900 truncate"></h3>
                            </div>
                            <button type="button" id="imkPreviewCloseBtn" aria-label="Tutup Pratinjau"
                                class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-base flex items-center justify-center cursor-pointer transition shrink-0">
                                &times;
                            </button>
                        </div>
                        <div id="imkPreviewBody" class="p-6 bg-slate-50 flex flex-col items-center justify-center text-center min-h-[220px]"></div>
                    </div>
                </div>

                <div id="imkUndoToast"
                    class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:max-w-md z-[120] hidden items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-slate-900 text-white shadow-2xl border border-slate-700 text-xs">
                    <span id="imkUndoToastText" class="font-medium break-words min-w-0"></span>
                    <button type="button" id="imkUndoToastBtn"
                        class="min-h-[36px] px-3.5 py-1.5 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold cursor-pointer transition shrink-0">
                        Urungkan
                    </button>
                </div>

                <script>
                    let pendingDeleteDocUrl = null;

                    function bukaModalHapusDokumen(actionUrl, label) {
                        pendingDeleteDocUrl = actionUrl;
                        const labelEl = document.getElementById('modalHapusDocLabel');
                        const modal = document.getElementById('modalHapusDokumen');
                        if (labelEl) {
                            labelEl.textContent = label;
                        }
                        if (modal) {
                            modal.classList.remove('hidden');
                            modal.classList.add('flex');
                        }
                    }

                    function tutupModalHapusDokumen() {
                        const modal = document.getElementById('modalHapusDokumen');
                        if (modal) {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        }
                        pendingDeleteDocUrl = null;
                    }

                    document.addEventListener('DOMContentLoaded', function() {
                        const deleteModal = document.getElementById('modalHapusDokumen');
                        const deleteForm = document.getElementById('deleteDocumentForm');
                        const confirmDeleteBtn = document.getElementById('btnConfirmHapusDokumen');

                        if (confirmDeleteBtn && deleteForm) {
                            confirmDeleteBtn.addEventListener('click', function() {
                                if (!pendingDeleteDocUrl) return;
                                deleteForm.action = pendingDeleteDocUrl;
                                deleteForm.submit();
                            });
                        }

                        deleteModal?.addEventListener('click', function(e) {
                            if (e.target === deleteModal) {
                                tutupModalHapusDokumen();
                            }
                        });

                        const iconCheck = '<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                        const iconError = '<svg class="w-3.5 h-3.5 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>';

                        const bankInput = document.getElementById('bank_account');
                        const bankCounter = document.getElementById('imk_bank_counter');
                        const bankMsg = document.getElementById('imk_bank_msg');
                        let bankTouched = false;

                        function isBankValid() {
                            const len = bankInput ? bankInput.value.replace(/[^0-9]/g, '').length : 0;
                            return len >= 8 && len <= 20;
                        }

                        function updateBankUi(showErrorOnIncomplete) {
                            if (!bankInput) return;
                            bankInput.value = bankInput.value.replace(/[^0-9]/g, '');
                            const len = bankInput.value.length;

                            if (bankCounter) {
                                bankCounter.textContent = `${len} / 8–20 digit`;
                            }

                            bankInput.classList.remove('border-slate-300', 'border-emerald-500', 'border-red-500', 'ring-2', 'ring-red-100');

                            if (len >= 8 && len <= 20) {
                                bankInput.classList.add('border-emerald-500');
                                if (bankCounter) bankCounter.className = 'text-xs font-semibold tabular-nums text-emerald-700';
                                if (bankMsg) {
                                    bankMsg.className = 'text-xs text-emerald-700 font-medium flex items-center gap-1.5';
                                    bankMsg.innerHTML = `${iconCheck}<span>Nomor rekening BCA valid (${len} digit).</span>`;
                                }
                            } else if (showErrorOnIncomplete && len > 0) {
                                bankInput.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                                if (bankCounter) bankCounter.className = 'text-xs font-semibold tabular-nums text-red-600';
                                if (bankMsg) {
                                    bankMsg.className = 'text-xs text-red-600 font-medium flex items-center gap-1.5';
                                    bankMsg.innerHTML = `${iconError}<span>Minimal 8 digit angka untuk rekening BCA (kurang ${8 - len} digit).</span>`;
                                }
                            } else {
                                bankInput.classList.add('border-slate-300');
                                if (bankCounter) bankCounter.className = 'text-xs font-semibold tabular-nums text-slate-500';
                                if (bankMsg) {
                                    bankMsg.className = 'text-xs text-slate-500 flex items-center gap-1.5';
                                    bankMsg.textContent = len === 0
                                        ? 'Angka sesuai buku tabungan atau m-Banking BCA.'
                                        : `Sedang mengetik — butuh minimal ${8 - len} digit lagi.`;
                                }
                            }

                            refreshOverallProgress();
                        }

                        bankInput?.addEventListener('input', () => updateBankUi(bankTouched));
                        bankInput?.addEventListener('blur', () => {
                            if (bankInput.value.length > 0 && !isBankValid()) {
                                bankTouched = true;
                                updateBankUi(true);
                            }
                        });

                        const docRows = document.querySelectorAll('.imk-doc-row');
                        const queuedBadge = document.getElementById('queuedFilesBadge');
                        const submitBtn = document.getElementById('btnSubmitDocuments');
                        const submitLabel = document.getElementById('btnSubmitDocumentsLabel');
                        const uploadForm = document.getElementById('documentsUploadForm');
                        const previewModal = document.getElementById('imkDocPreviewModal');
                        const previewTitle = document.getElementById('imkPreviewModalTitle');
                        const previewBody = document.getElementById('imkPreviewBody');
                        const previewClose = document.getElementById('imkPreviewCloseBtn');
                        const undoToast = document.getElementById('imkUndoToast');
                        const undoText = document.getElementById('imkUndoToastText');
                        const undoBtn = document.getElementById('imkUndoToastBtn');

                        const localQueue = {};
                        let lastCancelled = null;
                        let undoTimer = null;

                        function formatBytes(bytes) {
                            if (bytes >= 1048576) return (bytes / 1048576).toFixed(2).replace('.', ',') + ' MB';
                            if (bytes >= 1024) return (bytes / 1024).toFixed(1).replace('.', ',') + ' KB';
                            return bytes + ' B';
                        }

                        function renderRowState(row, clientError) {
                            const key = row.dataset.imkDoc;
                            const isServerUploaded = row.dataset.serverUploaded === '1';
                            const serverName = row.dataset.serverName;
                            const serverSize = row.dataset.serverSize;
                            const serverUpdated = row.dataset.serverUpdated;
                            const queued = localQueue[key];

                            const iconBox = row.querySelector('[data-row-status-icon]');
                            const feedbackEl = row.querySelector('[data-row-feedback]');
                            const serverActions = row.querySelector('[data-row-actions]');
                            const queuedActions = row.querySelector('[data-queued-actions]');

                            row.classList.remove('bg-emerald-50/35', 'bg-amber-50/40', 'bg-red-50/40');

                            if (clientError) {
                                row.classList.add('bg-red-50/40');
                                iconBox.className = 'mt-0.5 w-6 h-6 rounded-full border-2 border-red-500 bg-red-50 text-red-600 flex items-center justify-center shrink-0 transition';
                                iconBox.innerHTML = '<span class="text-xs font-extrabold">!</span>';
                                if (feedbackEl) {
                                    feedbackEl.className = 'text-xs text-red-600 font-medium leading-snug';
                                    feedbackEl.setAttribute('role', 'alert');
                                    feedbackEl.textContent = clientError;
                                }
                                serverActions?.classList.remove('hidden');
                                serverActions?.classList.add('flex');
                                queuedActions?.classList.add('hidden');
                                queuedActions?.classList.remove('flex');
                                return;
                            }

                            if (queued) {
                                row.classList.add('bg-amber-50/40');
                                iconBox.className = 'mt-0.5 w-6 h-6 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0 transition';
                                iconBox.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                                if (feedbackEl) {
                                    feedbackEl.removeAttribute('role');
                                    feedbackEl.className = 'text-xs text-amber-800 font-semibold leading-snug';
                                    feedbackEl.textContent = `Siap diunggah: ${queued.name} (${queued.sizeText})`;
                                }
                                serverActions?.classList.add('hidden');
                                serverActions?.classList.remove('flex');
                                queuedActions?.classList.remove('hidden');
                                queuedActions?.classList.add('flex');
                                return;
                            }

                            queuedActions?.classList.add('hidden');
                            queuedActions?.classList.remove('flex');
                            serverActions?.classList.remove('hidden');
                            serverActions?.classList.add('flex');

                            if (isServerUploaded) {
                                row.classList.add('bg-emerald-50/35');
                                iconBox.className = 'mt-0.5 w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 transition';
                                iconBox.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                                if (feedbackEl) {
                                    feedbackEl.removeAttribute('role');
                                    feedbackEl.className = 'text-xs text-emerald-700 font-semibold leading-snug';
                                    feedbackEl.textContent = `✓ ${serverName} (${serverSize})${serverUpdated ? ' • ' + serverUpdated : ''}`;
                                }
                            } else {
                                iconBox.className = 'mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition';
                                iconBox.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>';
                                if (feedbackEl) {
                                    feedbackEl.removeAttribute('role');
                                    feedbackEl.className = 'hidden text-xs leading-snug';
                                    feedbackEl.textContent = '';
                                }
                            }
                        }

                        function refreshOverallProgress() {
                            const counts = { identitas: 0, keluarga: 0, pendidikan: 0, opsional: 0 };
                            let reqDone = 0;
                            let queuedCount = 0;

                            docRows.forEach((row) => {
                                const key = row.dataset.imkDoc;
                                const chunk = row.dataset.chunk;
                                const hasQueued = Boolean(localQueue[key]);
                                const hasServer = row.dataset.serverUploaded === '1';

                                if (hasQueued) queuedCount++;
                                if (hasServer || hasQueued) {
                                    counts[chunk]++;
                                    if (row.dataset.required === '1') {
                                        reqDone++;
                                    }
                                }
                            });

                            const bankOk = isBankValid();
                            const totalTargets = {{ $totalRequiredTargets }};
                            const totalReqCount = {{ $requiredCount }};
                            const pendidikanDone = counts.pendidikan + (bankOk ? 1 : 0);
                            const totalDone = reqDone + (bankOk ? 1 : 0);
                            const pct = totalTargets > 0 ? Math.round((totalDone / totalTargets) * 100) : 0;

                            const overallEl = document.getElementById('imkDocOverallText');
                            const pctBadge = document.getElementById('imkDocPercentBadge');
                            const barEl = document.getElementById('imkDocProgressBar');
                            const summaryEl = document.getElementById('imkDocSubmitSummary');

                            if (overallEl) overallEl.textContent = `${totalDone} dari ${totalTargets} syarat wajib selesai`;
                            if (pctBadge) {
                                pctBadge.textContent = `${pct}% Wajib Lengkap`;
                                pctBadge.className = totalDone >= totalTargets
                                    ? 'inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums self-start sm:self-auto'
                                    : 'inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 text-[#B11116] border border-red-200 tabular-nums self-start sm:self-auto';
                            }
                            if (barEl) {
                                barEl.style.width = `${pct}%`;
                                barEl.className = `h-full transition-all duration-300 rounded-full ${totalDone >= totalTargets ? 'bg-emerald-600' : 'bg-[#B11116]'}`;
                            }

                            const updatePill = (id, val, max, highlightZero = false) => {
                                const el = document.getElementById(id);
                                if (!el) return;
                                el.textContent = `${val}/${max}`;
                                el.className = (val >= max || (highlightZero && val > 0))
                                    ? 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 tabular-nums shrink-0'
                                    : 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0';
                            };

                            updatePill('imkPillIdentitas', counts.identitas, 3);
                            updatePill('imkPillKeluarga', counts.keluarga, 3);
                            updatePill('imkPillPendidikan', pendidikanDone, 4);
                            updatePill('imkPillOpsional', counts.opsional, {{ $optionalCount }}, true);

                            if (queuedBadge) {
                                queuedBadge.textContent = queuedCount > 0
                                    ? `${queuedCount} berkas baru siap disimpan`
                                    : '0 berkas baru dipilih';
                                queuedBadge.className = queuedCount > 0
                                    ? 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900'
                                    : 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600';
                            }

                            if (summaryEl) {
                                if (totalDone >= totalTargets) {
                                    summaryEl.textContent = 'Semua syarat wajib lengkap — Siap Simpan.';
                                    summaryEl.className = 'text-xs font-bold text-emerald-700';
                                } else {
                                    summaryEl.textContent = `Masih kurang ${totalTargets - totalDone} syarat wajib (${totalReqCount - reqDone} dokumen${bankOk ? '' : ' + Rekening BCA'}).`;
                                    summaryEl.className = 'text-xs font-bold text-slate-800';
                                }
                            }
                        }

                        function assignFileToInput(row, file, fromInputChange = false) {
                            const key = row.dataset.imkDoc;
                            const input = document.getElementById(`doc_${key}`);
                            const allowed = (row.dataset.mimes || '').split(',').filter(Boolean);
                            const ext = (file.name.split('.').pop() || '').toLowerCase();

                            if (!allowed.includes(ext)) {
                                if (input) input.value = '';
                                delete localQueue[key];
                                renderRowState(row, `Format ".${ext || '?'}" ditolak. Gunakan ${allowed.map((x) => x.toUpperCase()).join('/')}.`);
                                refreshOverallProgress();
                                return;
                            }

                            if (file.size > 5 * 1024 * 1024) {
                                if (input) input.value = '';
                                delete localQueue[key];
                                renderRowState(row, `Ukuran ${formatBytes(file.size)} melebihi batas maksimal 5 MB.`);
                                refreshOverallProgress();
                                return;
                            }

                            if (!fromInputChange && input && typeof DataTransfer !== 'undefined') {
                                const dt = new DataTransfer();
                                dt.items.add(file);
                                input.files = dt.files;
                            }

                            const entry = {
                                file: file,
                                name: file.name,
                                sizeText: formatBytes(file.size),
                                isImage: file.type.startsWith('image/'),
                                dataUrl: null,
                            };

                            if (entry.isImage) {
                                const reader = new FileReader();
                                reader.onload = (evt) => {
                                    entry.dataUrl = evt.target.result;
                                };
                                reader.readAsDataURL(file);
                            }

                            localQueue[key] = entry;
                            renderRowState(row, null);
                            refreshOverallProgress();
                        }

                        function cancelQueuedFile(row) {
                            const key = row.dataset.imkDoc;
                            const previous = localQueue[key];
                            const input = document.getElementById(`doc_${key}`);
                            if (!previous) return;

                            delete localQueue[key];
                            if (input) input.value = '';
                            renderRowState(row, null);
                            refreshOverallProgress();

                            lastCancelled = { key, row, entry: previous };
                            if (undoToast && undoText) {
                                undoText.textContent = `Pilihan berkas ${row.dataset.label} dibatalkan.`;
                                undoToast.classList.remove('hidden');
                                undoToast.classList.add('flex');
                                clearTimeout(undoTimer);
                                undoTimer = setTimeout(() => {
                                    undoToast.classList.add('hidden');
                                    undoToast.classList.remove('flex');
                                    lastCancelled = null;
                                }, 5000);
                            }
                        }

                        function openPreviewModal(label, entry) {
                            if (!previewModal || !previewTitle || !previewBody) return;
                            previewTitle.textContent = `${label} — ${entry.name}`;
                            previewBody.textContent = '';

                            if (entry.isImage && entry.dataUrl) {
                                const img = document.createElement('img');
                                img.src = entry.dataUrl;
                                img.alt = label;
                                img.className = 'max-h-80 rounded-xl border border-slate-200 shadow-xs object-contain bg-white';
                                previewBody.appendChild(img);
                            } else {
                                const badge = document.createElement('div');
                                badge.className = 'w-16 h-16 rounded-2xl bg-red-50 border border-red-200 text-[#B11116] flex items-center justify-center font-extrabold text-sm mb-3';
                                badge.textContent = entry.isImage ? 'IMG' : 'PDF';

                                const nameEl = document.createElement('p');
                                nameEl.className = 'text-sm font-bold text-slate-900';
                                nameEl.textContent = entry.name;

                                const metaEl = document.createElement('p');
                                metaEl.className = 'text-xs text-slate-500 mt-1';
                                metaEl.textContent = `${entry.sizeText} • Klik "Simpan Dokumen & Rekening" untuk mengunggah`;

                                previewBody.append(badge, nameEl, metaEl);
                            }
                            previewModal.classList.remove('hidden');
                            previewModal.classList.add('flex');
                        }

                        function closePreviewModal() {
                            previewModal?.classList.add('hidden');
                            previewModal?.classList.remove('flex');
                        }

                        docRows.forEach((row) => {
                            const key = row.dataset.imkDoc;
                            const input = document.getElementById(`doc_${key}`);

                            input?.addEventListener('change', () => {
                                if (input.files && input.files[0]) {
                                    assignFileToInput(row, input.files[0], true);
                                }
                            });

                            row.querySelector(`[data-action-preview="${key}"]`)?.addEventListener('click', () => {
                                if (localQueue[key]) {
                                    openPreviewModal(row.dataset.label, localQueue[key]);
                                }
                            });

                            row.querySelector(`[data-action-cancel="${key}"]`)?.addEventListener('click', () => {
                                cancelQueuedFile(row);
                            });

                            row.addEventListener('dragover', (e) => {
                                e.preventDefault();
                                row.classList.add('ring-2', 'ring-[#B11116]/30', 'bg-red-50/40');
                            });

                            row.addEventListener('dragleave', () => {
                                row.classList.remove('ring-2', 'ring-[#B11116]/30', 'bg-red-50/40');
                            });

                            row.addEventListener('drop', (e) => {
                                e.preventDefault();
                                row.classList.remove('ring-2', 'ring-[#B11116]/30', 'bg-red-50/40');
                                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
                                    assignFileToInput(row, e.dataTransfer.files[0], false);
                                }
                            });
                        });

                        undoBtn?.addEventListener('click', () => {
                            if (!lastCancelled) return;
                            assignFileToInput(lastCancelled.row, lastCancelled.entry.file, false);
                            lastCancelled = null;
                            clearTimeout(undoTimer);
                            undoToast?.classList.add('hidden');
                            undoToast?.classList.remove('flex');
                        });

                        previewClose?.addEventListener('click', closePreviewModal);
                        previewModal?.addEventListener('click', (e) => {
                            if (e.target === previewModal) closePreviewModal();
                        });

                        document.addEventListener('keydown', (e) => {
                            if (e.key === 'Escape') {
                                if (deleteModal && !deleteModal.classList.contains('hidden')) {
                                    tutupModalHapusDokumen();
                                }
                                if (previewModal && !previewModal.classList.contains('hidden')) {
                                    closePreviewModal();
                                }
                            }
                        });

                        uploadForm?.addEventListener('submit', () => {
                            if (submitBtn) submitBtn.disabled = true;
                            if (submitLabel) submitLabel.textContent = 'Menyimpan Berkas...';
                        });

                        if (bankInput && bankInput.value.length > 0) {
                            updateBankUi(false);
                        }
                    });
                </script>
            @endif
        @endif
    </div>
@endsection
