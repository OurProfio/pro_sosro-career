@extends('auth.applicant.layouts.index')

@section('title', 'Data Pendidikan & Pelatihan Pelamar')

@section('content')
    <div class="py-8 md:py-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto font-figtree">
        <div class="mb-6 flex items-center justify-end">
            <span class="text-xs font-medium text-gray-400">Langkah 3 dari 4</span>
        </div>

        <x-biodata-stepper :current="3" />

        <form id="educationForm" action="{{ route('biodata.education.store') }}" method="POST" class="space-y-8">
            @csrf
            <input type="hidden" name="redirect_step" id="redirect_step" value="workExperience">

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8">
                <div class="space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 tracking-tight flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#B11116]"></span>
                                Riwayat Pendidikan Formal
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">
                                Cantumkan riwayat pendidikan formal Anda, dimulai dari pendidikan terakhir.
                            </p>
                        </div>
                        <button type="button" onclick="addEducationCard()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-50 text-[#B11116] hover:bg-red-100 font-bold rounded-xl text-xs transition-colors cursor-pointer border border-red-200/60 shadow-xs self-start sm:self-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Pendidikan
                        </button>
                    </div>

                    @error('educations')
                        <x-input-error :message="$message" class="p-3 bg-red-50 border border-red-200 rounded-xl" />
                    @enderror

                    <div id="educationContainer" class="space-y-6">
                        @php
                            $provinces = config('indonesia_provinces', []);
                            $oldEducations = old('educations');
                            if (empty($oldEducations)) {
                                if (isset($educations) && $educations->isNotEmpty()) {
                                    $oldEducations = $educations->map(function ($edu) {
                                        return [
                                            'edutype_id' => $edu->edutype_id ?? '',
                                            'school_id' => $edu->school_id ?? '',
                                            'faculty_id' => $edu->faculty_id ?? '',
                                            'major_id' => $edu->major_id ?? '',
                                            'degree_level' => $edu->degree_level,
                                            'institution_name' => $edu->institution_name,
                                            'faculty' => $edu->faculty ?? '',
                                            'city' => $edu->city ?? '',
                                            'state' => $edu->state ?? '',
                                            'major' => $edu->major,
                                            'gpa' => $edu->gpa,
                                            'entry_year' => $edu->entry_year,
                                            'graduation_year' => $edu->graduation_year,
                                        ];
                                    })->toArray();
                                } else {
                                    $oldEducations = [
                                        [
                                            'edutype_id' => '',
                                            'school_id' => '',
                                            'faculty_id' => '',
                                            'major_id' => '',
                                            'degree_level' => '',
                                            'institution_name' => '',
                                            'faculty' => '',
                                            'city' => '',
                                            'state' => '',
                                            'major' => '',
                                            'gpa' => '',
                                            'entry_year' => '',
                                            'graduation_year' => '',
                                        ],
                                    ];
                                }
                            }
                        @endphp

                        @foreach ($oldEducations as $index => $edu)
                            <div class="education-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
                                data-index="{{ $index }}">
                                <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                                    <div class="flex items-center gap-2">
                                        <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 14l9-5-9-5-9 5 9 5z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 card-title-label">
                                            {{ $index === 0 ? 'Pendidikan Terakhir' : 'Pendidikan Ke-' . ($index + 1) }}
                                        </h3>
                                        @if ($index === 0)
                                            <span class="text-[#B11116] font-bold text-xs">*</span>
                                        @endif
                                    </div>

                                    <button type="button" onclick="removeEducationCard(this)"
                                        class="btn-delete-card text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all {{ $index === 0 ? 'hidden' : '' }}"
                                        title="Hapus Pendidikan Ini">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Jenjang Pendidikan <span class="text-[#B11116]">*</span>
                                        </label>
                                        <input type="hidden" name="educations[{{ $index }}][edutype_id]" class="edutype-id-input"
                                            value="{{ $edu['edutype_id'] ?? '' }}">
                                        <select name="educations[{{ $index }}][degree_level]" required
                                            onchange="toggleFacultyField(this)"
                                            class="degree-level-select w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.degree_level") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="" disabled {{ empty($edu['degree_level']) ? 'selected' : '' }}>
                                                Pilih Jenjang
                                            </option>
                                            @if (isset($educationTypes) && $educationTypes->isNotEmpty())
                                                @foreach ($educationTypes as $etype)
                                                    @php
                                                        $val = $etype->EDUTYPE_NAME_ID ?? $etype->EDUTYPE_NAME_EN;
                                                    @endphp
                                                    <option value="{{ $val }}"
                                                        data-edutype-id="{{ $etype->EDUTYPE_ID }}"
                                                        {{ (! empty($edu['edutype_id']) && (int) $edu['edutype_id'] === (int) $etype->EDUTYPE_ID) || strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === strtoupper(trim((string) $val)) ? 'selected' : '' }}>
                                                        {{ $val }} ({{ $etype->EDUTYPE_NAME_EN }})
                                                    </option>
                                                @endforeach
                                            @else
                                                <option value="SMA" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'SMA' ? 'selected' : '' }}>SMA</option>
                                                <option value="STM" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'STM' ? 'selected' : '' }}>STM</option>
                                                <option value="Diploma" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'DIPLOMA' ? 'selected' : '' }}>Diploma</option>
                                                <option value="Sarjana" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'SARJANA' ? 'selected' : '' }}>Sarjana</option>
                                                <option value="Master/S2" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'MASTER/S2' ? 'selected' : '' }}>Master/S2</option>
                                                <option value="Doctor" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'DOCTOR' ? 'selected' : '' }}>Doctor</option>
                                                <option value="Lain-lain" {{ strtoupper(trim((string) ($edu['degree_level'] ?? ''))) === 'LAIN-LAIN' ? 'selected' : '' }}>Lain-lain</option>
                                            @endif
                                        </select>
                                        @error("educations.{$index}.degree_level")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 school-combobox-wrapper" data-field="school">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Nama Sekolah / Universitas <span class="text-[#B11116]">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text"
                                                class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.institution_name") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                                                placeholder="Ketik untuk mencari sekolah / universitas..."
                                                autocomplete="off"
                                                value="{{ $edu['institution_name'] ?? '' }}"
                                                onfocus="openCombobox(this)"
                                                oninput="filterCombobox(this, 'school')">

                                            <input type="hidden"
                                                name="educations[{{ $index }}][institution_name]"
                                                class="combobox-value-input"
                                                value="{{ $edu['institution_name'] ?? '' }}"
                                                required>
                                            <input type="hidden"
                                                name="educations[{{ $index }}][school_id]"
                                                class="combobox-id-input"
                                                value="{{ $edu['school_id'] ?? '' }}">

                                            <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                                                <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                                    onclick="selectOtherCombobox(this, 'school')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                                                </div>
                                                <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800">
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="manual-school-input-wrapper space-y-1.5 pt-1 hidden">
                                            <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Sekolah</span>
                                            <input type="text"
                                                class="uppercase placeholder:normal-case manual-school-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                                                placeholder="Ketik nama lengkap sekolah / universitas..."
                                                value="{{ $edu['institution_name'] ?? '' }}"
                                                oninput="syncManualValue(this, 'school')">
                                        </div>

                                        @error("educations.{$index}.institution_name")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Kota / Kabupaten Sekolah <span class="text-[#B11116]">*</span>
                                        </label>
                                        <x-city-select
                                            name="educations[{{ $index }}][city]"
                                            :value="$edu['city'] ?? ''"
                                            placeholder="Ketik untuk mencari kota / kabupaten..."
                                            :required="true"
                                            :has-error="$errors->has('educations.' . $index . '.city')"
                                        />
                                        @error("educations.{$index}.city")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Provinsi Sekolah <span class="text-[#B11116]">*</span>
                                        </label>
                                        @php
                                            $selectedState = strtoupper(trim((string) ($edu['state'] ?? '')));
                                            $provinceValuesUpper = array_map('strtoupper', $provinces);
                                        @endphp
                                        <select name="educations[{{ $index }}][state]" required
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.state") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="" disabled {{ $selectedState === '' ? 'selected' : '' }}>Pilih Provinsi</option>
                                            @if ($selectedState !== '' && ! in_array($selectedState, $provinceValuesUpper, true))
                                                <option value="{{ $selectedState }}" selected>{{ $selectedState }}</option>
                                            @endif
                                            @foreach ($provinces as $province)
                                                <option value="{{ strtoupper($province) }}" {{ $selectedState === strtoupper($province) ? 'selected' : '' }}>
                                                    {{ $province }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("educations.{$index}.state")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    @php
                                        $isHighSchool = (bool) preg_match('/\b(SMA|SMK|STM)\b/i', (string) ($edu['degree_level'] ?? ''));
                                        $facultyValue = $isHighSchool ? '' : ($edu['faculty'] ?? '');
                                    @endphp
                                    <div class="space-y-1.5 faculty-field-wrapper faculty-combobox-wrapper {{ $isHighSchool ? 'hidden' : '' }}" data-field="faculty">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Fakultas <span class="text-[#B11116]">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text"
                                                class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.faculty") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                                                placeholder="Ketik untuk mencari fakultas..."
                                                autocomplete="off"
                                                value="{{ $facultyValue }}"
                                                {{ $isHighSchool ? '' : 'required' }}
                                                onfocus="openCombobox(this)"
                                                oninput="filterCombobox(this, 'faculty')">

                                            <input type="hidden"
                                                name="educations[{{ $index }}][faculty]"
                                                class="combobox-value-input faculty-value-input"
                                                value="{{ $facultyValue }}"
                                                {{ $isHighSchool ? '' : 'required' }}>
                                            <input type="hidden"
                                                name="educations[{{ $index }}][faculty_id]"
                                                class="combobox-id-input"
                                                value="{{ $isHighSchool ? '' : ($edu['faculty_id'] ?? '') }}">

                                            <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                                                <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                                    onclick="selectOtherCombobox(this, 'faculty')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                                                </div>
                                                <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800">
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="manual-faculty-input-wrapper space-y-1.5 pt-1 hidden">
                                            <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Fakultas</span>
                                            <input type="text"
                                                class="uppercase placeholder:normal-case manual-faculty-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                                                placeholder="Ketik nama lengkap fakultas..."
                                                value="{{ $facultyValue }}"
                                                oninput="syncManualValue(this, 'faculty')">
                                        </div>

                                        @error("educations.{$index}.faculty")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5 major-combobox-wrapper" data-field="major">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Jurusan / Program Studi <span class="text-[#B11116]">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="text"
                                                class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.major") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                                                placeholder="Ketik untuk mencari jurusan..."
                                                autocomplete="off"
                                                value="{{ $edu['major'] ?? '' }}"
                                                onfocus="openCombobox(this)"
                                                oninput="filterCombobox(this, 'major')">

                                            <input type="hidden"
                                                name="educations[{{ $index }}][major]"
                                                class="combobox-value-input"
                                                value="{{ $edu['major'] ?? '' }}"
                                                required>
                                            <input type="hidden"
                                                name="educations[{{ $index }}][major_id]"
                                                class="combobox-id-input"
                                                value="{{ $edu['major_id'] ?? '' }}">

                                            <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                                                <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                                    onclick="selectOtherCombobox(this, 'major')">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                    </svg>
                                                    <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                                                </div>
                                                <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800">
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="manual-major-input-wrapper space-y-1.5 pt-1 hidden">
                                            <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Jurusan</span>
                                            <input type="text"
                                                class="uppercase placeholder:normal-case manual-major-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                                                placeholder="Ketik nama lengkap jurusan / program studi..."
                                                value="{{ $edu['major'] ?? '' }}"
                                                oninput="syncManualValue(this, 'major')">
                                        </div>

                                        @error("educations.{$index}.major")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            IPK / Nilai Rata-rata <span class="text-[#B11116]">*</span>
                                        </label>
                                        <input type="number" step="0.01" min="0" max="100"
                                            name="educations[{{ $index }}][gpa]" required
                                            value="{{ $edu['gpa'] ?? '' }}" placeholder="Contoh: 3.75 atau 85.50"
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.gpa") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        <span class="text-xs text-slate-500 block">Gunakan skala 4.00 untuk PT atau
                                            100.00 untuk SMA.</span>
                                        @error("educations.{$index}.gpa")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                            Tahun Masuk <span class="text-[#B11116]">*</span>
                                        </label>
                                        <input type="number" min="1970" max="{{ date('Y') }}"
                                            name="educations[{{ $index }}][entry_year]" required
                                            value="{{ $edu['entry_year'] ?? '' }}" placeholder="Contoh: 2020"
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.entry_year") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("educations.{$index}.entry_year")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>

                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                Tahun Lulus <span class="text-[#B11116]">*</span>
                                            </label>
                                            <label class="inline-flex items-center cursor-pointer select-none">
                                                <input type="checkbox" onchange="toggleCurrentStudy(this)"
                                                    class="is-current-checkbox rounded border-gray-300 text-[#B11116] focus:ring-[#B11116] w-3.5 h-3.5 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                                                <span class="ml-1.5 text-xs text-gray-600 font-semibold label-current-study">Masih Studi Saat Ini</span>
                                            </label>
                                        </div>
                                        <input type="number" min="1970" max="{{ date('Y') + 10 }}"
                                            name="educations[{{ $index }}][graduation_year]" required
                                            value="{{ $edu['graduation_year'] ?? '' }}" placeholder="Contoh: 2024"
                                            class="graduation-year-input w-full px-4 py-2.5 bg-white rounded-xl border @error("educations.{$index}.graduation_year") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error("educations.{$index}.graduation_year")
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-8">
                <div class="space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-gray-100 gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 tracking-tight flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#B11116]"></span>
                                Pelatihan / Kursus / Sertifikasi
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">
                                Bagian ini bersifat opsional. Kosongkan jika Anda belum pernah mengikuti pelatihan atau kursus.
                            </p>
                        </div>
                        <button type="button" onclick="addTrainingCard()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-50 text-[#B11116] hover:bg-red-100 font-bold rounded-xl text-xs transition-colors cursor-pointer border border-red-200/60 shadow-xs self-start sm:self-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Pelatihan
                        </button>
                    </div>

                    <div id="trainingContainer" class="space-y-6">
                        @php
                            $oldTrainings = old('trainings');
                            if ($oldTrainings === null) {
                                if (isset($trainings) && $trainings->isNotEmpty()) {
                                    $oldTrainings = $trainings->map(function ($tr) {
                                        return [
                                            'training_name' => $tr->training_name,
                                            'organizer' => $tr->organizer,
                                            'finished' => $tr->finished ? \Carbon\Carbon::parse($tr->finished)->format('Y-m-d') : '',
                                        ];
                                    })->toArray();
                                } else {
                                    $oldTrainings = [];
                                }
                            }
                        @endphp

                        @if (empty($oldTrainings))
                            <div id="emptyTrainingNotice" class="text-center py-6 px-4 bg-gray-50/50 rounded-2xl border border-dashed border-gray-200">
                                <p class="text-xs text-gray-400">Belum ada pelatihan yang ditambahkan. Klik tombol <span class="font-bold text-gray-600">"Tambah Pelatihan"</span> di atas jika memiliki riwayat sertifikasi/kursus.</p>
                            </div>
                        @else
                            @foreach ($oldTrainings as $tIndex => $tr)
                                <div class="training-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
                                    data-index="{{ $tIndex }}">
                                    <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                                        <div class="flex items-center gap-2">
                                            <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                                </svg>
                                            </div>
                                            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 training-title-label">
                                                Pelatihan Ke-{{ $tIndex + 1 }}
                                            </h3>
                                        </div>

                                        <button type="button" onclick="removeTrainingCard(this)"
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all"
                                            title="Hapus Pelatihan Ini">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                Nama Pelatihan / Sertifikasi <span class="text-[#B11116]">*</span>
                                            </label>
                                            <input type="text" name="trainings[{{ $tIndex }}][training_name]" required
                                                value="{{ $tr['training_name'] ?? '' }}"
                                                placeholder="Contoh: Fullstack Web Development"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border @error("trainings.{$tIndex}.training_name") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error("trainings.{$tIndex}.training_name")
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>

                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                Penyelenggara <span class="text-[#B11116]">*</span>
                                            </label>
                                            <input type="text" name="trainings[{{ $tIndex }}][organizer]" required
                                                value="{{ $tr['organizer'] ?? '' }}" placeholder="Contoh: Dicoding Indonesia / BNSP"
                                                class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error("trainings.{$tIndex}.organizer") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error("trainings.{$tIndex}.organizer")
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>

                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                                                Tanggal Selesai <span class="text-[#B11116]">*</span>
                                            </label>
                                            <input type="date" name="trainings[{{ $tIndex }}][finished]" required
                                                value="{{ $tr['finished'] ?? '' }}"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border @error("trainings.{$tIndex}.finished") border-red-500 ring-1 ring-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            @error("trainings.{$tIndex}.finished")
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('biodata.family.create') }}"
                    class="px-6 py-3 border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold rounded-xl text-xs transition-colors cursor-pointer shadow-xs">
                    &larr; Kembali (Data Keluarga)
                </a>

                <div class="flex items-center gap-3">
                    <button type="submit" id="btnSubmit"
                        class="px-8 py-3 bg-[#B11116] hover:bg-red-800 text-white font-bold rounded-xl text-xs transition-all shadow-md hover:shadow-lg flex items-center gap-2 cursor-pointer">
                        <span id="btnText">Simpan & Lanjut ke Pengalaman</span>
                        <span id="btnLoadingText" class="hidden flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Menyimpan Data...
                        </span>
                        <svg id="btnArrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <template id="educationCardTemplate">
        <div class="education-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
            data-index="{INDEX}">
            <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                <div class="flex items-center gap-2">
                    <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 card-title-label">
                        Pendidikan Ke-{NUMBER}
                    </h3>
                </div>

                <button type="button" onclick="removeEducationCard(this)"
                    class="btn-delete-card text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all"
                    title="Hapus Pendidikan Ini">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Jenjang Pendidikan <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="hidden" name="educations[{INDEX}][edutype_id]" class="edutype-id-input">
                    <select name="educations[{INDEX}][degree_level]" required
                        onchange="toggleFacultyField(this)"
                        class="degree-level-select w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        <option value="" disabled selected>Pilih Jenjang</option>
                        @if (isset($educationTypes) && $educationTypes->isNotEmpty())
                            @foreach ($educationTypes as $etype)
                                @php
                                    $val = $etype->EDUTYPE_NAME_ID ?? $etype->EDUTYPE_NAME_EN;
                                @endphp
                                <option value="{{ $val }}" data-edutype-id="{{ $etype->EDUTYPE_ID }}">{{ $val }} ({{ $etype->EDUTYPE_NAME_EN }})</option>
                            @endforeach
                        @else
                            <option value="SMA">SMA</option>
                            <option value="STM">STM</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Sarjana">Sarjana</option>
                            <option value="Master/S2">Master/S2</option>
                            <option value="Doctor">Doctor</option>
                            <option value="Lain-lain">Lain-lain</option>
                        @endif
                    </select>
                </div>

                <div class="space-y-1.5 school-combobox-wrapper" data-field="school">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Nama Sekolah / Universitas <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                            class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                            placeholder="Ketik untuk mencari sekolah / universitas..."
                            autocomplete="off"
                            onfocus="openCombobox(this)"
                            oninput="filterCombobox(this, 'school')">

                        <input type="hidden"
                            name="educations[{INDEX}][institution_name]"
                            class="combobox-value-input"
                            required>
                        <input type="hidden"
                            name="educations[{INDEX}][school_id]"
                            class="combobox-id-input">

                        <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                            <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                onclick="selectOtherCombobox(this, 'school')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                            </div>
                            <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800"></ul>
                        </div>
                    </div>

                    <div class="manual-school-input-wrapper space-y-1.5 pt-1 hidden">
                        <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Sekolah</span>
                        <input type="text"
                            class="uppercase placeholder:normal-case manual-school-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                            placeholder="Ketik nama lengkap sekolah / universitas..."
                            oninput="syncManualValue(this, 'school')">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Kota / Kabupaten Sekolah <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative" data-city-select>
                        <input type="text" name="educations[{INDEX}][city]" required autocomplete="off"
                            role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input
                            placeholder="Ketik untuk mencari kota / kabupaten..."
                            class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        <button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota"
                            class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div data-city-select-menu
                            class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1">
                            <ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Provinsi Sekolah <span class="text-[#B11116]">*</span>
                    </label>
                    <select name="educations[{INDEX}][state]" required
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        <option value="" disabled selected>Pilih Provinsi</option>
                        @foreach ($provinces as $province)
                            <option value="{{ strtoupper($province) }}">{{ $province }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5 faculty-field-wrapper faculty-combobox-wrapper" data-field="faculty">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Fakultas <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                            class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                            placeholder="Ketik untuk mencari fakultas..."
                            autocomplete="off"
                            required
                            onfocus="openCombobox(this)"
                            oninput="filterCombobox(this, 'faculty')">

                        <input type="hidden"
                            name="educations[{INDEX}][faculty]"
                            class="combobox-value-input faculty-value-input"
                            required>
                        <input type="hidden"
                            name="educations[{INDEX}][faculty_id]"
                            class="combobox-id-input">

                        <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                            <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                onclick="selectOtherCombobox(this, 'faculty')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                            </div>
                            <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800"></ul>
                        </div>
                    </div>

                    <div class="manual-faculty-input-wrapper space-y-1.5 pt-1 hidden">
                        <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Fakultas</span>
                        <input type="text"
                            class="uppercase placeholder:normal-case manual-faculty-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                            placeholder="Ketik nama lengkap fakultas..."
                            oninput="syncManualValue(this, 'faculty')">
                    </div>
                </div>

                <div class="space-y-1.5 major-combobox-wrapper" data-field="major">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Jurusan / Program Studi <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative">
                        <input type="text"
                            class="uppercase placeholder:normal-case combobox-search-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"
                            placeholder="Ketik untuk mencari jurusan..."
                            autocomplete="off"
                            onfocus="openCombobox(this)"
                            oninput="filterCombobox(this, 'major')">

                        <input type="hidden"
                            name="educations[{INDEX}][major]"
                            class="combobox-value-input"
                            required>
                        <input type="hidden"
                            name="educations[{INDEX}][major_id]"
                            class="combobox-id-input">

                        <div class="combobox-dropdown absolute left-0 right-0 top-full mt-1.5 bg-white border border-gray-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto hidden">
                            <div class="combobox-other-option hidden p-3 bg-red-50/70 hover:bg-red-100/80 cursor-pointer border-b border-red-100 text-[#B11116] font-bold text-xs flex items-center gap-2"
                                onclick="selectOtherCombobox(this, 'major')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Lainnya / Tidak Terdaftar di List (Input Manual)</span>
                            </div>
                            <ul class="combobox-list divide-y divide-gray-50 text-sm text-gray-800"></ul>
                        </div>
                    </div>

                    <div class="manual-major-input-wrapper space-y-1.5 pt-1 hidden">
                        <span class="text-[11px] text-amber-700 bg-amber-50 px-2 py-0.5 rounded font-medium inline-block">Mode Input Manual Jurusan</span>
                        <input type="text"
                            class="uppercase placeholder:normal-case manual-major-input w-full px-4 py-2 bg-amber-50/30 rounded-xl border border-amber-300 text-gray-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none"
                            placeholder="Ketik nama lengkap jurusan / program studi..."
                            oninput="syncManualValue(this, 'major')">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        IPK / Nilai Rata-rata <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" max="100" name="educations[{INDEX}][gpa]"
                        required placeholder="Contoh: 3.75 atau 85.50"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                    <span class="text-xs text-slate-500 block">Gunakan skala 4.00 untuk PT atau 100.00 untuk SMA.</span>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Tahun Masuk <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="number" min="1970" max="{{ date('Y') }}"
                        name="educations[{INDEX}][entry_year]" required placeholder="Contoh: 2020"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                            Tahun Lulus <span class="text-[#B11116]">*</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer select-none">
                            <input type="checkbox" onchange="toggleCurrentStudy(this)"
                                class="is-current-checkbox rounded border-gray-300 text-[#B11116] focus:ring-[#B11116] w-3.5 h-3.5 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                            <span class="ml-1.5 text-xs text-gray-600 font-semibold label-current-study">Masih Studi Saat Ini</span>
                        </label>
                    </div>
                    <input type="number" min="1970" max="{{ date('Y') + 10 }}"
                        name="educations[{INDEX}][graduation_year]" required placeholder="Contoh: 2024"
                        class="graduation-year-input w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>
            </div>
        </div>
    </template>

    <template id="trainingCardTemplate">
        <div class="training-card bg-gray-50/70 rounded-2xl p-5 md:p-6 border border-gray-200 space-y-4 relative transition-all"
            data-index="{INDEX}">
            <div class="flex items-center justify-between pb-3 border-b border-gray-200/80">
                <div class="flex items-center gap-2">
                    <div class="p-1.5 bg-red-100 text-[#B11116] rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-800 training-title-label">
                        Pelatihan Ke-{NUMBER}
                    </h3>
                </div>

                <button type="button" onclick="removeTrainingCard(this)"
                    class="text-red-500 hover:text-red-700 hover:bg-red-50 p-1.5 rounded-lg transition-all"
                    title="Hapus Pelatihan Ini">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Nama Pelatihan / Sertifikasi <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="text" name="trainings[{INDEX}][training_name]" required
                        placeholder="Contoh: Fullstack Web Development"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Penyelenggara <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="text" name="trainings[{INDEX}][organizer]" required
                        placeholder="Contoh: Dicoding Indonesia / BNSP"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Tanggal Selesai <span class="text-[#B11116]">*</span>
                    </label>
                    <input type="date" name="trainings[{INDEX}][finished]" required
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                </div>
            </div>
        </div>
    </template>

    <script>
        const masterSchools = @json($schools ?? []);
        const masterMajors = @json($majors ?? []);
        const masterFaculties = @json($faculties ?? []);
        const OTHER_MASTER_IDS = {
            school: {{ \Database\Seeders\ThrmListSchoolSeeder::OTHER_EDU_ID }},
            faculty: {{ \Database\Seeders\ThrmListFacultySeeder::OTHER_FACULTY_ID }},
            major: {{ \Database\Seeders\ThrmListMajorSeeder::OTHER_MAJOR_ID }},
        };

        function goToStep(step) {
            const redirectInput = document.getElementById('redirect_step');
            if (redirectInput) {
                redirectInput.value = step;
            }

            const educationForm = document.getElementById('educationForm');
            if (educationForm) {
                if (educationForm.reportValidity && !educationForm.reportValidity()) {
                    return;
                }
                educationForm.submit();
            }
        }

        const currentYear = new Date().getFullYear();

        /* --- LOGIK UTAMA PENDIDIKAN --- */
        function isHighSchoolDegree(value) {
            const normalized = (value || '').trim().toUpperCase();
            return /\b(SMA|SMK|STM)\b/.test(normalized);
        }

        function toggleFacultyField(selectEl) {
            if (!selectEl) return;
            const card = selectEl.closest('.education-card');
            if (!card) return;
            const edutypeIdInput = card.querySelector('.edutype-id-input');
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            if (edutypeIdInput) {
                edutypeIdInput.value = selectedOption && selectedOption.dataset.edutypeId ? selectedOption.dataset.edutypeId : '';
            }
            const facultyWrapper = card.querySelector('.faculty-field-wrapper');
            if (!facultyWrapper) return;
            const searchInput = facultyWrapper.querySelector('.combobox-search-input');
            const valueInput = facultyWrapper.querySelector('.combobox-value-input');
            const idInput = facultyWrapper.querySelector('.combobox-id-input');
            const manualWrapper = facultyWrapper.querySelector('.manual-faculty-input-wrapper');
            const manualInput = facultyWrapper.querySelector('.manual-faculty-input');
            const dropdown = facultyWrapper.querySelector('.combobox-dropdown');

            if (isHighSchoolDegree(selectEl.value)) {
                facultyWrapper.classList.add('hidden');
                if (typeof exitComboboxManualMode === 'function') {
                    exitComboboxManualMode(facultyWrapper);
                }
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.required = false;
                    searchInput.setCustomValidity('');
                }
                if (valueInput) {
                    valueInput.value = '';
                    valueInput.required = false;
                }
                if (idInput) {
                    idInput.value = '';
                }
                if (manualInput) {
                    manualInput.value = '';
                    manualInput.required = false;
                }
                if (manualWrapper) manualWrapper.classList.add('hidden');
                if (dropdown) dropdown.classList.add('hidden');
                if (typeof syncComboboxActionButton === 'function') {
                    syncComboboxActionButton(facultyWrapper);
                }
            } else {
                facultyWrapper.classList.remove('hidden');
                if (searchInput) searchInput.required = true;
                if (valueInput) valueInput.required = true;
            }
        }

        function toggleCurrentStudy(checkbox) {
            const card = checkbox.closest('.education-card');
            const inputField = card.querySelector('.graduation-year-input');
            if (!inputField) return;

            if (checkbox.checked) {
                inputField.dataset.previousValue = inputField.value;
                inputField.value = currentYear;
                inputField.readOnly = true;
                inputField.classList.add('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
            } else {
                inputField.value = inputField.dataset.previousValue || '';
                inputField.readOnly = false;
                inputField.classList.remove('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
            }

            syncCurrentStudyCheckboxes();
        }

        function syncCurrentStudyCheckboxes() {
            const checkboxes = document.querySelectorAll('#educationContainer .is-current-checkbox');
            const activeCheckbox = Array.from(checkboxes).find(cb => cb.checked);

            checkboxes.forEach(cb => {
                const label = cb.closest('label').querySelector('.label-current-study');
                if (activeCheckbox) {
                    if (cb !== activeCheckbox) {
                        cb.disabled = true;
                        if (label) label.classList.add('text-gray-400');
                    } else {
                        cb.disabled = false;
                        if (label) label.classList.remove('text-gray-400');
                    }
                } else {
                    cb.disabled = false;
                    if (label) label.classList.remove('text-gray-400');
                }
            });
        }

        function addEducationCard() {
            const container = document.getElementById('educationContainer');
            const template = document.getElementById('educationCardTemplate').innerHTML;
            const currentCards = container.querySelectorAll('.education-card').length;

            const newCardHtml = template
                .replace(/{INDEX}/g, currentCards)
                .replace(/{NUMBER}/g, currentCards + 1);

            container.insertAdjacentHTML('beforeend', newCardHtml);
            const insertedCard = container.lastElementChild;
            if (insertedCard) {
                toggleFacultyField(insertedCard.querySelector('.degree-level-select'));
            }
            reindexEducationCards();
        }

        function removeEducationCard(button) {
            const card = button.closest('.education-card');
            if (card) {
                card.remove();
                reindexEducationCards();
            }
        }

        function reindexEducationCards() {
            const cards = document.querySelectorAll('#educationContainer .education-card');
            cards.forEach((card, idx) => {
                card.setAttribute('data-index', idx);

                const titleLabel = card.querySelector('.card-title-label');
                if (titleLabel) {
                    titleLabel.textContent = idx === 0 ? 'Pendidikan Terakhir' : `Pendidikan Ke-${idx + 1}`;
                }

                const deleteBtn = card.querySelector('.btn-delete-card');
                if (deleteBtn) {
                    if (idx === 0) {
                        deleteBtn.classList.add('hidden');
                    } else {
                        deleteBtn.classList.remove('hidden');
                    }
                }

                const inputs = card.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/educations\[\d+\]/, `educations[${idx}]`);
                    }
                });
            });

            syncCurrentStudyCheckboxes();
        }

        function addTrainingCard() {
            const container = document.getElementById('trainingContainer');
            const template = document.getElementById('trainingCardTemplate').innerHTML;
            const emptyNotice = document.getElementById('emptyTrainingNotice');
            if (emptyNotice) emptyNotice.remove();

            const currentCards = container.querySelectorAll('.training-card').length;

            const newCardHtml = template
                .replace(/{INDEX}/g, currentCards)
                .replace(/{NUMBER}/g, currentCards + 1);

            container.insertAdjacentHTML('beforeend', newCardHtml);
            reindexTrainingCards();
        }

        function removeTrainingCard(button) {
            const card = button.closest('.training-card');
            if (card) {
                card.remove();
                reindexTrainingCards();
            }
        }

        function reindexTrainingCards() {
            const cards = document.querySelectorAll('#trainingContainer .training-card');
            cards.forEach((card, idx) => {
                card.setAttribute('data-index', idx);

                const titleLabel = card.querySelector('.training-title-label');
                if (titleLabel) {
                    titleLabel.textContent = `Pelatihan Ke-${idx + 1}`;
                }

                const inputs = card.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace(/trainings\[\d+\]/, `trainings[${idx}]`);
                    }
                });
            });
        }

        /* --- COMBOBOX AUTOCOMPLETE & OTHER LOGIC (SELARAS DENGAN CITY-SELECT IMK) --- */
        function normalizeSearchText(str) {
            return (str || '')
                .toLowerCase()
                .replace(/["'’`]/g, '')
                .replace(/ss/g, 's')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function escapeComboboxHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function getComboboxMeta(type) {
            if (type === 'school') {
                return { items: masterSchools, nameProp: 'EDU_NAME', idProp: 'EDU_ID', label: 'Sekolah / Universitas' };
            }
            if (type === 'faculty') {
                return { items: masterFaculties, nameProp: 'FACULTY_NAME', idProp: 'FACULTY_ID', label: 'Fakultas' };
            }
            return { items: masterMajors, nameProp: 'MAJOR_NAME', idProp: 'MAJOR_ID', label: 'Jurusan' };
        }

        function ensureComboboxFeedbackSlot(wrapper) {
            const rel = wrapper.querySelector('.relative');
            if (!rel) return null;
            let slot = rel.nextElementSibling;
            if (!slot || !slot.hasAttribute('data-combobox-feedback')) {
                slot = document.createElement('div');
                slot.setAttribute('data-combobox-feedback', '1');
                slot.className = 'mt-1.5 hidden';
                rel.insertAdjacentElement('afterend', slot);
            }
            return slot;
        }

        function syncComboboxActionButton(wrapper) {
            const rel = wrapper.querySelector('.relative');
            const input = wrapper.querySelector('.combobox-search-input');
            if (!rel || !input) return;

            input.classList.add('pr-10');
            let btn = rel.querySelector('[data-combobox-action]');
            if (!btn) {
                btn = document.createElement('button');
                btn.type = 'button';
                btn.tabIndex = -1;
                btn.setAttribute('data-combobox-action', '1');
                btn.className = 'absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer';
                btn.innerHTML = `
                    <svg class="w-4 h-4" data-cb-icon-search fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.35-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
                    </svg>
                    <svg class="w-4 h-4 hidden" data-cb-icon-clear fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                `;
                rel.appendChild(btn);
            }

            const hasValue = input.value.trim().length > 0;
            btn.querySelector('[data-cb-icon-search]')?.classList.toggle('hidden', hasValue);
            btn.querySelector('[data-cb-icon-clear]')?.classList.toggle('hidden', !hasValue);
            btn.setAttribute('aria-label', hasValue ? 'Hapus isian' : 'Ketik untuk mencari');
            btn.setAttribute('title', hasValue ? 'Hapus isian' : 'Ketik untuk mencari');
        }

        function clearComboboxInvalidState(wrapper) {
            const input = wrapper.querySelector('.combobox-search-input');
            if (!input) return;
            input.setCustomValidity('');
            input.removeAttribute('aria-invalid');
            input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
            if (wrapper.dataset.comboboxMode !== 'manual') {
                input.classList.add('border-gray-300');
                const slot = wrapper.querySelector('[data-combobox-feedback]');
                if (slot) {
                    slot.classList.add('hidden');
                    slot.innerHTML = '';
                }
            }
        }

        function setComboboxInvalidState(wrapper, message) {
            const input = wrapper.querySelector('.combobox-search-input');
            if (!input) return;
            input.setCustomValidity(message);
            input.setAttribute('aria-invalid', 'true');
            input.classList.add('border-red-500', 'ring-1', 'ring-red-500');
            input.classList.remove('border-gray-300', 'border-amber-400', 'bg-amber-50/30');

            const slot = ensureComboboxFeedbackSlot(wrapper);
            if (slot) {
                slot.classList.remove('hidden');
                slot.innerHTML = `
                    <p role="alert" class="text-xs font-medium text-red-600 flex items-start gap-1.5 leading-snug">
                        <svg class="w-3.5 h-3.5 shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span>${escapeComboboxHtml(message)}</span>
                    </p>
                `;
            }
        }

        function enterComboboxManualMode(wrapper, type, valueText) {
            const searchInput = wrapper.querySelector('.combobox-search-input');
            const valInput = wrapper.querySelector('.combobox-value-input');
            const idInput = wrapper.querySelector('.combobox-id-input');
            const dropdown = wrapper.querySelector('.combobox-dropdown');
            const cleanVal = (valueText ?? searchInput?.value ?? '').trim().toUpperCase();

            wrapper.dataset.comboboxMode = 'manual';
            if (searchInput) {
                searchInput.value = cleanVal;
                searchInput.setCustomValidity('');
                searchInput.removeAttribute('aria-invalid');
                searchInput.classList.remove('border-red-500', 'ring-1', 'ring-red-500', 'border-gray-300', 'bg-gray-100', 'text-gray-500');
                searchInput.classList.add('border-amber-400', 'bg-amber-50/30');
            }
            if (valInput) valInput.value = cleanVal;
            if (idInput) idInput.value = OTHER_MASTER_IDS[type] ?? '';
            if (dropdown) dropdown.classList.add('hidden');

            const slot = ensureComboboxFeedbackSlot(wrapper);
            if (slot) {
                slot.classList.remove('hidden');
                slot.innerHTML = `
                    <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 border border-amber-200 px-2 py-0.5 text-xs font-medium text-amber-800">
                        Input Manual (Tidak Terdaftar di Master)
                    </span>
                `;
            }
            syncComboboxActionButton(wrapper);
        }

        function exitComboboxManualMode(wrapper) {
            const searchInput = wrapper.querySelector('.combobox-search-input');
            wrapper.dataset.comboboxMode = 'list';
            if (searchInput) {
                searchInput.classList.remove('border-amber-400', 'bg-amber-50/30', 'bg-gray-100', 'text-gray-500');
                searchInput.classList.add('border-gray-300');
            }
            clearComboboxInvalidState(wrapper);
        }

        function validateComboboxWrapper(wrapper) {
            if (!wrapper || wrapper.classList.contains('hidden')) return true;
            const type = wrapper.dataset.field;
            if (!type) return true;

            const searchInput = wrapper.querySelector('.combobox-search-input');
            const valInput = wrapper.querySelector('.combobox-value-input');
            const idInput = wrapper.querySelector('.combobox-id-input');
            if (!searchInput) return true;

            const raw = searchInput.value.trim();
            if (raw === '') {
                clearComboboxInvalidState(wrapper);
                if (valInput) valInput.value = '';
                if (idInput) idInput.value = '';
                return true;
            }

            if (wrapper.dataset.comboboxMode === 'manual') {
                const upper = raw.toUpperCase();
                searchInput.value = upper;
                if (valInput) valInput.value = upper;
                if (idInput) idInput.value = OTHER_MASTER_IDS[type] ?? '';
                searchInput.setCustomValidity('');
                return true;
            }

            const { items, nameProp, idProp, label } = getComboboxMeta(type);
            const normRaw = normalizeSearchText(raw);
            const matched = items.find(i => normalizeSearchText(i[nameProp]) === normRaw);
            if (matched) {
                const matchedName = matched[nameProp] || '';
                searchInput.value = matchedName;
                if (valInput) valInput.value = matchedName;
                if (idInput) idInput.value = matched[idProp] ?? '';
                clearComboboxInvalidState(wrapper);
                return true;
            }

            setComboboxInvalidState(wrapper, `Pilih ${label} dari daftar, atau klik opsi "Gunakan ... (Input Manual)".`);
            return false;
        }

        function openCombobox(input) {
            const wrapper = input.closest('[data-field]');
            closeAllComboboxes(wrapper);
            if (wrapper) {
                syncComboboxActionButton(wrapper);
                const type = wrapper.dataset.field;
                const dropdown = wrapper.querySelector('.combobox-dropdown');
                if (type && dropdown && dropdown.classList.contains('hidden') && input.value.trim() !== '' && wrapper.dataset.comboboxMode !== 'manual') {
                    filterCombobox(input, type);
                }
            }
        }

        function closeAllComboboxes(exceptWrapper = null) {
            document.querySelectorAll('[data-field]').forEach(w => {
                if (w === exceptWrapper) return;
                const dd = w.querySelector('.combobox-dropdown');
                const wasOpen = dd && !dd.classList.contains('hidden');
                if (dd) dd.classList.add('hidden');
                if (wasOpen) {
                    validateComboboxWrapper(w);
                }
            });
        }

        document.addEventListener('click', function(e) {
            const actionBtn = e.target.closest('[data-combobox-action]');
            if (actionBtn) {
                const wrapper = actionBtn.closest('[data-field]');
                if (!wrapper) return;
                const searchInput = wrapper.querySelector('.combobox-search-input');
                const valInput = wrapper.querySelector('.combobox-value-input');
                const idInput = wrapper.querySelector('.combobox-id-input');
                const dropdown = wrapper.querySelector('.combobox-dropdown');
                if (!searchInput) return;

                if (searchInput.value.trim().length > 0) {
                    searchInput.value = '';
                    if (valInput) valInput.value = '';
                    if (idInput) idInput.value = '';
                    if (wrapper.dataset.comboboxMode === 'manual') {
                        exitComboboxManualMode(wrapper);
                    } else {
                        clearComboboxInvalidState(wrapper);
                    }
                    if (dropdown) dropdown.classList.add('hidden');
                    syncComboboxActionButton(wrapper);
                }
                searchInput.focus();
                return;
            }

            if (!e.target.closest('[data-field]')) {
                closeAllComboboxes();
            }
        });

        document.addEventListener('mousedown', function(e) {
            if (e.target.closest('.combobox-dropdown')) {
                e.preventDefault();
            }
        });

        document.addEventListener('focusout', function(e) {
            const input = e.target.closest('.combobox-search-input');
            if (!input) return;
            const wrapper = input.closest('[data-field]');
            if (!wrapper) return;
            setTimeout(function() {
                if (!wrapper.contains(document.activeElement)) {
                    const dd = wrapper.querySelector('.combobox-dropdown');
                    if (dd) dd.classList.add('hidden');
                    validateComboboxWrapper(wrapper);
                }
            }, 150);
        });

        function filterCombobox(input, type) {
            const wrapper = input.closest('[data-field]');
            const dropdown = wrapper.querySelector('.combobox-dropdown');
            const otherOption = wrapper.querySelector('.combobox-other-option');
            const listEl = wrapper.querySelector('.combobox-list');
            const valInput = wrapper.querySelector('.combobox-value-input');
            const idInput = wrapper.querySelector('.combobox-id-input');

            if (wrapper.dataset.comboboxMode === 'manual') {
                exitComboboxManualMode(wrapper);
            } else {
                clearComboboxInvalidState(wrapper);
            }
            syncComboboxActionButton(wrapper);

            const queryRaw = input.value.trim();
            const queryNorm = normalizeSearchText(queryRaw);
            const queryWords = queryNorm.split(/\s+/).filter(Boolean);
            const { items, nameProp, idProp, label } = getComboboxMeta(type);

            valInput.value = input.value;
            if (idInput) idInput.value = '';
            if (otherOption) otherOption.classList.add('hidden');

            if (!queryNorm) {
                listEl.innerHTML = '';
                dropdown.classList.add('hidden');
                return;
            }

            const filtered = items.filter(item => {
                const normName = normalizeSearchText(item[nameProp] || '');
                if (type === 'school' || type === 'faculty') {
                    return normName.includes(queryNorm);
                }
                return queryWords.every(word => normName.includes(word));
            }).slice(0, 50);

            listEl.innerHTML = '';

            if (filtered.length === 0) {
                const emptyLi = document.createElement('li');
                emptyLi.className = 'px-3.5 py-2.5 text-xs text-slate-500';
                emptyLi.textContent = `${label} tidak ditemukan di daftar master.`;
                listEl.appendChild(emptyLi);
            } else {
                filtered.forEach(item => {
                    const name = item[nameProp] || '';
                    const itemId = item[idProp] ?? '';
                    const isSelected = normalizeSearchText(name) === queryNorm;
                    const li = document.createElement('li');
                    li.className = `px-3.5 py-2 hover:bg-red-50 hover:text-[#B11116] cursor-pointer transition-colors text-xs sm:text-sm flex items-center justify-between ${isSelected ? 'bg-red-50 text-[#B11116] font-semibold' : 'text-slate-700'}`;
                    li.innerHTML = `<span>${escapeComboboxHtml(name)}</span>${isSelected ? '<svg class="w-4 h-4 text-[#B11116] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>' : ''}`;
                    li.addEventListener('mousedown', function(e) {
                        e.preventDefault();
                    });
                    li.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        selectItemCombobox(this, name, type, itemId);
                    });
                    listEl.appendChild(li);
                });
            }

            const manualLi = document.createElement('li');
            manualLi.className = 'border-t border-slate-100 sticky bottom-0 bg-white';
            manualLi.innerHTML = `
                <button type="button" class="w-full text-left px-3.5 py-2.5 text-xs font-semibold text-[#B11116] bg-red-50/60 hover:bg-red-50 flex items-center gap-2 transition-colors cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Gunakan "${escapeComboboxHtml(queryRaw.toUpperCase())}" (Input Manual)</span>
                </button>
            `;
            manualLi.addEventListener('mousedown', function(e) {
                e.preventDefault();
            });
            manualLi.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                enterComboboxManualMode(wrapper, type, queryRaw);
            });
            listEl.appendChild(manualLi);

            dropdown.classList.remove('hidden');
        }

        function selectItemCombobox(el, name, type, itemId = '') {
            const wrapper = el.closest('[data-field]');
            const searchInput = wrapper.querySelector('.combobox-search-input');
            const valInput = wrapper.querySelector('.combobox-value-input');
            const idInput = wrapper.querySelector('.combobox-id-input');
            const dropdown = wrapper.querySelector('.combobox-dropdown');

            exitComboboxManualMode(wrapper);
            searchInput.value = name;
            valInput.value = name;
            if (idInput) idInput.value = itemId;
            if (dropdown) dropdown.classList.add('hidden');
            syncComboboxActionButton(wrapper);
        }

        function selectOtherCombobox(el, type) {
            const wrapper = el.closest('[data-field]');
            const searchInput = wrapper.querySelector('.combobox-search-input');
            enterComboboxManualMode(wrapper, type, searchInput ? searchInput.value : '');
        }

        function syncManualValue(input, type) {
            const wrapper = input.closest('[data-field]');
            const valInput = wrapper.querySelector('.combobox-value-input');
            valInput.value = input.value.trim();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const educationForm = document.getElementById('educationForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const btnLoadingText = document.getElementById('btnLoadingText');
            const btnArrow = document.getElementById('btnArrow');

            if (educationForm) {
                educationForm.addEventListener('submit', function(e) {
                    let firstInvalid = null;
                    educationForm.querySelectorAll('[data-field]').forEach(function(wrapper) {
                        if (!validateComboboxWrapper(wrapper) && !firstInvalid) {
                            firstInvalid = wrapper.querySelector('.combobox-search-input');
                        }
                    });

                    if (firstInvalid) {
                        e.preventDefault();
                        firstInvalid.focus();
                        firstInvalid.reportValidity();
                        return false;
                    }

                    if (btnSubmit) {
                        btnSubmit.disabled = true;
                        if (btnText) btnText.classList.add('hidden');
                        if (btnArrow) btnArrow.classList.add('hidden');
                        if (btnLoadingText) btnLoadingText.classList.remove('hidden');
                    }
                });
            }

            syncCurrentStudyCheckboxes();

            document.querySelectorAll('.education-card').forEach(card => {
                toggleFacultyField(card.querySelector('.degree-level-select'));

                ['school', 'major', 'faculty'].forEach(type => {
                    const wrapper = card.querySelector(`[data-field="${type}"]`);
                    if (!wrapper) return;
                    const valInput = wrapper.querySelector('.combobox-value-input');
                    const searchInput = wrapper.querySelector('.combobox-search-input');
                    const val = (valInput.value || '').trim();

                    if (val) {
                        const { items, nameProp } = getComboboxMeta(type);
                        const found = items.some(i => normalizeSearchText(i[nameProp]) === normalizeSearchText(val));
                        if (!found) {
                            enterComboboxManualMode(wrapper, type, val);
                        } else {
                            if (searchInput) searchInput.value = val;
                            syncComboboxActionButton(wrapper);
                        }
                    } else {
                        syncComboboxActionButton(wrapper);
                    }
                });
            });
        });
    </script>
@endsection
