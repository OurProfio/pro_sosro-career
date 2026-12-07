@extends('auth.applicant.layouts.index')

@section('title', 'Data Pengalaman Kerja Pelamar')

@section('content')
    <div class="py-8 md:py-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto font-figtree">
        <div class="mb-6 flex items-center justify-end">
            <span class="text-xs font-medium text-gray-400">Langkah 4 dari 4</span>
        </div>

        <x-biodata-stepper :current="4" />

        <form action="{{ route('biodata.workExperience.store') }}" method="POST" id="experienceForm" novalidate>
            @csrf
            <input type="hidden" name="redirect_step" id="redirect_step" value="index">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 sm:p-10 space-y-8">

                    <header class="border-b border-gray-100 pb-4">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                            Riwayat <span class="text-[#B11116]">Pengalaman Kerja</span>
                        </h1>
                        <p class="text-gray-500 text-sm mt-1">
                            Isi riwayat pengalaman kerja Anda secara rinci. Jika Anda belum pernah bekerja atau fresh
                            graduate, bagian ini bersifat opsional (dapat dikosongkan).
                        </p>
                    </header>

                    @php
                        $sosroExp = $workExperiences->first(function ($exp) {
                            $cn = strtolower((string) ($exp->company_name ?? ''));
                            return str_contains($cn, 'sosro') || str_contains($cn, 'gunung slamat') || str_contains($cn, 'rekso');
                        });
                        $hasWorkedSosroDb = $sosroExp ? '1' : ($workExperiences->isNotEmpty() ? '0' : '');
                        $selectedWorkedSosro = old('has_worked_in_sosro', $hasWorkedSosroDb);
                        $hasAppliedSosro = old('has_applied_sosro', $applicant?->has_applied_sosro ?? 'n');
                    @endphp

                    <div class="space-y-3 border-b border-gray-100 pb-4">
                        <div class="space-y-1">
                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Pernahkah Anda Melamar di PT SINAR SOSRO GUNUNG SLAMAT / Group ini sebelumnya? <span class="text-[#B11116]">*</span>
                            </span>
                            <div class="flex items-center gap-6 py-1">
                                <label for="applied_sosro_yes" class="inline-flex items-center cursor-pointer group py-1">
                                    <input id="applied_sosro_yes" type="radio" name="has_applied_sosro" value="y"
                                        required
                                        {{ $hasAppliedSosro === 'y' ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-900">Pernah</span>
                                </label>
                                <label for="applied_sosro_no" class="inline-flex items-center cursor-pointer group py-1">
                                    <input id="applied_sosro_no" type="radio" name="has_applied_sosro" value="n"
                                        required
                                        {{ $hasAppliedSosro === 'n' ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-900">Belum Pernah</span>
                                </label>
                            </div>
                            @error('has_applied_sosro')
                                <x-input-error :message="$message" />
                            @enderror
                        </div>

                        <div id="appliedSosroDetailCard" class="{{ $hasAppliedSosro === 'y' ? '' : 'hidden' }} p-5 bg-gray-50 border border-gray-200 rounded-xl space-y-4 transition-all">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="previous_applied_position" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Untuk Posisi Jabatan Apa? <span class="text-[#B11116]">*</span>
                                    </label>
                                    <input id="previous_applied_position" name="previous_applied_position" type="text"
                                        value="{{ old('previous_applied_position', $applicant?->previous_applied_position ?? '') }}"
                                        placeholder="Contoh: Staff HRD / Sales Officer"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('previous_applied_position') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('previous_applied_position')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label for="previous_applied_year" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Kapan (Tahun)? <span class="text-[#B11116]">*</span>
                                    </label>
                                    <input id="previous_applied_year" name="previous_applied_year" type="text" inputmode="numeric"
                                        maxlength="4" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 4);"
                                        value="{{ old('previous_applied_year', $applicant?->previous_applied_year ?? '') }}"
                                        placeholder="Contoh: {{ date('Y') - 1 }}"
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('previous_applied_year') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('previous_applied_year')
                                        <x-input-error id="msg_previous_applied_year" :message="$message" />
                                    @else
                                        <span id="msg_previous_applied_year" class="text-xs text-slate-500 block transition-colors">4 digit tahun (1970 - {{ date('Y') }}).</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 border-b border-gray-100 pb-4">
                        <div class="space-y-1">
                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                Pernah Bekerja di PT SINAR SOSRO GUNUNG SLAMAT? <span class="text-[#B11116]">*</span>
                            </span>
                            <div class="flex items-center gap-6 py-1">
                                <label for="worked_sosro_yes" class="inline-flex items-center cursor-pointer group py-1">
                                    <input id="worked_sosro_yes" type="radio" name="has_worked_in_sosro" value="1"
                                        required
                                        {{ $selectedWorkedSosro == '1' ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span
                                        class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-900">Pernah</span>
                                </label>
                                <label for="worked_sosro_no" class="inline-flex items-center cursor-pointer group py-1">
                                    <input id="worked_sosro_no" type="radio" name="has_worked_in_sosro" value="0"
                                        required
                                        {{ $selectedWorkedSosro == '0' ? 'checked' : '' }}
                                        class="w-4 h-4 text-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span class="ml-2 text-sm font-medium text-gray-700 group-hover:text-gray-900">Belum
                                        Pernah</span>
                                </label>
                            </div>
                            @error('has_worked_in_sosro')
                                <x-input-error :message="$message" />
                            @enderror
                        </div>

                        <div id="sosroWorkDetailCard"
                            class="hidden p-5 bg-red-50/50 border border-red-100 rounded-xl space-y-4 transition-all">
                            <div class="flex items-center gap-2 text-[#B11116]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h4 class="text-xs font-bold uppercase tracking-wide">Detail Pengalaman di PT SINAR SOSRO GUNUNG SLAMAT</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="previous_sosro_company"
                                        class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Nama Perusahaan / Unit Kerja <span class="text-[#B11116]">*</span>
                                    </label>
                                    <input type="hidden" id="previous_sosro_gross_netto" name="experiences[0][gross_netto]" value="Gross"
                                        {{ $selectedWorkedSosro == '1' ? '' : 'disabled' }}>
                                    <input id="previous_sosro_company" name="experiences[0][company_name]" type="text"
                                        value="{{ old('experiences.0.company_name', $sosroExp?->company_name ?? 'PT SINAR SOSRO GUNUNG SLAMAT') }}"
                                        placeholder="Contoh: PT SINAR SOSRO GUNUNG SLAMAT - KBT Jakarta"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.company_name') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.company_name')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>

                                <div class="space-y-1.5">
                                    <label for="previous_sosro_company_phone"
                                        class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        No. Telepon Perusahaan / Kantor
                                    </label>
                                    <input id="previous_sosro_company_phone" name="experiences[0][company_phone]" type="tel"
                                        inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                        value="{{ old('experiences.0.company_phone', $sosroExp?->company_phone ?? '') }}"
                                        placeholder="Contoh: 0211234567 atau 081234567890"
                                        class="work-phone-input w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.company_phone') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.company_phone')
                                        <x-input-error :message="$message" />
                                    @enderror
                                    <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — jika diisi harus 10-15 digit angka.</span>
                                </div>

                                <div class="space-y-1.5 md:col-span-2">
                                    <label for="previous_sosro_company_address"
                                        class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Alamat Perusahaan / Kantor
                                    </label>
                                    <input id="previous_sosro_company_address" name="experiences[0][company_address]" type="text"
                                        value="{{ old('experiences.0.company_address', $sosroExp?->company_address ?? '') }}"
                                        placeholder="Contoh: Jl. Raya Sultan Agung KM 28, Bekasi"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.company_address') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.company_address')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>

                                <div class="space-y-1.5">
                                    <label for="previous_sosro_position"
                                        class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Jabatan Terakhir <span class="text-[#B11116]">*</span>
                                    </label>
                                    <input id="previous_sosro_position" name="experiences[0][position]" type="text"
                                        value="{{ old('experiences.0.position', $sosroExp?->position ?? '') }}"
                                        placeholder="Contoh: Sales Officer"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.position') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.position')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>

                                <div class="space-y-1.5">
                                    <label for="previous_sosro_start_date"
                                        class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Tanggal Mulai Bekerja <span class="text-[#B11116]">*</span>
                                    </label>
                                    <input id="previous_sosro_start_date" name="experiences[0][start_date]"
                                        type="date" max="{{ date('Y-m-d') }}"
                                        value="{{ old('experiences.0.start_date', $sosroExp?->start_date ? \Carbon\Carbon::parse($sosroExp->start_date)->format('Y-m-d') : '') }}"
                                        class="start-date-input w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.start_date') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.start_date')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>

                                <div class="space-y-1.5 md:col-span-2">
                                    <div class="flex items-center justify-between">
                                        <label for="previous_sosro_end_date"
                                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Tanggal Selesai Bekerja <span class="text-[#B11116]">*</span>
                                        </label>
                                        <label class="inline-flex items-center cursor-pointer select-none">
                                            <input type="checkbox" id="sosro_is_current_job"
                                                name="experiences[0][is_current]" value="1"
                                                onchange="toggleCurrentJob(this)"
                                                {{ old('experiences.0.is_current', $sosroExp && empty($sosroExp->end_date) && !empty($sosroExp->start_date) ? '1' : '') == '1' ? 'checked' : '' }}
                                                class="is-current-job-checkbox rounded border-gray-300 text-[#B11116] focus:ring-[#B11116] w-3.5 h-3.5 cursor-pointer">
                                            <span class="ml-1.5 text-xs text-gray-600 font-semibold">Masih Bekerja Saat
                                                Ini</span>
                                        </label>
                                    </div>
                                    <input id="previous_sosro_end_date" name="experiences[0][end_date]" type="date"
                                        value="{{ old('experiences.0.end_date', $sosroExp?->end_date ? \Carbon\Carbon::parse($sosroExp->end_date)->format('Y-m-d') : '') }}"
                                        class="end-date-input w-full px-4 py-2.5 bg-white rounded-xl border @error('experiences.0.end_date') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('experiences.0.end_date')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>

                                <div class="md:col-span-2 pt-2 border-t border-red-200/60">
                                    <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                        Kontak Referensi (Atasan / HRD Sosro)
                                    </span>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div class="space-y-1">
                                            <label for="previous_sosro_reference_name" class="block text-[11px] font-semibold text-gray-600">
                                                Nama Lengkap Referensi
                                            </label>
                                            <input id="previous_sosro_reference_name" name="experiences[0][reference_name]"
                                                type="text"
                                                value="{{ old('experiences.0.reference_name', $sosroExp?->reference_name ?? '') }}"
                                                placeholder="Contoh: Bpk. Budi Santoso"
                                                class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border @error('experiences.0.reference_name') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error('experiences.0.reference_name')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1">
                                            <label for="previous_sosro_reference_position" class="block text-[11px] font-semibold text-gray-600">
                                                Jabatan Referensi
                                            </label>
                                            <input id="previous_sosro_reference_position" name="experiences[0][reference_position]"
                                                type="text"
                                                value="{{ old('experiences.0.reference_position', $sosroExp?->reference_position ?? '') }}"
                                                placeholder="Contoh: Manager Area Sales"
                                                class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border @error('experiences.0.reference_position') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error('experiences.0.reference_position')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1">
                                            <label for="previous_sosro_reference_phone" class="block text-[11px] font-semibold text-gray-600">
                                                No. Telepon / WA Referensi
                                            </label>
                                            <input id="previous_sosro_reference_phone" name="experiences[0][reference_phone]"
                                                type="tel" inputmode="numeric" maxlength="15"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                value="{{ old('experiences.0.reference_phone', $sosroExp?->reference_phone ?? '') }}"
                                                placeholder="Contoh: 081234567890"
                                                class="work-phone-input w-full px-3 py-2 bg-white rounded-xl border @error('experiences.0.reference_phone') border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error('experiences.0.reference_phone')
                                                <x-input-error :message="$message" />
                                            @enderror
                                            <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — 10-15 digit angka.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="experienceContainer" class="space-y-4 pt-0">
                        @php
                            $oldExperiences = old('experiences', []);
                            // Abaikan indeks 0 jika itu berasal dari form Sosro
                            if (old('has_worked_in_sosro') == '1' && isset($oldExperiences[0])) {
                                unset($oldExperiences[0]);
                            }
                            if (empty($oldExperiences)) {
                                if (isset($workExperiences) && $workExperiences->isNotEmpty()) {
                                    $oldExperiences = [];
                                    $generalExperiences = $sosroExp
                                        ? $workExperiences->filter(fn ($we) => $we->id !== $sosroExp->id)->values()
                                        : $workExperiences->values();

                                    foreach ($generalExperiences as $idx => $we) {
                                        $oldExperiences[$idx + 1] = [
                                            'company_name' => $we->company_name,
                                            'company_address' => $we->company_address,
                                            'company_phone' => $we->company_phone,
                                            'position' => $we->position,
                                            'division' => $we->division,
                                            'lob_id' => $we->lob_id ? (string) $we->lob_id : '',
                                            'job_desc' => $we->job_desc,
                                            'salary' => $we->salary ? number_format($we->salary, 0, ',', '.') : '',
                                            'gross_netto' => $we->gross_netto ?? '',
                                            'start_date' => $we->start_date ? \Carbon\Carbon::parse($we->start_date)->format('Y-m-d') : '',
                                            'end_date' => $we->end_date ? \Carbon\Carbon::parse($we->end_date)->format('Y-m-d') : '',
                                            'facility' => $we->facility,
                                            'reference_name' => $we->reference_name,
                                            'reference_position' => $we->reference_position,
                                            'reference_phone' => $we->reference_phone,
                                            'reason_for_leaving' => $we->reason_for_leaving,
                                            'is_current' => empty($we->end_date) && !empty($we->start_date) ? '1' : '',
                                        ];
                                    }
                                } else {
                                    $oldExperiences = [
                                        1 => [
                                            'company_name' => '',
                                            'company_address' => '',
                                            'company_phone' => '',
                                            'position' => '',
                                            'division' => '',
                                            'lob_id' => '',
                                            'job_desc' => '',
                                            'salary' => '',
                                            'gross_netto' => '',
                                            'start_date' => '',
                                            'end_date' => '',
                                            'facility' => '',
                                            'reference_name' => '',
                                            'reference_position' => '',
                                            'reference_phone' => '',
                                            'reason_for_leaving' => '',
                                            'is_current' => '',
                                        ],
                                    ];
                                }
                            }
                        @endphp

                        @foreach ($oldExperiences as $index => $exp)
                            <div class="experience-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
                                data-index="{{ $index }}">
                                <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                                    <div class="flex items-center gap-2">
                                        <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                        <h3
                                            class="text-xs font-bold uppercase tracking-wider text-gray-800 card-title-label">
                                            Pengalaman Kerja Ke-{{ $loop->iteration }}
                                        </h3>
                                    </div>

                                    <button type="button" onclick="removeExperienceCard(this)"
                                        class="btn-delete-card text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all {{ $loop->first ? 'hidden' : '' }}"
                                        title="Hapus Pengalaman Ini">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Nama Perusahaan
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][company_name]"
                                            value="{{ $exp['company_name'] ?? '' }}"
                                            placeholder="Contoh: PT. Maju Bersama"
                                            class="company-name-input uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.company_name") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.company_name")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Bidang Usaha (Line of Business)
                                        </label>
                                        <select name="experiences[{{ $index }}][lob_id]"
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.lob_id") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="">Pilih Bidang Usaha (LOB)</option>
                                            @foreach ($lineOfBusinesses as $lob)
                                                <option value="{{ $lob->LOB_ID }}" {{ (string) ($exp['lob_id'] ?? '') === (string) $lob->LOB_ID ? 'selected' : '' }}>{{ $lob->LOB_NAME }}</option>
                                            @endforeach
                                        </select>
                                        @error("experiences.{$index}.lob_id")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Alamat Perusahaan
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][company_address]"
                                            value="{{ $exp['company_address'] ?? '' }}"
                                            placeholder="Contoh: Jl. Merdeka No. 1, Jakarta"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.company_address") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.company_address")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            No. Telepon Perusahaan
                                        </label>
                                        <input type="tel" name="experiences[{{ $index }}][company_phone]"
                                            inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                            value="{{ $exp['company_phone'] ?? '' }}"
                                            placeholder="Contoh: 0211234567 atau 081234567890"
                                            class="work-phone-input w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.company_phone") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.company_phone")
                                            <x-input-error :message="$message" />
                                        @enderror
                                        <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — jika diisi harus 10-15 digit angka.</span>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Jabatan / Posisi
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][position]"
                                            value="{{ $exp['position'] ?? '' }}" placeholder="Contoh: Staff IT Support"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.position") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.position")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Divisi / Departemen
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][division]"
                                            value="{{ $exp['division'] ?? '' }}"
                                            placeholder="Contoh: Information Technology"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.division") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.division")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Gaji Terakhir (Rp)
                                        </label>
                                        <div class="relative">
                                            <span
                                                class="absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-bold text-gray-400">Rp</span>
                                            <input type="text" inputmode="numeric"
                                                name="experiences[{{ $index }}][salary]"
                                                value="{{ $exp['salary'] ?? '' }}" placeholder="0"
                                                oninput="formatRupiahInput(this)"
                                                class="salary-input w-full pl-10 pr-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.salary") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        @error("experiences.{$index}.salary")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="gross-netto-wrapper space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Jenis Gaji (Gross / Netto) <span class="text-[#B11116]">*</span>
                                        </label>
                                        <select name="experiences[{{ $index }}][gross_netto]"
                                            class="gross-netto-select w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.gross_netto") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="">Pilih Jenis Gaji</option>
                                            <option value="Gross" {{ ($exp['gross_netto'] ?? '') === 'Gross' ? 'selected' : '' }}>Gross</option>
                                            <option value="Netto" {{ ($exp['gross_netto'] ?? '') === 'Netto' ? 'selected' : '' }}>Netto</option>
                                        </select>
                                        @error("experiences.{$index}.gross_netto")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Tanggal Mulai Bekerja
                                        </label>
                                        <input type="date" name="experiences[{{ $index }}][start_date]"
                                            max="{{ date('Y-m-d') }}"
                                            value="{{ $exp['start_date'] ?? '' }}"
                                            class="start-date-input w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.start_date") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.start_date")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 md:col-span-2">
                                        <div class="flex items-center justify-between">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                Tanggal Selesai Bekerja
                                            </label>
                                            <label class="inline-flex items-center cursor-pointer select-none">
                                                <input type="checkbox"
                                                    name="experiences[{{ $index }}][is_current]" value="1"
                                                    onchange="toggleCurrentJob(this)"
                                                    {{ ($exp['is_current'] ?? '') == '1' ? 'checked' : '' }}
                                                    class="is-current-job-checkbox rounded border-gray-300 text-[#B11116] focus:ring-[#B11116] w-3.5 h-3.5 cursor-pointer">
                                                <span class="ml-1.5 text-xs text-gray-600 font-semibold">Masih Bekerja Saat
                                                    Ini</span>
                                            </label>
                                        </div>
                                        <input type="date" name="experiences[{{ $index }}][end_date]"
                                            value="{{ $exp['end_date'] ?? '' }}"
                                            class="end-date-input w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.end_date") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.end_date")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Fasilitas yang Diterima
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][facility]"
                                            value="{{ $exp['facility'] ?? '' }}" maxlength="50"
                                            placeholder="Contoh: BPJS Kesehatan, Tunjangan Makan"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.facility") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.facility")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Uraian Tugas / Pekerjaan
                                        </label>
                                        <textarea name="experiences[{{ $index }}][job_desc]" rows="3" maxlength="2000"
                                            placeholder="Contoh: Mengelola operasional harian, membuat laporan bulanan, dan koordinasi antar divisi"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.job_desc") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ $exp['job_desc'] ?? '' }}</textarea>
                                        @error("experiences.{$index}.job_desc")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2 pt-2 border-t border-gray-200/80">
                                        <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                                            Kontak Referensi (Atasan / HRD Perusahaan Ini)
                                        </span>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                            <div class="space-y-1">
                                                <label class="block text-[11px] font-semibold text-gray-600">
                                                    Nama Lengkap Referensi
                                                </label>
                                                <input type="text" name="experiences[{{ $index }}][reference_name]"
                                                    value="{{ $exp['reference_name'] ?? '' }}"
                                                    placeholder="Contoh: Bpk. Hendra Gunawan"
                                                    class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border @error("experiences.{$index}.reference_name") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                @error("experiences.{$index}.reference_name")
                                                    <x-input-error :message="$message" />
                                                @enderror
                                            </div>
                                            <div class="space-y-1">
                                                <label class="block text-[11px] font-semibold text-gray-600">
                                                    Jabatan Referensi
                                                </label>
                                                <input type="text" name="experiences[{{ $index }}][reference_position]"
                                                    value="{{ $exp['reference_position'] ?? '' }}"
                                                    placeholder="Contoh: Manager Operasional"
                                                    class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border @error("experiences.{$index}.reference_position") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                @error("experiences.{$index}.reference_position")
                                                    <x-input-error :message="$message" />
                                                @enderror
                                            </div>
                                            <div class="space-y-1">
                                                <label class="block text-[11px] font-semibold text-gray-600">
                                                    No. Telepon / WA Referensi
                                                </label>
                                                <input type="tel" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '');" name="experiences[{{ $index }}][reference_phone]"
                                                    value="{{ $exp['reference_phone'] ?? '' }}"
                                                    placeholder="Contoh: 081234567890"
                                                    class="work-phone-input w-full px-3 py-2 bg-white rounded-xl border @error("experiences.{$index}.reference_phone") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                @error("experiences.{$index}.reference_phone")
                                                    <x-input-error :message="$message" />
                                                @enderror
                                                <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — 10-15 digit angka.</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Alasan Berhenti
                                        </label>
                                        <input type="text" name="experiences[{{ $index }}][reason_for_leaving]"
                                            value="{{ $exp['reason_for_leaving'] ?? '' }}"
                                            placeholder="Contoh: Kontrak kerja berakhir / Ingin mengembangkan karir"
                                            class="uppercase placeholder:normal-case reason-leaving-input w-full px-4 py-2.5 bg-white rounded-xl border @error("experiences.{$index}.reason_for_leaving") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("experiences.{$index}.reason_for_leaving")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-start">
                        <button type="button" id="btnAddExperience" onclick="addExperienceCard()"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 hover:bg-red-100 text-[#B11116] rounded-xl text-xs font-bold transition-all active:scale-95 cursor-pointer shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Pengalaman Kerja
                        </button>
                    </div>

                    <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <a href="{{ route('biodata.education.create') }}"
                                class="w-full sm:w-auto px-6 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-sm rounded-xl transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                                Kembali ke Langkah 3
                            </a>
                        </div>

                        <button type="submit" id="btnSubmit"
                            class="w-full sm:w-auto px-8 py-3 bg-[#B11116] hover:bg-red-800 text-white font-bold text-sm rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer focus:ring-4 focus:ring-red-200 disabled:opacity-50 disabled:cursor-not-allowed active:scale-95">
                            <span id="btnText">Selesai & Simpan Biodata</span>
                            <span id="btnLoadingText" class="hidden flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Menyimpan...
                            </span>
                            <svg id="btnArrow" class="w-4 h-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <template id="experienceCardTemplate">
        <div class="experience-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
            data-index="{INDEX}">
            <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                <div class="flex items-center gap-2">
                    <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 card-title-label">
                        Pengalaman Kerja Ke-{NUMBER}
                    </h3>
                </div>

                <button type="button" onclick="removeExperienceCard(this)"
                    class="btn-delete-card text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all"
                    title="Hapus Pengalaman Ini">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Perusahaan</label>
                    <input type="text" name="experiences[{INDEX}][company_name]" placeholder="Contoh: PT Sinar Sosro Gunung Slamat"
                        class="company-name-input uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Bidang Usaha (Line of Business)</label>
                    <select name="experiences[{INDEX}][lob_id]"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        <option value="">Pilih Bidang Usaha (LOB)</option>
                        @foreach ($lineOfBusinesses as $lob)
                            <option value="{{ $lob->LOB_ID }}">{{ $lob->LOB_NAME }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon Perusahaan</label>
                    <input type="tel" name="experiences[{INDEX}][company_phone]" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 0211234567 atau 081234567890"
                        class="work-phone-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                    <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — jika diisi harus 10-15 digit angka.</span>
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Perusahaan</label>
                    <input type="text" name="experiences[{INDEX}][company_address]" placeholder="Contoh: Jl. Jend. Sudirman No. 10, Jakarta Selatan"
                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jabatan / Posisi</label>
                    <input type="text" name="experiences[{INDEX}][position]" placeholder="Contoh: Staff IT Support"
                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Divisi /
                        Departemen</label>
                    <input type="text" name="experiences[{INDEX}][division]"
                        placeholder="Contoh: Information Technology"
                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Gaji Terakhir
                        (Rp)</label>
                    <div class="relative">
                        <span
                            class="absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-bold text-gray-400">Rp</span>
                        <input type="text" inputmode="numeric" name="experiences[{INDEX}][salary]" placeholder="0"
                            oninput="formatRupiahInput(this)"
                            class="salary-input w-full pl-10 pr-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                    </div>
                </div>

                <div class="gross-netto-wrapper space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Gaji (Gross /
                        Netto) <span class="text-[#B11116]">*</span></label>
                    <select name="experiences[{INDEX}][gross_netto]"
                        class="gross-netto-select w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        <option value="">Pilih Jenis Gaji</option>
                        <option value="Gross">Gross</option>
                        <option value="Netto">Netto</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Mulai
                        Bekerja</label>
                    <input type="date" name="experiences[{INDEX}][start_date]" max="{{ date('Y-m-d') }}"
                        class="start-date-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Selesai
                            Bekerja</label>
                        <label class="inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" name="experiences[{INDEX}][is_current]" value="1"
                                onchange="toggleCurrentJob(this)"
                                class="is-current-job-checkbox rounded border-gray-300 text-[#B11116] focus:ring-[#B11116] w-3.5 h-3.5 cursor-pointer">
                            <span class="ml-1.5 text-xs text-gray-600 font-semibold">Masih Bekerja Saat Ini</span>
                        </label>
                    </div>
                    <input type="date" name="experiences[{INDEX}][end_date]"
                        class="end-date-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Fasilitas yang
                        Diterima</label>
                    <input type="text" name="experiences[{INDEX}][facility]" maxlength="50"
                        placeholder="Contoh: BPJS Kesehatan, Tunjangan Makan"
                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Uraian Tugas /
                        Pekerjaan</label>
                    <textarea name="experiences[{INDEX}][job_desc]" rows="3" maxlength="2000"
                        placeholder="Contoh: Mengelola operasional harian, membuat laporan bulanan, dan koordinasi antar divisi"
                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"></textarea>
                </div>

                <div class="md:col-span-2 pt-2 border-t border-gray-200/80">
                    <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                        Kontak Referensi (Atasan / HRD Perusahaan Ini)
                    </span>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold text-gray-600">
                                Nama Lengkap Referensi
                            </label>
                            <input type="text" name="experiences[{INDEX}][reference_name]"
                                placeholder="Contoh: Bpk. Hendra Gunawan"
                                class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border border-gray-300 text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold text-gray-600">
                                Jabatan Referensi
                            </label>
                            <input type="text" name="experiences[{INDEX}][reference_position]"
                                placeholder="Contoh: Manager Operasional"
                                class="uppercase placeholder:normal-case w-full px-3 py-2 bg-white rounded-xl border border-gray-300 text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-[11px] font-semibold text-gray-600">
                                No. Telepon / WA Referensi
                            </label>
                            <input type="tel" inputmode="numeric" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '');" name="experiences[{INDEX}][reference_phone]"
                                placeholder="Contoh: 081234567890"
                                class="work-phone-input w-full px-3 py-2 bg-white rounded-xl border border-gray-300 text-gray-900 text-xs transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                            <span data-work-phone-msg class="text-xs text-slate-500 block transition-colors">Opsional — 10-15 digit angka.</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alasan Berhenti</label>
                    <input type="text" name="experiences[{INDEX}][reason_for_leaving]"
                        placeholder="Contoh: Kontrak kerja berakhir / Ingin mengembangkan karir"
                        class="uppercase placeholder:normal-case reason-leaving-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>
            </div>
        </div>
    </template>

    <script>
        function goToStep(step) {
            const redirectInput = document.getElementById('redirect_step');
            if (redirectInput) {
                redirectInput.value = step;
            }

            const experienceForm = document.getElementById('experienceForm');
            if (experienceForm) {
                if (experienceForm.reportValidity && !experienceForm.reportValidity()) {
                    return;
                }
                document.querySelectorAll('.salary-input').forEach(input => {
                    input.value = input.value.replace(/[^0-9]/g, '');
                });
                experienceForm.submit();
            }
        }

        /* Format Rupiah Input */
        function formatRupiahInput(input) {
            let value = input.value.replace(/[^0-9]/g, '');
            if (value) {
                input.value = new Intl.NumberFormat('id-ID').format(value);
            } else {
                input.value = '';
            }
        }

        /* Sync State Kunci Checkbox 'Masih Bekerja Saat Ini' secara global */
        function updateGlobalCurrentJobCheckboxes() {
            const allCheckboxes = document.querySelectorAll('.is-current-job-checkbox');
            const activeChecked = Array.from(allCheckboxes).find(cb => cb.checked);

            allCheckboxes.forEach(cb => {
                if (activeChecked) {
                    if (!cb.checked) {
                        cb.disabled = true;
                        cb.closest('label').classList.add('opacity-50', 'cursor-not-allowed');
                    }
                } else {
                    cb.disabled = false;
                    cb.closest('label').classList.remove('opacity-50', 'cursor-not-allowed');
                }
            });
        }

        /* Toggle Kunci Tanggal Selesai & Alasan Berhenti */
        function toggleCurrentJob(checkbox) {
            let endDateInput = null;
            let reasonInput = null;

            // Jika checkbox berada di form Rekso/Sosro
            if (checkbox.id === 'sosro_is_current_job') {
                endDateInput = document.getElementById('previous_sosro_end_date');
            } else { // Jika checkbox berada di kartu Pengalaman Kerja
                const card = checkbox.closest('.experience-card');
                if (card) {
                    endDateInput = card.querySelector('.end-date-input');
                    reasonInput = card.querySelector('.reason-leaving-input');
                }
            }

            if (checkbox.checked) {
                if (endDateInput) {
                    endDateInput.dataset.previousValue = endDateInput.value;
                    endDateInput.value = '';
                    endDateInput.disabled = true;
                    endDateInput.classList.add('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
                }
            } else {
                if (endDateInput) {
                    endDateInput.value = endDateInput.dataset.previousValue || '';
                    endDateInput.disabled = false;
                    endDateInput.classList.remove('bg-gray-100', 'text-gray-400', 'cursor-not-allowed');
                }
            }

            updateGlobalCurrentJobCheckboxes();
        }

        /* Cek dan update visibilitas tombol Tambah Pengalaman (Maksimal total 3) */
        function updateAddButtonVisibility() {
            const workedSosroYes = document.getElementById('worked_sosro_yes');
            const isSosroActive = workedSosroYes && workedSosroYes.checked;
            // Jika pernah kerja di Sosro (1 slot terpakai), sisa kuota pengalaman luar adalah 2.
            // Jika belum pernah kerja di Sosro, kuota pengalaman luar adalah 3.
            const maxDynamic = isSosroActive ? 2 : 3;
            const currentDynamicCount = document.querySelectorAll('#experienceContainer .experience-card').length;
            const btnAdd = document.getElementById('btnAddExperience');

            if (btnAdd) {
                if (currentDynamicCount >= maxDynamic) {
                    btnAdd.style.display = 'none';
                } else {
                    btnAdd.style.display = 'inline-flex';
                }
            }
        }

        /* Hitung total card aktif dan tentukan index awal baru */
        function getNextExperienceIndex() {
            const workedSosroYes = document.getElementById('worked_sosro_yes');
            const isSosroActive = workedSosroYes && workedSosroYes.checked;
            const dynamicCardsCount = document.querySelectorAll('#experienceContainer .experience-card').length;

            return isSosroActive ? dynamicCardsCount + 1 : dynamicCardsCount;
        }

        /* Tambah Card Pengalaman */
        function addExperienceCard() {
            const workedSosroYes = document.getElementById('worked_sosro_yes');
            const isSosroActive = workedSosroYes && workedSosroYes.checked;
            const maxDynamic = isSosroActive ? 2 : 3;
            const currentDynamicCount = document.querySelectorAll('#experienceContainer .experience-card').length;

            if (currentDynamicCount >= maxDynamic) {
                return;
            }

            const container = document.getElementById('experienceContainer');
            const template = document.getElementById('experienceCardTemplate').innerHTML;
            const nextIndex = getNextExperienceIndex();
            const totalDisplayNumber = document.querySelectorAll('.experience-card').length + 1;

            const newCardHtml = template
                .replace(/{INDEX}/g, nextIndex)
                .replace(/{NUMBER}/g, totalDisplayNumber);

            container.insertAdjacentHTML('beforeend', newCardHtml);
            const addedCard = container.lastElementChild;
            if (addedCard) {
                syncCardGrossNetto(addedCard);
            }
            reindexExperienceCards();
            updateGlobalCurrentJobCheckboxes();
            updateAddButtonVisibility();
        }

        function syncCardGrossNetto(card) {
            if (!card) return;
            const companyInput = card.querySelector('.company-name-input');
            const wrapper = card.querySelector('.gross-netto-wrapper');
            const select = card.querySelector('.gross-netto-select');
            if (!companyInput || !wrapper || !select) return;

            const isSosro = /sosro|gunung\s+slamat|rekso/i.test(companyInput.value || '');
            if (isSosro) {
                wrapper.classList.add('hidden');
                select.value = 'Gross';
            } else {
                wrapper.classList.remove('hidden');
            }
        }

        /* Hapus Card Pengalaman */
        function removeExperienceCard(button) {
            const card = button.closest('.experience-card');
            if (card) {
                card.remove();
                reindexExperienceCards();
                updateGlobalCurrentJobCheckboxes();
                updateAddButtonVisibility();
            }
        }

        /* Sinkronisasi Index Array setelah Tambah/Hapus */
        function reindexExperienceCards() {
            const workedSosroYes = document.getElementById('worked_sosro_yes');
            const isSosroActive = workedSosroYes && workedSosroYes.checked;
            let startIndex = isSosroActive ? 1 : 0;

            const cards = document.querySelectorAll('#experienceContainer .experience-card');
            cards.forEach((card, idx) => {
                const currentIndex = startIndex + idx;
                card.setAttribute('data-index', currentIndex);

                const titleLabel = card.querySelector('.card-title-label');
                if (titleLabel) {
                    const displayNum = isSosroActive ? idx + 2 : idx + 1;
                    titleLabel.textContent = `Pengalaman Kerja Ke-${displayNum}`;
                }

                const deleteBtn = card.querySelector('.btn-delete-card');
                if (deleteBtn) {
                    if (idx === 0 && !isSosroActive) {
                        deleteBtn.classList.add('hidden');
                    } else {
                        deleteBtn.classList.remove('hidden');
                    }
                }

                const inputs = card.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/experiences\[\d+\]/,
                            `experiences[${currentIndex}]`);
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // ================= REAL-TIME HCI VALIDATION (STEP 1 & 2 DESIGN) =================
            const hciIconOk = '<svg class="w-3.5 h-3.5 shrink-0 mt-0.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
            const hciIconErr = '<svg class="w-3.5 h-3.5 shrink-0 mt-0.5 text-red-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>';
            const todayStr = '{{ date('Y-m-d') }}';
            const currentYear = {{ (int) date('Y') }};

            function setFieldStatus(input, msgEl, isValid, message, isNeutral = false) {
                if (!input || !msgEl) return;
                input.classList.remove('border-gray-300', 'border-red-500', 'ring-1', 'ring-red-500', 'ring-2', 'ring-red-100', 'border-emerald-500', 'ring-emerald-100', 'ring-emerald-500');

                if (isNeutral) {
                    input.classList.add('border-gray-300');
                    input.removeAttribute('aria-invalid');
                    msgEl.className = 'text-xs text-slate-500 block transition-colors';
                    msgEl.textContent = message;
                } else if (isValid) {
                    input.classList.add('border-emerald-500', 'ring-2', 'ring-emerald-100');
                    input.removeAttribute('aria-invalid');
                    msgEl.className = 'text-xs text-emerald-700 font-medium flex items-start gap-1.5 leading-snug transition-colors';
                    msgEl.innerHTML = `${hciIconOk}<span>${message}</span>`;
                } else {
                    input.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                    input.setAttribute('aria-invalid', 'true');
                    msgEl.className = 'text-xs text-red-600 font-medium flex items-start gap-1.5 leading-snug transition-colors';
                    msgEl.innerHTML = `${hciIconErr}<span>${message}</span>`;
                }
            }

            function getOrCreateFeedbackSlot(input, attrName, defaultMsg = '') {
                const container = input.closest('.space-y-1, .space-y-1\\.5') || input.parentElement;
                let msgEl = container ? container.querySelector(`[${attrName}]`) : null;
                if (!msgEl) {
                    msgEl = document.createElement('span');
                    msgEl.setAttribute(attrName, '1');
                    msgEl.className = 'text-xs text-slate-500 block transition-colors';
                    msgEl.textContent = defaultMsg;
                    input.insertAdjacentElement('afterend', msgEl);
                }
                return msgEl;
            }

            function validateWorkPhone(input, showError = false) {
                if (!input || input.disabled) return true;
                input.setAttribute('maxlength', '15');
                input.value = input.value.replace(/[^0-9]/g, '').slice(0, 15);

                const msgEl = getOrCreateFeedbackSlot(input, 'data-work-phone-msg', 'Opsional — jika diisi harus 10-15 digit angka.');
                const len = input.value.length;

                if (len === 0) {
                    setFieldStatus(input, msgEl, true, 'Opsional — jika diisi harus 10-15 digit angka.', true);
                    return true;
                }
                if (len >= 10 && len <= 15) {
                    setFieldStatus(input, msgEl, true, `Nomor telepon valid (${len} digit).`);
                    return true;
                }
                if (len > 15) {
                    setFieldStatus(input, msgEl, false, `Nomor terlalu panjang (maksimal 15 digit, saat ini ${len}).`);
                    return false;
                }
                if (showError) {
                    setFieldStatus(input, msgEl, false, `Masih kurang ${10 - len} digit lagi (minimal 10 digit, saat ini ${len}).`);
                    return false;
                }

                setFieldStatus(input, msgEl, true, `Sedang mengetik: ${len} digit (minimal 10 digit).`, true);
                return false;
            }

            function validateAppliedYear(showError = false) {
                const input = document.getElementById('previous_applied_year');
                const msgEl = document.getElementById('msg_previous_applied_year');
                const appliedYes = document.getElementById('applied_sosro_yes');
                if (!input || !msgEl) return true;

                if (!appliedYes || !appliedYes.checked) {
                    setFieldStatus(input, msgEl, true, `4 digit tahun (1970 - ${currentYear}).`, true);
                    return true;
                }

                input.value = input.value.replace(/[^0-9]/g, '').slice(0, 4);
                const val = input.value.trim();

                if (val === '') {
                    if (showError) {
                        setFieldStatus(input, msgEl, false, 'Tahun melamar wajib diisi (4 digit angka).');
                        return false;
                    }
                    setFieldStatus(input, msgEl, true, `4 digit tahun (1970 - ${currentYear}).`, true);
                    return false;
                }

                const yr = parseInt(val, 10);
                if (val.length === 4 && yr >= 1970 && yr <= currentYear) {
                    setFieldStatus(input, msgEl, true, `Tahun valid (${yr}).`);
                    return true;
                }

                if (val.length === 4 || showError) {
                    setFieldStatus(input, msgEl, false, `Tahun harus 4 digit antara 1970 sampai ${currentYear}.`);
                    return false;
                }

                setFieldStatus(input, msgEl, true, `Sedang mengetik: ${val.length}/4 digit tahun.`, true);
                return false;
            }

            function validateRequiredText(input, message, showError = false) {
                if (!input || input.disabled) return true;
                const msgEl = getOrCreateFeedbackSlot(input, 'data-work-field-msg', '');
                const val = input.value.trim();
                if (val !== '') {
                    setFieldStatus(input, msgEl, true, 'Terisi.');
                    return true;
                }
                if (showError) {
                    setFieldStatus(input, msgEl, false, message);
                    return false;
                }
                setFieldStatus(input, msgEl, true, '', true);
                return false;
            }

            function validateDatePair(container, isRequired = false, showError = false) {
                if (!container) return { valid: true, firstInvalid: null, message: '' };
                const startInput = container.querySelector('.start-date-input');
                const endInput = container.querySelector('.end-date-input');
                const currentCb = container.querySelector('.is-current-job-checkbox');

                let firstInvalid = null;
                let firstMsg = '';

                if (startInput && !startInput.disabled) {
                    const startMsg = getOrCreateFeedbackSlot(startInput, 'data-work-date-msg', '');
                    const startVal = startInput.value;
                    if (!startVal) {
                        if (isRequired && showError) {
                            firstMsg = 'Tanggal mulai bekerja wajib diisi.';
                            setFieldStatus(startInput, startMsg, false, firstMsg);
                            firstInvalid = firstInvalid || startInput;
                        } else {
                            setFieldStatus(startInput, startMsg, true, '', true);
                        }
                    } else if (startVal > todayStr) {
                        firstMsg = 'Tanggal mulai bekerja tidak boleh melebihi hari ini.';
                        setFieldStatus(startInput, startMsg, false, firstMsg);
                        firstInvalid = firstInvalid || startInput;
                    } else {
                        setFieldStatus(startInput, startMsg, true, 'Tanggal mulai valid.');
                    }
                }

                if (endInput) {
                    const endMsg = getOrCreateFeedbackSlot(endInput, 'data-work-date-msg', '');
                    const isCurrent = (currentCb && currentCb.checked) || endInput.disabled;
                    const endVal = endInput.value;
                    const startVal = startInput ? startInput.value : '';

                    if (isCurrent) {
                        setFieldStatus(endInput, endMsg, true, '', true);
                    } else if (!endVal) {
                        if (isRequired && showError) {
                            const msg = 'Tanggal selesai bekerja wajib diisi (atau centang Masih Bekerja Saat Ini).';
                            setFieldStatus(endInput, endMsg, false, msg);
                            if (!firstInvalid) {
                                firstInvalid = endInput;
                                firstMsg = msg;
                            }
                        } else {
                            setFieldStatus(endInput, endMsg, true, '', true);
                        }
                    } else if (startVal && endVal < startVal) {
                        const msg = 'Tanggal selesai harus sama atau setelah tanggal mulai bekerja.';
                        setFieldStatus(endInput, endMsg, false, msg);
                        if (!firstInvalid) {
                            firstInvalid = endInput;
                            firstMsg = msg;
                        }
                    } else {
                        setFieldStatus(endInput, endMsg, true, 'Tanggal selesai valid.');
                    }
                }

                return { valid: !firstInvalid, firstInvalid, message: firstMsg };
            }

            // TOGGLE PENGALAMAN KERJA DI SOSRO
            const workedSosroYes = document.getElementById('worked_sosro_yes');
            const workedSosroNo = document.getElementById('worked_sosro_no');
            const sosroCard = document.getElementById('sosroWorkDetailCard');
            const previousSosroCompany = document.getElementById('previous_sosro_company');
            const previousSosroPosition = document.getElementById('previous_sosro_position');
            const previousSosroStartDate = document.getElementById('previous_sosro_start_date');
            const previousSosroEndDate = document.getElementById('previous_sosro_end_date');
            const previousSosroGrossNetto = document.getElementById('previous_sosro_gross_netto');

            function toggleSosroDetails() {
                const isYes = workedSosroYes && workedSosroYes.checked;
                if (isYes) {
                    sosroCard.classList.remove('hidden');
                    sosroCard.querySelectorAll('input, select, textarea').forEach(el => {
                        el.disabled = false;
                    });
                    if (previousSosroCompany && !previousSosroCompany.value.trim()) {
                        previousSosroCompany.value = 'PT SINAR SOSRO GUNUNG SLAMAT';
                    }
                    previousSosroCompany.setAttribute('required', 'required');
                    previousSosroPosition.setAttribute('required', 'required');
                    previousSosroStartDate.setAttribute('required', 'required');
                    previousSosroEndDate.setAttribute('required', 'required');
                    if (previousSosroGrossNetto) {
                        previousSosroGrossNetto.disabled = false;
                        previousSosroGrossNetto.value = 'Gross';
                    }
                    const sosroCurrentCb = document.getElementById('sosro_is_current_job');
                    if (sosroCurrentCb && sosroCurrentCb.checked) {
                        toggleCurrentJob(sosroCurrentCb);
                    }
                } else {
                    sosroCard.classList.add('hidden');
                    previousSosroCompany.removeAttribute('required');
                    previousSosroPosition.removeAttribute('required');
                    previousSosroStartDate.removeAttribute('required');
                    previousSosroEndDate.removeAttribute('required');

                    const sosroCurrentCb = document.getElementById('sosro_is_current_job');
                    if (sosroCurrentCb && sosroCurrentCb.checked) {
                        sosroCurrentCb.checked = false;
                        toggleCurrentJob(sosroCurrentCb);
                    }

                    sosroCard.querySelectorAll('input, select, textarea').forEach(el => {
                        if (el.id !== 'previous_sosro_gross_netto') {
                            if (el.type === 'checkbox') {
                                el.checked = false;
                            } else {
                                el.value = '';
                            }
                        }
                        el.disabled = true;
                        el.classList.remove('border-red-500', 'ring-2', 'ring-red-100', 'border-emerald-500', 'ring-emerald-100');
                        el.classList.add('border-gray-300');
                        el.removeAttribute('aria-invalid');
                    });
                    sosroCard.querySelectorAll('[data-work-phone-msg], [data-work-field-msg], [data-work-date-msg]').forEach(el => {
                        el.textContent = el.hasAttribute('data-work-phone-msg')
                            ? 'Opsional — jika diisi harus 10-15 digit angka.'
                            : '';
                        el.className = 'text-xs text-slate-500 block transition-colors';
                    });
                }

                // Jika user memilih Sosro dan kartu dinamis melebihi kuota (maks 2), hapus kartu berlebih dari belakang
                if (isYes) {
                    let dynamicCards = document.querySelectorAll('#experienceContainer .experience-card');
                    while (dynamicCards.length > 2) {
                        dynamicCards[dynamicCards.length - 1].remove();
                        dynamicCards = document.querySelectorAll('#experienceContainer .experience-card');
                    }
                }
                reindexExperienceCards();
                updateAddButtonVisibility();
            }

            if (workedSosroYes && workedSosroNo) {
                workedSosroYes.addEventListener('change', toggleSosroDetails);
                workedSosroNo.addEventListener('change', toggleSosroDetails);
                toggleSosroDetails();
            }

            // TOGGLE PERNAH MELAMAR DI SOSRO
            const appliedSosroYes = document.getElementById('applied_sosro_yes');
            const appliedSosroNo = document.getElementById('applied_sosro_no');
            const appliedDetailCard = document.getElementById('appliedSosroDetailCard');
            const prevAppliedPosition = document.getElementById('previous_applied_position');
            const prevAppliedYear = document.getElementById('previous_applied_year');

            function toggleAppliedSosro() {
                if (appliedSosroYes && appliedSosroYes.checked) {
                    if (appliedDetailCard) appliedDetailCard.classList.remove('hidden');
                    if (prevAppliedPosition) prevAppliedPosition.setAttribute('required', 'required');
                    if (prevAppliedYear) prevAppliedYear.setAttribute('required', 'required');
                } else {
                    if (appliedDetailCard) appliedDetailCard.classList.add('hidden');
                    if (prevAppliedPosition) {
                        prevAppliedPosition.removeAttribute('required');
                        prevAppliedPosition.value = '';
                        const posMsg = getOrCreateFeedbackSlot(prevAppliedPosition, 'data-work-field-msg', '');
                        setFieldStatus(prevAppliedPosition, posMsg, true, '', true);
                    }
                    if (prevAppliedYear) {
                        prevAppliedYear.removeAttribute('required');
                        prevAppliedYear.value = '';
                        validateAppliedYear(false);
                    }
                }
            }

            if (appliedSosroYes && appliedSosroNo) {
                appliedSosroYes.addEventListener('change', toggleAppliedSosro);
                appliedSosroNo.addEventListener('change', toggleAppliedSosro);
                toggleAppliedSosro();
            }

            updateAddButtonVisibility();

            // Inisialisasi Format Rupiah untuk input Gaji yang sudah terisi
            document.querySelectorAll('.salary-input').forEach(input => {
                if (input.value) {
                    formatRupiahInput(input);
                }
            });

            // Inisialisasi awal centang & kunci status pekerjaan
            document.querySelectorAll('.is-current-job-checkbox').forEach(cb => {
                if (cb.checked) {
                    toggleCurrentJob(cb);
                }
            });
            updateGlobalCurrentJobCheckboxes();

            // Sembunyikan & paksa Gross jika nama perusahaan Sosro/Gunung Slamat/Rekso
            const experienceContainer = document.getElementById('experienceContainer');
            if (experienceContainer) {
                experienceContainer.addEventListener('input', function(e) {
                    if (e.target.classList.contains('company-name-input')) {
                        syncCardGrossNetto(e.target.closest('.experience-card'));
                    }
                });
                experienceContainer.querySelectorAll('.experience-card').forEach(card => {
                    syncCardGrossNetto(card);
                });
            }

            // Event delegation validasi real-time Step 4 (selaras dengan Step 1 & Step 2)
            const experienceForm = document.getElementById('experienceForm');
            if (experienceForm) {
                experienceForm.querySelectorAll('.work-phone-input').forEach(input => {
                    if (!input.disabled && input.value.trim().length > 0) {
                        validateWorkPhone(input, false);
                    }
                });

                if (prevAppliedYear && prevAppliedYear.value.trim().length === 4) {
                    validateAppliedYear(false);
                }

                experienceForm.addEventListener('input', function(e) {
                    const phoneInput = e.target.closest('.work-phone-input');
                    if (phoneInput) {
                        validateWorkPhone(phoneInput, phoneInput.dataset.phoneTouched === '1');
                        return;
                    }

                    if (e.target.id === 'previous_applied_year') {
                        validateAppliedYear(e.target.dataset.yearTouched === '1');
                        return;
                    }

                    if (e.target.id === 'previous_applied_position') {
                        validateRequiredText(e.target, 'Jabatan posisi yang pernah dilamar wajib diisi.', false);
                        return;
                    }

                    if (e.target.id === 'previous_sosro_company') {
                        validateRequiredText(e.target, 'Nama perusahaan / unit kerja wajib diisi.', false);
                        return;
                    }

                    if (e.target.id === 'previous_sosro_position') {
                        validateRequiredText(e.target, 'Jabatan terakhir wajib diisi.', false);
                    }
                });

                experienceForm.addEventListener('change', function(e) {
                    if (e.target.classList.contains('start-date-input') || e.target.classList.contains('end-date-input') || e.target.classList.contains('is-current-job-checkbox')) {
                        const card = e.target.closest('#sosroWorkDetailCard, .experience-card');
                        if (card) {
                            validateDatePair(card, card.id === 'sosroWorkDetailCard', true);
                        }
                        return;
                    }

                    if (e.target.classList.contains('gross-netto-select')) {
                        const msgEl = getOrCreateFeedbackSlot(e.target, 'data-work-field-msg', '');
                        if (e.target.value) {
                            setFieldStatus(e.target, msgEl, true, 'Jenis gaji dipilih.');
                        } else {
                            setFieldStatus(e.target, msgEl, true, '', true);
                        }
                    }
                });

                experienceForm.addEventListener('focusout', function(e) {
                    const phoneInput = e.target.closest('.work-phone-input');
                    if (phoneInput && !phoneInput.disabled) {
                        if (phoneInput.value.length > 0 && phoneInput.value.length < 10) {
                            phoneInput.dataset.phoneTouched = '1';
                            validateWorkPhone(phoneInput, true);
                        }
                        return;
                    }

                    if (e.target.id === 'previous_applied_year' && appliedSosroYes && appliedSosroYes.checked) {
                        e.target.dataset.yearTouched = '1';
                        validateAppliedYear(true);
                    }
                });
            }

            // SUBMIT FORM HANDLING
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const btnLoadingText = document.getElementById('btnLoadingText');
            const btnArrow = document.getElementById('btnArrow');

            if (experienceForm && btnSubmit) {
                experienceForm.addEventListener('submit', function(e) {
                    let firstInvalid = null;
                    let firstErrorMessage = '';
                    const recordInvalid = (el, msg) => {
                        if (!firstInvalid) {
                            firstInvalid = el;
                            firstErrorMessage = msg;
                        }
                    };

                    if (appliedSosroYes && appliedSosroYes.checked) {
                        if (!validateRequiredText(prevAppliedPosition, 'Jabatan posisi wajib diisi jika pernah melamar di PT Sinar Sosro Gunung Slamat / Group.', true)) {
                            recordInvalid(prevAppliedPosition, 'Jabatan posisi yang pernah dilamar wajib diisi.');
                        }
                        if (!validateAppliedYear(true)) {
                            recordInvalid(prevAppliedYear, `Tahun melamar harus 4 digit antara 1970 sampai ${currentYear}.`);
                        }
                    }

                    if (workedSosroYes && workedSosroNo && !workedSosroYes.checked && !workedSosroNo.checked) {
                        recordInvalid(workedSosroYes, 'Pilih apakah Anda pernah bekerja di PT Sinar Sosro Gunung Slamat.');
                    }

                    if (workedSosroYes && workedSosroYes.checked) {
                        if (!validateRequiredText(previousSosroCompany, 'Nama perusahaan / unit kerja wajib diisi.', true)) {
                            recordInvalid(previousSosroCompany, 'Nama perusahaan / unit kerja di Sosro wajib diisi.');
                        }
                        if (!validateRequiredText(previousSosroPosition, 'Jabatan terakhir wajib diisi.', true)) {
                            recordInvalid(previousSosroPosition, 'Jabatan terakhir di Sosro wajib diisi.');
                        }
                        const sosroDates = validateDatePair(sosroCard, true, true);
                        if (!sosroDates.valid) {
                            recordInvalid(sosroDates.firstInvalid, sosroDates.message);
                        }
                    }

                    experienceForm.querySelectorAll('.work-phone-input').forEach(input => {
                        if (!input.disabled && !validateWorkPhone(input, true)) {
                            input.dataset.phoneTouched = '1';
                            recordInvalid(input, 'Nomor telepon harus terdiri dari 10 sampai 15 digit angka.');
                        }
                    });

                    document.querySelectorAll('#experienceContainer .experience-card').forEach(card => {
                        const dateCheck = validateDatePair(card, false, true);
                        if (!dateCheck.valid) {
                            recordInvalid(dateCheck.firstInvalid, dateCheck.message);
                        }

                        const companyVal = card.querySelector('.company-name-input')?.value.trim() || '';
                        const positionVal = card.querySelector('input[name$="[position]"]')?.value.trim() || '';
                        const grossWrapper = card.querySelector('.gross-netto-wrapper');
                        const grossSelect = card.querySelector('.gross-netto-select');
                        const isHiddenSosro = grossWrapper && grossWrapper.classList.contains('hidden');

                        if ((companyVal !== '' || positionVal !== '') && grossSelect && !isHiddenSosro && !grossSelect.value) {
                            const msgEl = getOrCreateFeedbackSlot(grossSelect, 'data-work-field-msg', '');
                            setFieldStatus(grossSelect, msgEl, false, 'Jenis gaji (Gross / Netto) wajib dipilih.');
                            recordInvalid(grossSelect, 'Jenis gaji (Gross / Netto) wajib dipilih.');
                        }
                    });

                    if (firstInvalid) {
                        e.preventDefault();
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (typeof showToast === 'function') {
                            showToast('warning', 'Validasi Gagal', firstErrorMessage);
                        }
                        return false;
                    }

                    // Clean format Rupiah menjadi integer murni sebelum disubmit ke backend
                    document.querySelectorAll('.salary-input').forEach(input => {
                        input.value = input.value.replace(/[^0-9]/g, '');
                    });

                    btnSubmit.disabled = true;
                    if (btnText) btnText.classList.add('hidden');
                    if (btnArrow) btnArrow.classList.add('hidden');
                    if (btnLoadingText) btnLoadingText.classList.remove('hidden');
                });
            }
        });
    </script>
@endsection
