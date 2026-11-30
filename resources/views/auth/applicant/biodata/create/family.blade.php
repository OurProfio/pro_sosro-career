@extends('auth.applicant.layouts.index')

@section('title', 'Data Keluarga Pelamar')

@section('content')
    <div class="py-8 md:py-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto font-figtree">
        <div class="mb-6 flex items-center justify-end">
            <span class="text-xs font-medium text-gray-400">Langkah 2 dari 4</span>
        </div>

        <x-biodata-stepper :current="2" />

        @php
            $father = $families->firstWhere('relationship', 'father');
            $mother = $families->firstWhere('relationship', 'mother');
            $spouse = $families->firstWhere('relationship', 'spouse');
            $fatherInLaw = $families->firstWhere('relationship', 'father_in_law');
            $motherInLaw = $families->firstWhere('relationship', 'mother_in_law');
            $existingSiblings = $families->where('relationship', 'sibling')->values();
            $existingChildren = $families->where('relationship', 'child')->values();

            $oldSiblings = old('families.siblings');
            if ($oldSiblings === null && $existingSiblings->isNotEmpty()) {
                $oldSiblings = [];
                foreach ($existingSiblings as $idx => $sib) {
                    $oldSiblings[$idx + 1] = [
                        'name' => $sib->name,
                        'gender' => $sib->gender,
                        'status' => $sib->status === 'deceased' ? 'deceased' : 'alive',
                        'marital_status' => $sib->marital_status ?? ($sib->status === 'divorced' ? 'divorced' : ''),
                        'place_of_birth' => $sib->place_of_birth,
                        'date_of_birth' => $sib->date_of_birth ? \Carbon\Carbon::parse($sib->date_of_birth)->format('Y-m-d') : '',
                        'education' => $sib->edutype_id ? (string) $sib->edutype_id : $sib->education,
                        'work' => $sib->work,
                        'address' => $sib->address ?? '',
                        'phone_number' => $sib->phone_number,
                    ];
                }
            }

            $oldChildren = old('families.children');
            if ($oldChildren === null && $existingChildren->isNotEmpty()) {
                $oldChildren = [];
                foreach ($existingChildren as $cIdx => $c) {
                    $oldChildren[$cIdx + 1] = [
                        'name' => $c->name,
                        'gender' => $c->gender,
                        'status' => $c->status === 'deceased' ? 'deceased' : 'alive',
                        'marital_status' => $c->marital_status ?? ($c->status === 'divorced' ? 'divorced' : ''),
                        'place_of_birth' => $c->place_of_birth,
                        'date_of_birth' => $c->date_of_birth ? \Carbon\Carbon::parse($c->date_of_birth)->format('Y-m-d') : '',
                        'education' => $c->edutype_id ? (string) $c->edutype_id : $c->education,
                        'work' => $c->work,
                        'address' => $c->address ?? '',
                        'phone_number' => $c->phone_number,
                    ];
                }
            }
        @endphp

        <form action="{{ route('biodata.family.store') }}" method="POST" id="familyForm" novalidate>
            @csrf
            <input type="hidden" name="redirect_step" id="redirect_step" value="education">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 sm:p-10 space-y-10">

                    <header class="pb-4 border-b border-gray-100">
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                            Data <span class="text-[#B11116]">Keluarga</span>
                        </h1>
                        <p class="text-gray-500 text-sm mt-1">
                            Lengkapi data keluarga kandung dan keluarga inti Anda secara benar.
                        </p>
                    </header>

                    @php
                        $isMarriedOrHasNuclear = in_array(auth()->user()->applicant->marital_status ?? 'single', [
                            'married',
                            'divorced',
                            'widowed',
                        ]);
                    @endphp

                    @if ($isMarriedOrHasNuclear)
                        <section class="space-y-6">
                            <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                                <div class="p-2 bg-red-50 text-[#B11116] rounded-xl">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-gray-900">Keluarga Inti (Pasangan & Anak)</h2>
                                    <p class="text-xs text-gray-500">Terdeteksi status pernikahan Anda. Harap lengkapi data
                                        pasangan dan anak (jika ada).</p>
                                </div>
                            </div>

                            <div class="bg-gray-50/70 rounded-2xl p-5 border border-gray-200 space-y-4">
                                <h3
                                    class="text-xs font-bold text-[#B11116] uppercase tracking-wider flex items-center gap-2">
                                    <span>Data Suami / Istri</span>
                                    <span class="text-[#B11116]">*</span>
                                </h3>
                                <input type="hidden" name="families[spouse][family_type]" value="nuclear">
                                <input type="hidden" name="families[spouse][relationship]" value="spouse">

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama
                                            Lengkap Pasangan <span class="text-[#B11116]">*</span></label>
                                        <input type="text" name="families[spouse][name]" required
                                            value="{{ old('families.spouse.name', $spouse?->name) }}"
                                            placeholder="Nama Lengkap Suami / Istri"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.name') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error('families.spouse.name')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status
                                            Pernikahan <span class="text-[#B11116]">*</span></label>
                                        @php
                                            $spouseMaritalStatus = old('families.spouse.marital_status', $spouse?->marital_status ?? ($spouse?->status === 'divorced' ? 'divorced' : ''));
                                        @endphp
                                        <select name="families[spouse][marital_status]" required
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="" disabled {{ $spouseMaritalStatus !== '' ? '' : 'selected' }}>Pilih Status Pernikahan</option>
                                            <option value="single" {{ $spouseMaritalStatus === 'single' ? 'selected' : '' }}>Single</option>
                                            <option value="married" {{ $spouseMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                            <option value="divorced" {{ $spouseMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                            <option value="widowed" {{ $spouseMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                        </select>
                                        @error('families.spouse.marital_status')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi
                                            <span class="text-[#B11116]">*</span></span>
                                        @php
                                            $spouseStatus = old('families.spouse.status', $spouse?->status === 'deceased' ? 'deceased' : 'alive');
                                        @endphp
                                        <div class="grid grid-cols-2 gap-3">
                                            <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                <input type="radio" name="families[spouse][status]" value="alive" required {{ $spouseStatus === 'alive' ? 'checked' : '' }}
                                                    class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                <span>Hidup</span>
                                            </label>
                                            <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                <input type="radio" name="families[spouse][status]" value="deceased" required {{ $spouseStatus === 'deceased' ? 'checked' : '' }}
                                                    class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                <span>Meninggal</span>
                                            </label>
                                        </div>
                                        @error('families.spouse.status')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat
                                            Lahir <span class="text-[#B11116]">*</span></label>
                                        <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[spouse][place_of_birth]" required
                                            value="{{ old('families.spouse.place_of_birth', $spouse?->place_of_birth) }}"
                                            placeholder="Kota Lahir Pasangan"
                                            class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border @error('families.spouse.place_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                        @error('families.spouse.place_of_birth')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal
                                            Lahir <span class="text-[#B11116]">*</span></label>
                                        <input type="date" name="families[spouse][date_of_birth]" required
                                            max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                            value="{{ old('families.spouse.date_of_birth', $spouse?->date_of_birth ? \Carbon\Carbon::parse($spouse->date_of_birth)->format('Y-m-d') : '') }}"
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.date_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error('families.spouse.date_of_birth')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan
                                            Terakhir <span class="text-[#B11116]">*</span></label>
                                        @php
                                            $spouseEdu = (string) old('families.spouse.education', $spouse?->edutype_id ? (string) $spouse->edutype_id : ($spouse?->education ?? ''));
                                        @endphp
                                        <select name="families[spouse][education]" required
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.education') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                            <option value="" disabled {{ $spouseEdu !== '' ? '' : 'selected' }}>Pilih Pendidikan Terakhir</option>
                                            @foreach ($educations as $edu)
                                                @php
                                                    $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                                @endphp
                                                <option value="{{ $edu->EDUTYPE_ID }}" {{ $spouseEdu === (string) $edu->EDUTYPE_ID || strcasecmp($spouseEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error('families.spouse.education')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5">
                                        <label
                                            class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan
                                            <span class="text-[#B11116]">*</span></label>
                                        <input type="text" name="families[spouse][work]" required
                                            value="{{ old('families.spouse.work', $spouse?->work) }}" placeholder="Pekerjaan Pasangan"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.work') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error('families.spouse.work')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No.
                                            Telepon / WA <span class="text-[#B11116]">*</span></label>
                                        <input type="tel" name="families[spouse][phone_number]" required
                                            inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                            value="{{ old('families.spouse.phone_number', $spouse?->phone_number) }}"
                                            placeholder="Contoh: 081234567890"
                                            class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.phone_number') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        @error('families.spouse.phone_number')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                    <div class="space-y-1.5 md:col-span-2">
                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                        <textarea name="families[spouse][address]" rows="2"
                                            placeholder="Alamat tempat tinggal pasangan saat ini"
                                            class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.spouse.address') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ old('families.spouse.address', $spouse?->address) }}</textarea>
                                        @error('families.spouse.address')
                                            <x-input-error :message="$message" />
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50/70 rounded-2xl p-5 border border-gray-200 space-y-6">
                                <div class="border-b border-gray-200/80 pb-3">
                                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                                        <span>Data Orang Tua Mertua</span>
                                        <span class="text-xs font-normal text-slate-500 capitalize">(Opsional)</span>
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Isi data ayah mertua dan ibu mertua jika berkenan.</p>
                                </div>

                                <div class="space-y-4">
                                    <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Ayah Mertua
                                    </h4>
                                    <input type="hidden" name="families[father_in_law][family_type]" value="nuclear">
                                    <input type="hidden" name="families[father_in_law][relationship]" value="father_in_law">
                                    <input type="hidden" name="families[father_in_law][gender]" value="l">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap Ayah Mertua</label>
                                            <input type="text" name="families[father_in_law][name]"
                                                value="{{ old('families.father_in_law.name', $fatherInLaw?->name) }}"
                                                placeholder="Nama Lengkap Ayah Mertua"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan</label>
                                            @php
                                                $filMaritalStatus = old('families.father_in_law.marital_status', $fatherInLaw?->marital_status ?? ($fatherInLaw?->status === 'divorced' ? 'divorced' : ''));
                                            @endphp
                                            <select name="families[father_in_law][marital_status]"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father_in_law.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                <option value="" {{ $filMaritalStatus !== '' ? '' : 'selected' }}>Pilih Status Pernikahan</option>
                                                <option value="married" {{ $filMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                                <option value="divorced" {{ $filMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                                <option value="widowed" {{ $filMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                            </select>
                                            @error('families.father_in_law.marital_status')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1.5">
                                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi</span>
                                            @php
                                                $filStatus = old('families.father_in_law.status', $fatherInLaw?->status === 'deceased' ? 'deceased' : 'alive');
                                            @endphp
                                            <div class="grid grid-cols-2 gap-3">
                                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.father_in_law.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                    <input type="radio" name="families[father_in_law][status]" value="alive" {{ $filStatus === 'alive' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                    <span>Hidup</span>
                                                </label>
                                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.father_in_law.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                    <input type="radio" name="families[father_in_law][status]" value="deceased" {{ $filStatus === 'deceased' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                    <span>Meninggal</span>
                                                </label>
                                            </div>
                                            @error('families.father_in_law.status')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                                            <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[father_in_law][place_of_birth]"
                                                value="{{ old('families.father_in_law.place_of_birth', $fatherInLaw?->place_of_birth) }}"
                                                placeholder="Kota Lahir"
                                                class="w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                                            <input type="date" name="families[father_in_law][date_of_birth]"
                                                max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                                value="{{ old('families.father_in_law.date_of_birth', $fatherInLaw?->date_of_birth ? \Carbon\Carbon::parse($fatherInLaw->date_of_birth)->format('Y-m-d') : '') }}"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan Terakhir</label>
                                            @php
                                                $filEdu = (string) old('families.father_in_law.education', $fatherInLaw?->edutype_id ? (string) $fatherInLaw->edutype_id : ($fatherInLaw?->education ?? ''));
                                            @endphp
                                            <select name="families[father_in_law][education]"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                <option value="" {{ $filEdu !== '' ? '' : 'selected' }}>Pilih Pendidikan (Opsional)</option>
                                                @foreach ($educations as $edu)
                                                    @php
                                                        $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                                    @endphp
                                                    <option value="{{ $edu->EDUTYPE_ID }}" {{ $filEdu === (string) $edu->EDUTYPE_ID || strcasecmp($filEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                                            <input type="text" name="families[father_in_law][work]"
                                                value="{{ old('families.father_in_law.work', $fatherInLaw?->work) }}"
                                                placeholder="Pekerjaan Ayah Mertua"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA</label>
                                            <input type="tel" name="families[father_in_law][phone_number]"
                                                inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                value="{{ old('families.father_in_law.phone_number', $fatherInLaw?->phone_number) }}"
                                                placeholder="Contoh: 081234567890 (atau isi 0 jika tidak ada)"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                            <textarea name="families[father_in_law][address]" rows="2"
                                                placeholder="Alamat tempat tinggal ayah mertua"
                                                class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ old('families.father_in_law.address', $fatherInLaw?->address) }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-gray-200/70 pt-4 space-y-4">
                                    <h4 class="text-xs font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                        Ibu Mertua
                                    </h4>
                                    <input type="hidden" name="families[mother_in_law][family_type]" value="nuclear">
                                    <input type="hidden" name="families[mother_in_law][relationship]" value="mother_in_law">
                                    <input type="hidden" name="families[mother_in_law][gender]" value="p">

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap Ibu Mertua</label>
                                            <input type="text" name="families[mother_in_law][name]"
                                                value="{{ old('families.mother_in_law.name', $motherInLaw?->name) }}"
                                                placeholder="Nama Lengkap Ibu Mertua"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan</label>
                                            @php
                                                $milMaritalStatus = old('families.mother_in_law.marital_status', $motherInLaw?->marital_status ?? ($motherInLaw?->status === 'divorced' ? 'divorced' : ''));
                                            @endphp
                                            <select name="families[mother_in_law][marital_status]"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother_in_law.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                <option value="" {{ $milMaritalStatus !== '' ? '' : 'selected' }}>Pilih Status Pernikahan</option>
                                                <option value="married" {{ $milMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                                <option value="divorced" {{ $milMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                                <option value="widowed" {{ $milMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                            </select>
                                            @error('families.mother_in_law.marital_status')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1.5">
                                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi</span>
                                            @php
                                                $milStatus = old('families.mother_in_law.status', $motherInLaw?->status === 'deceased' ? 'deceased' : 'alive');
                                            @endphp
                                            <div class="grid grid-cols-2 gap-3">
                                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.mother_in_law.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                    <input type="radio" name="families[mother_in_law][status]" value="alive" {{ $milStatus === 'alive' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                    <span>Hidup</span>
                                                </label>
                                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.mother_in_law.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                    <input type="radio" name="families[mother_in_law][status]" value="deceased" {{ $milStatus === 'deceased' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                    <span>Meninggal</span>
                                                </label>
                                            </div>
                                            @error('families.mother_in_law.status')
                                                <x-input-error :message="$message" />
                                            @enderror
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                                            <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[mother_in_law][place_of_birth]"
                                                value="{{ old('families.mother_in_law.place_of_birth', $motherInLaw?->place_of_birth) }}"
                                                placeholder="Kota Lahir"
                                                class="w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                                            <input type="date" name="families[mother_in_law][date_of_birth]"
                                                max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                                value="{{ old('families.mother_in_law.date_of_birth', $motherInLaw?->date_of_birth ? \Carbon\Carbon::parse($motherInLaw->date_of_birth)->format('Y-m-d') : '') }}"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan Terakhir</label>
                                            @php
                                                $milEdu = (string) old('families.mother_in_law.education', $motherInLaw?->edutype_id ? (string) $motherInLaw->edutype_id : ($motherInLaw?->education ?? ''));
                                            @endphp
                                            <select name="families[mother_in_law][education]"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                <option value="" {{ $milEdu !== '' ? '' : 'selected' }}>Pilih Pendidikan (Opsional)</option>
                                                @foreach ($educations as $edu)
                                                    @php
                                                        $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                                    @endphp
                                                    <option value="{{ $edu->EDUTYPE_ID }}" {{ $milEdu === (string) $edu->EDUTYPE_ID || strcasecmp($milEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                                            <input type="text" name="families[mother_in_law][work]"
                                                value="{{ old('families.mother_in_law.work', $motherInLaw?->work) }}"
                                                placeholder="Pekerjaan Ibu Mertua"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA</label>
                                            <input type="tel" name="families[mother_in_law][phone_number]"
                                                inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                value="{{ old('families.mother_in_law.phone_number', $motherInLaw?->phone_number) }}"
                                                placeholder="Contoh: 081234567890 (atau isi 0 jika tidak ada)"
                                                class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                            <textarea name="families[mother_in_law][address]" rows="2"
                                                placeholder="Alamat tempat tinggal ibu mertua"
                                                class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ old('families.mother_in_law.address', $motherInLaw?->address) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4 pt-2">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">Data Anak
                                            (Maksimal 3)</h3>
                                        <p class="text-xs text-gray-500">Tambahkan informasi anak kandung Anda jika ada.
                                        </p>
                                    </div>
                                    <button type="button" id="btnAddChild" onclick="addChildRow()"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-[#B11116] rounded-xl text-xs font-bold transition-all active:scale-95 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                        Tambah Anak
                                    </button>
                                </div>

                                <div id="childrenContainer" class="space-y-4">
                                    @if (!empty($oldChildren))
                                        @foreach ($oldChildren as $cIndex => $child)
                                            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4 relative group" id="child_row_{{ $cIndex }}">
                                                <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                                                    <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Anak Ke-{{ $loop->iteration }}</span>
                                                    <button type="button" onclick="removeRow('child_row_{{ $cIndex }}', true)" class="text-red-500 hover:text-red-700 text-xs font-bold flex items-center gap-1 cursor-pointer">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                                <input type="hidden" name="families[children][{{ $cIndex }}][family_type]" value="nuclear">
                                                <input type="hidden" name="families[children][{{ $cIndex }}][relationship]" value="child">

                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap Anak</label>
                                                        <input type="text" name="families[children][{{ $cIndex }}][name]" required value="{{ $child['name'] ?? '' }}" placeholder="Nama Lengkap Anak" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        @error('families.children.'.$cIndex.'.name')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Kelamin <span class="text-[#B11116]">*</span></label>
                                                        <select name="families[children][{{ $cIndex }}][gender]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                            <option value="" disabled {{ empty($child['gender']) ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                                                            <option value="l" {{ ($child['gender'] ?? '') === 'l' ? 'selected' : '' }}>Laki-Laki (L)</option>
                                                            <option value="p" {{ ($child['gender'] ?? '') === 'p' ? 'selected' : '' }}>Perempuan (P)</option>
                                                        </select>
                                                        @error('families.children.'.$cIndex.'.gender')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                                                        @php
                                                            $childMaritalStatus = $child['marital_status'] ?? '';
                                                        @endphp
                                                        <select name="families[children][{{ $cIndex }}][marital_status]" required class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.children.'.$cIndex.'.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                            <option value="" disabled {{ $childMaritalStatus === '' ? 'selected' : '' }}>Pilih Status Pernikahan</option>
                                                            <option value="single" {{ $childMaritalStatus === 'single' ? 'selected' : '' }}>Single</option>
                                                            <option value="married" {{ $childMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                                            <option value="divorced" {{ $childMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                                            <option value="widowed" {{ $childMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                                        </select>
                                                        @error('families.children.'.$cIndex.'.marital_status')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                                                        @php
                                                            $childStatus = ($child['status'] ?? 'alive') === 'deceased' ? 'deceased' : 'alive';
                                                        @endphp
                                                        <div class="grid grid-cols-2 gap-3">
                                                            <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.children.'.$cIndex.'.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                                <input type="radio" name="families[children][{{ $cIndex }}][status]" value="alive" required {{ $childStatus === 'alive' ? 'checked' : '' }} class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                                <span>Hidup</span>
                                                            </label>
                                                            <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.children.'.$cIndex.'.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                                <input type="radio" name="families[children][{{ $cIndex }}][status]" value="deceased" required {{ $childStatus === 'deceased' ? 'checked' : '' }} class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                                <span>Meninggal</span>
                                                            </label>
                                                        </div>
                                                        @error('families.children.'.$cIndex.'.status')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                                                        <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[children][{{ $cIndex }}][place_of_birth]" required value="{{ $child['place_of_birth'] ?? '' }}" placeholder="Kota Lahir" class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                                        @error('families.children.'.$cIndex.'.place_of_birth')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                                                        <input type="date" name="families[children][{{ $cIndex }}][date_of_birth]" required max="{{ now()->subDay()->format('Y-m-d') }}" value="{{ $child['date_of_birth'] ?? '' }}" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        @error('families.children.'.$cIndex.'.date_of_birth')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan / Sekolah</label>
                                                        @php
                                                            $childEdu = (string) ($child['education'] ?? '');
                                                        @endphp
                                                        <select name="families[children][{{ $cIndex }}][education]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                            <option value="" disabled {{ $childEdu === '' ? 'selected' : '' }}>Pilih Jenjang Pendidikan</option>
                                                            @foreach ($educations as $edu)
                                                                @php
                                                                    $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                                                @endphp
                                                                <option value="{{ $edu->EDUTYPE_ID }}" {{ $childEdu === (string) $edu->EDUTYPE_ID || strcasecmp($childEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('families.children.'.$cIndex.'.education')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                                                        <input type="text" name="families[children][{{ $cIndex }}][work]" required value="{{ $child['work'] ?? '' }}" placeholder="Contoh: Pelajar / Belum Bekerja" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        @error('families.children.'.$cIndex.'.work')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5 md:col-span-2">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA (Jika ada)</label>
                                                        <input type="tel" name="families[children][{{ $cIndex }}][phone_number]" maxlength="15" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" value="{{ $child['phone_number'] ?? '' }}" placeholder="Contoh: 081234567890 (kosongkan jika belum punya)" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        @error('families.children.'.$cIndex.'.phone_number')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                    <div class="space-y-1.5 md:col-span-2">
                                                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                                        <textarea name="families[children][{{ $cIndex }}][address]" rows="2" placeholder="Alamat tempat tinggal anak" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ $child['address'] ?? '' }}</textarea>
                                                        @error('families.children.'.$cIndex.'.address')
                                                            <x-input-error :message="$message" />
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </section>
                    @endif

                    <section class="space-y-6 {{ $isMarriedOrHasNuclear ? 'pt-6 border-t border-gray-200' : '' }}">
                        <div class="flex items-center gap-3 pb-2 border-b border-gray-100">
                            <div class="p-2 bg-red-50 text-[#B11116] rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-bold text-gray-900">Keluarga Kandung</h2>
                                <p class="text-xs text-gray-500">Data Ayah dan Ibu kandung wajib diisi lengkap.</p>
                            </div>
                        </div>

                        <div class="bg-gray-50/70 rounded-2xl p-5 border border-gray-200 space-y-4">
                            <h3 class="text-xs font-bold text-[#B11116] uppercase tracking-wider flex items-center gap-2">
                                <span>1. Data Ayah Kandung</span>
                                <span class="text-[#B11116]">*</span>
                            </h3>
                            <input type="hidden" name="families[father][family_type]" value="biological">
                            <input type="hidden" name="families[father][relationship]" value="father">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama
                                        Lengkap Ayah <span class="text-[#B11116]">*</span></label>
                                    <input type="text" name="families[father][name]" required
                                        value="{{ old('families.father.name', $father?->name) }}" placeholder="Nama Lengkap Ayah Kandung"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.name') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.father.name')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                                    @php
                                        $fatherMaritalStatus = old('families.father.marital_status', $father?->marital_status ?? ($father?->status === 'divorced' ? 'divorced' : ''));
                                    @endphp
                                    <select name="families[father][marital_status]" required
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        <option value="" disabled {{ $fatherMaritalStatus !== '' ? '' : 'selected' }}>Pilih Status Pernikahan</option>
                                        <option value="married" {{ $fatherMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                        <option value="divorced" {{ $fatherMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                        <option value="widowed" {{ $fatherMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                    </select>
                                    @error('families.father.marital_status')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                                    @php
                                        $fatherStatus = old('families.father.status', $father?->status === 'deceased' ? 'deceased' : 'alive');
                                    @endphp
                                    <div class="grid grid-cols-2 gap-3">
                                        <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.father.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                            <input type="radio" name="families[father][status]" value="alive" required {{ $fatherStatus === 'alive' ? 'checked' : '' }}
                                                class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                            <span>Hidup</span>
                                        </label>
                                        <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.father.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                            <input type="radio" name="families[father][status]" value="deceased" required {{ $fatherStatus === 'deceased' ? 'checked' : '' }}
                                                class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                            <span>Meninggal</span>
                                        </label>
                                    </div>
                                    @error('families.father.status')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat
                                        Lahir <span class="text-[#B11116]">*</span></label>
                                    <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[father][place_of_birth]" required
                                        value="{{ old('families.father.place_of_birth', $father?->place_of_birth) }}" placeholder="Kota Lahir Ayah"
                                        class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border @error('families.father.place_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                    @error('families.father.place_of_birth')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal
                                        Lahir <span class="text-[#B11116]">*</span></label>
                                    <input type="date" name="families[father][date_of_birth]" required
                                        max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                        value="{{ old('families.father.date_of_birth', $father?->date_of_birth ? \Carbon\Carbon::parse($father->date_of_birth)->format('Y-m-d') : '') }}"
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.date_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.father.date_of_birth')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan
                                        Terakhir <span class="text-[#B11116]">*</span></label>
                                    @php
                                        $fatherEdu = (string) old('families.father.education', $father?->edutype_id ? (string) $father->edutype_id : ($father?->education ?? ''));
                                    @endphp
                                    <select name="families[father][education]" required
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.education') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        <option value="" disabled {{ $fatherEdu !== '' ? '' : 'selected' }}>Pilih Pendidikan Terakhir</option>
                                        @foreach ($educations as $edu)
                                            @php
                                                $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                            @endphp
                                            <option value="{{ $edu->EDUTYPE_ID }}" {{ $fatherEdu === (string) $edu->EDUTYPE_ID || strcasecmp($fatherEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                        @endforeach
                                    </select>
                                    @error('families.father.education')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan
                                        <span class="text-[#B11116]">*</span></label>
                                    <input type="text" name="families[father][work]" required
                                        value="{{ old('families.father.work', $father?->work) }}"
                                        placeholder="Contoh: PNS / Wirausaha / Pensiunan"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.work') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.father.work')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No.
                                        Telepon / WA <span class="text-[#B11116]">*</span></label>
                                    <input type="tel" name="families[father][phone_number]" required
                                        inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                        value="{{ old('families.father.phone_number', $father?->phone_number) }}"
                                        placeholder="Contoh: 081234567890"
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.phone_number') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.father.phone_number')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                    <textarea name="families[father][address]" rows="2"
                                        placeholder="Alamat tempat tinggal ayah kandung saat ini"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.father.address') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ old('families.father.address', $father?->address) }}</textarea>
                                    @error('families.father.address')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50/70 rounded-2xl p-5 border border-gray-200 space-y-4">
                            <h3 class="text-xs font-bold text-[#B11116] uppercase tracking-wider flex items-center gap-2">
                                <span>2. Data Ibu Kandung</span>
                                <span class="text-[#B11116]">*</span>
                            </h3>
                            <input type="hidden" name="families[mother][family_type]" value="biological">
                            <input type="hidden" name="families[mother][relationship]" value="mother">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1.5 md:col-span-2">
                                     <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama
                                         Lengkap Ibu <span class="text-[#B11116]">*</span></label>
                                     <input type="text" name="families[mother][name]" required
                                         value="{{ old('families.mother.name', $mother?->name) }}" placeholder="Nama Lengkap Ibu Kandung"
                                         class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.name') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                     @error('families.mother.name')
                                         <x-input-error :message="$message" />
                                     @enderror
                                 </div>
                                 <div class="space-y-1.5">
                                     <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                                     @php
                                         $motherMaritalStatus = old('families.mother.marital_status', $mother?->marital_status ?? ($mother?->status === 'divorced' ? 'divorced' : ''));
                                     @endphp
                                     <select name="families[mother][marital_status]" required
                                         class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                         <option value="" disabled {{ $motherMaritalStatus !== '' ? '' : 'selected' }}>Pilih Status Pernikahan</option>
                                         <option value="married" {{ $motherMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                         <option value="divorced" {{ $motherMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                         <option value="widowed" {{ $motherMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                     </select>
                                     @error('families.mother.marital_status')
                                         <x-input-error :message="$message" />
                                     @enderror
                                 </div>
                                 <div class="space-y-1.5">
                                     <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                                     @php
                                         $motherStatus = old('families.mother.status', $mother?->status === 'deceased' ? 'deceased' : 'alive');
                                     @endphp
                                     <div class="grid grid-cols-2 gap-3">
                                         <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.mother.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                             <input type="radio" name="families[mother][status]" value="alive" required {{ $motherStatus === 'alive' ? 'checked' : '' }}
                                                 class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                             <span>Hidup</span>
                                         </label>
                                         <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.mother.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                             <input type="radio" name="families[mother][status]" value="deceased" required {{ $motherStatus === 'deceased' ? 'checked' : '' }}
                                                 class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                             <span>Meninggal</span>
                                         </label>
                                     </div>
                                     @error('families.mother.status')
                                         <x-input-error :message="$message" />
                                     @enderror
                                 </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat
                                        Lahir <span class="text-[#B11116]">*</span></label>
                                    <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[mother][place_of_birth]" required
                                        value="{{ old('families.mother.place_of_birth', $mother?->place_of_birth) }}" placeholder="Kota Lahir Ibu"
                                        class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border @error('families.mother.place_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                    @error('families.mother.place_of_birth')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal
                                        Lahir <span class="text-[#B11116]">*</span></label>
                                    <input type="date" name="families[mother][date_of_birth]" required
                                        max="{{ now()->subYears(17)->format('Y-m-d') }}"
                                        value="{{ old('families.mother.date_of_birth', $mother?->date_of_birth ? \Carbon\Carbon::parse($mother->date_of_birth)->format('Y-m-d') : '') }}"
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.date_of_birth') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.mother.date_of_birth')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan
                                        Terakhir <span class="text-[#B11116]">*</span></label>
                                    @php
                                        $motherEdu = (string) old('families.mother.education', $mother?->edutype_id ? (string) $mother->edutype_id : ($mother?->education ?? ''));
                                    @endphp
                                    <select name="families[mother][education]" required
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.education') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                        <option value="" disabled {{ $motherEdu !== '' ? '' : 'selected' }}>Pilih Pendidikan Terakhir</option>
                                        @foreach ($educations as $edu)
                                            @php
                                                $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                            @endphp
                                            <option value="{{ $edu->EDUTYPE_ID }}" {{ $motherEdu === (string) $edu->EDUTYPE_ID || strcasecmp($motherEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                        @endforeach
                                    </select>
                                    @error('families.mother.education')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan
                                        <span class="text-[#B11116]">*</span></label>
                                    <input type="text" name="families[mother][work]" required
                                        value="{{ old('families.mother.work', $mother?->work) }}"
                                        placeholder="Contoh: Ibu Rumah Tangga / Wirausaha"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.work') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.mother.work')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No.
                                        Telepon / WA <span class="text-[#B11116]">*</span></label>
                                    <input type="tel" name="families[mother][phone_number]" required
                                        inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                        value="{{ old('families.mother.phone_number', $mother?->phone_number) }}"
                                        placeholder="Contoh: 081234567890"
                                        class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.phone_number') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                    @error('families.mother.phone_number')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                    <textarea name="families[mother][address]" rows="2"
                                        placeholder="Alamat tempat tinggal ibu kandung saat ini"
                                        class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border @error('families.mother.address') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ old('families.mother.address', $mother?->address) }}</textarea>
                                    @error('families.mother.address')
                                        <x-input-error :message="$message" />
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 pt-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider">3. Data Saudara
                                        Kandung (Opsional)</h3>
                                    <p class="text-xs text-gray-500">Tambahkan informasi kakak/adik kandung Anda jika ada.
                                    </p>
                                </div>
                                <button type="button" onclick="addSiblingRow()"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-[#B11116] rounded-xl text-xs font-bold transition-all active:scale-95 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Tambah Saudara
                                </button>
                            </div>

                            <div id="siblingContainer" class="space-y-4">
                                @if (!empty($oldSiblings))
                                    @foreach ($oldSiblings as $sIndex => $sibling)
                                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4 relative group" id="sibling_row_{{ $sIndex }}">
                                            <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                                                <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Saudara Kandung {{ $loop->iteration }}</span>
                                                <button type="button" onclick="removeRow('sibling_row_{{ $sIndex }}')" class="text-red-500 hover:text-red-700 text-xs font-bold flex items-center gap-1 cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    Hapus
                                                </button>
                                            </div>
                                            <input type="hidden" name="families[siblings][{{ $sIndex }}][family_type]" value="biological">
                                            <input type="hidden" name="families[siblings][{{ $sIndex }}][relationship]" value="sibling">

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap</label>
                                                    <input type="text" name="families[siblings][{{ $sIndex }}][name]" required value="{{ $sibling['name'] ?? '' }}" placeholder="Nama Lengkap Saudara Kandung" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                    @error('families.siblings.'.$sIndex.'.name')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Kelamin <span class="text-[#B11116]">*</span></label>
                                                    <select name="families[siblings][{{ $sIndex }}][gender]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        <option value="" disabled {{ empty($sibling['gender']) ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                                                        <option value="l" {{ ($sibling['gender'] ?? '') === 'l' ? 'selected' : '' }}>Laki-Laki (L)</option>
                                                        <option value="p" {{ ($sibling['gender'] ?? '') === 'p' ? 'selected' : '' }}>Perempuan (P)</option>
                                                    </select>
                                                    @error('families.siblings.'.$sIndex.'.gender')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                                                    @php
                                                        $siblingMaritalStatus = $sibling['marital_status'] ?? '';
                                                    @endphp
                                                    <select name="families[siblings][{{ $sIndex }}][marital_status]" required class="w-full px-4 py-2.5 bg-white rounded-xl border @error('families.siblings.'.$sIndex.'.marital_status') border-red-500 @else border-gray-300 @enderror text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        <option value="" disabled {{ $siblingMaritalStatus === '' ? 'selected' : '' }}>Pilih Status Pernikahan</option>
                                                        <option value="single" {{ $siblingMaritalStatus === 'single' ? 'selected' : '' }}>Single</option>
                                                        <option value="married" {{ $siblingMaritalStatus === 'married' ? 'selected' : '' }}>Menikah</option>
                                                        <option value="divorced" {{ $siblingMaritalStatus === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                                                        <option value="widowed" {{ $siblingMaritalStatus === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                                                    </select>
                                                    @error('families.siblings.'.$sIndex.'.marital_status')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                                                    @php
                                                        $siblingStatus = ($sibling['status'] ?? 'alive') === 'deceased' ? 'deceased' : 'alive';
                                                    @endphp
                                                    <div class="grid grid-cols-2 gap-3">
                                                        <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.siblings.'.$sIndex.'.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                            <input type="radio" name="families[siblings][{{ $sIndex }}][status]" value="alive" required {{ $siblingStatus === 'alive' ? 'checked' : '' }} class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                            <span>Hidup</span>
                                                        </label>
                                                        <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border @error('families.siblings.'.$sIndex.'.status') border-red-500 @else border-gray-300 @enderror text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                                            <input type="radio" name="families[siblings][{{ $sIndex }}][status]" value="deceased" required {{ $siblingStatus === 'deceased' ? 'checked' : '' }} class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                                            <span>Meninggal</span>
                                                        </label>
                                                    </div>
                                                    @error('families.siblings.'.$sIndex.'.status')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                                                    <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[siblings][{{ $sIndex }}][place_of_birth]" required value="{{ $sibling['place_of_birth'] ?? '' }}" placeholder="Kota Lahir" class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                                                    @error('families.siblings.'.$sIndex.'.place_of_birth')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                                                    <input type="date" name="families[siblings][{{ $sIndex }}][date_of_birth]" required max="{{ now()->subDay()->format('Y-m-d') }}" value="{{ $sibling['date_of_birth'] ?? '' }}" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                    @error('families.siblings.'.$sIndex.'.date_of_birth')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan Terakhir</label>
                                                    @php
                                                        $siblingEdu = (string) ($sibling['education'] ?? '');
                                                    @endphp
                                                    <select name="families[siblings][{{ $sIndex }}][education]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                        <option value="" disabled {{ $siblingEdu === '' ? 'selected' : '' }}>Pilih Pendidikan Terakhir</option>
                                                        @foreach ($educations as $edu)
                                                            @php
                                                                $eduLabel = $edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN;
                                                            @endphp
                                                            <option value="{{ $edu->EDUTYPE_ID }}" {{ $siblingEdu === (string) $edu->EDUTYPE_ID || strcasecmp($siblingEdu, (string) $eduLabel) === 0 ? 'selected' : '' }}>{{ $eduLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('families.siblings.'.$sIndex.'.education')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                                                    <input type="text" name="families[siblings][{{ $sIndex }}][work]" required value="{{ $sibling['work'] ?? '' }}" placeholder="Pekerjaan / Pelajar" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                    @error('families.siblings.'.$sIndex.'.work')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5 md:col-span-2">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA</label>
                                                    <input type="tel" name="families[siblings][{{ $sIndex }}][phone_number]" maxlength="15" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" value="{{ $sibling['phone_number'] ?? '' }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                                    @error('families.siblings.'.$sIndex.'.phone_number')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                                <div class="space-y-1.5 md:col-span-2">
                                                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                                                    <textarea name="families[siblings][{{ $sIndex }}][address]" rows="2" placeholder="Alamat tempat tinggal saudara kandung" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">{{ $sibling['address'] ?? '' }}</textarea>
                                                    @error('families.siblings.'.$sIndex.'.address')
                                                        <x-input-error :message="$message" />
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </section>

                    <div class="pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <a href="{{ route('biodata.edit', auth()->user()->applicant->id) }}"
                                class="w-full sm:w-auto px-6 py-3 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold text-sm rounded-xl transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                                Kembali ke Langkah 1
                            </a>
                        </div>

                        <button type="submit" id="btnSubmit"
                            class="w-full sm:w-auto px-8 py-3 bg-[#B11116] hover:bg-red-800 text-white font-bold text-sm rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer focus:ring-4 focus:ring-red-200 disabled:opacity-50 disabled:cursor-not-allowed active:scale-95">
                            <span id="btnText">Simpan & Lanjut ke Langkah 3</span>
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
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                </div>
            </div>
            <x-city-select :scripts-only="true" />
</form>
    </div>

    <script>
        let siblingIndex = {{ !empty($oldSiblings) ? max(array_keys($oldSiblings)) : 0 }};
        let childIndex = {{ !empty($oldChildren) ? max(array_keys($oldChildren)) : 0 }};
        const maxChildren = 3;
        const familyEducationOptionsHtml = @json($educations->map(fn ($edu) => '<option value="'.$edu->EDUTYPE_ID.'">'.e($edu->EDUTYPE_NAME_ID ?: $edu->EDUTYPE_NAME_EN).'</option>')->implode(''));

        function goToStep(step) {
            const redirectInput = document.getElementById('redirect_step');
            if (redirectInput) {
                redirectInput.value = step;
            }

            const familyForm = document.getElementById('familyForm');
            if (familyForm) {
                if (familyForm.reportValidity && !familyForm.reportValidity()) {
                    return;
                }
                familyForm.submit();
            }
        }

        function addSiblingRow() {
            siblingIndex++;
            const container = document.getElementById('siblingContainer');
            const currentSiblingsCount = document.querySelectorAll('[id^="sibling_row_"]').length + 1;
            const html = `
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4 relative group" id="sibling_row_${siblingIndex}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                        <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Saudara Kandung ${currentSiblingsCount}</span>
                        <button type="button" onclick="removeRow('sibling_row_${siblingIndex}')" class="text-red-500 hover:text-red-700 text-xs font-bold flex items-center gap-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus
                        </button>
                    </div>
                    <input type="hidden" name="families[siblings][${siblingIndex}][family_type]" value="biological">
                    <input type="hidden" name="families[siblings][${siblingIndex}][relationship]" value="sibling">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap</label>
                            <input type="text" name="families[siblings][${siblingIndex}][name]" required placeholder="Nama Lengkap Saudara Kandung" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Kelamin <span class="text-[#B11116]">*</span></label>
                            <select name="families[siblings][${siblingIndex}][gender]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="l">Laki-Laki (L)</option>
                                <option value="p">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                            <select name="families[siblings][${siblingIndex}][marital_status]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Status Pernikahan</option>
                                <option value="single">Single</option>
                                <option value="married">Menikah</option>
                                <option value="divorced">Cerai Hidup</option>
                                <option value="widowed">Cerai Mati</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                    <input type="radio" name="families[siblings][${siblingIndex}][status]" value="alive" required checked class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span>Hidup</span>
                                </label>
                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                    <input type="radio" name="families[siblings][${siblingIndex}][status]" value="deceased" required class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span>Meninggal</span>
                                </label>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                            <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[siblings][${siblingIndex}][place_of_birth]" required placeholder="Kota Lahir" class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                            <input type="date" name="families[siblings][${siblingIndex}][date_of_birth]" required max="{{ now()->subDay()->format('Y-m-d') }}" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan Terakhir</label>
                            <select name="families[siblings][${siblingIndex}][education]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Pendidikan Terakhir</option>
                                ${familyEducationOptionsHtml}
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                            <input type="text" name="families[siblings][${siblingIndex}][work]" required placeholder="Pekerjaan / Pelajar" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA</label>
                            <input type="tel" name="families[siblings][${siblingIndex}][phone_number]" maxlength="15" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                            <textarea name="families[siblings][${siblingIndex}][address]" rows="2" placeholder="Alamat tempat tinggal saudara kandung" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"></textarea>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }

        function addChildRow() {
            const currentChildrenCount = document.querySelectorAll('[id^="child_row_"]').length;
            if (currentChildrenCount >= maxChildren) {
                if (typeof showToast === 'function') {
                    showToast('warning', 'Batas Maksimum Tercapai', 'Maksimal data anak yang dapat ditambahkan adalah ' + maxChildren);
                }
                return;
            }

            childIndex++;
            const container = document.getElementById('childrenContainer');
            const html = `
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-200 space-y-4 relative group" id="child_row_${childIndex}">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                        <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Anak Ke-${currentChildrenCount + 1}</span>
                        <button type="button" onclick="removeRow('child_row_${childIndex}', true)" class="text-red-500 hover:text-red-700 text-xs font-bold flex items-center gap-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Hapus
                        </button>
                    </div>
                    <input type="hidden" name="families[children][${childIndex}][family_type]" value="nuclear">
                    <input type="hidden" name="families[children][${childIndex}][relationship]" value="child">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap Anak</label>
                            <input type="text" name="families[children][${childIndex}][name]" required placeholder="Nama Lengkap Anak" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Kelamin <span class="text-[#B11116]">*</span></label>
                            <select name="families[children][${childIndex}][gender]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="l">Laki-Laki (L)</option>
                                <option value="p">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status Pernikahan <span class="text-[#B11116]">*</span></label>
                            <select name="families[children][${childIndex}][marital_status]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Status Pernikahan</option>
                                <option value="single">Single</option>
                                <option value="married">Menikah</option>
                                <option value="divorced">Cerai Hidup</option>
                                <option value="widowed">Cerai Mati</option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <span class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi <span class="text-[#B11116]">*</span></span>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                    <input type="radio" name="families[children][${childIndex}][status]" value="alive" required checked class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span>Hidup</span>
                                </label>
                                <label class="flex items-center gap-2.5 px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-sm font-medium text-gray-800 cursor-pointer transition-all hover:border-[#B11116] has-[:checked]:border-[#B11116] has-[:checked]:bg-red-50/40 has-[:checked]:text-[#B11116] shadow-sm">
                                    <input type="radio" name="families[children][${childIndex}][status]" value="deceased" required class="w-4 h-4 text-[#B11116] accent-[#B11116] border-gray-300 focus:ring-[#B11116]">
                                    <span>Meninggal</span>
                                </label>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tempat Lahir</label>
                            <div class="relative" data-city-select><input autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" data-city-select-input type="text" name="families[children][${childIndex}][place_of_birth]" required placeholder="Kota Lahir" class="uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"><button type="button" tabindex="-1" data-city-select-toggle aria-label="Buka daftar kota" class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer"><svg class="w-4 h-4 transition-transform duration-150" data-city-select-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></button><div data-city-select-menu class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1"><ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul></div></div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal Lahir</label>
                            <input type="date" name="families[children][${childIndex}][date_of_birth]" required max="{{ now()->subDay()->format('Y-m-d') }}" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pendidikan / Sekolah</label>
                            <select name="families[children][${childIndex}][education]" required class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                                <option value="" disabled selected>Pilih Jenjang Pendidikan</option>
                                ${familyEducationOptionsHtml}
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pekerjaan</label>
                            <input type="text" name="families[children][${childIndex}][work]" required placeholder="Contoh: Pelajar / Belum Bekerja" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">No. Telepon / WA (Jika ada)</label>
                            <input type="tel" name="families[children][${childIndex}][phone_number]" maxlength="15" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '');" placeholder="Contoh: 081234567890 (kosongkan jika belum punya)" class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                        </div>
                        <div class="space-y-1.5 md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Lengkap</label>
                            <textarea name="families[children][${childIndex}][address]" rows="2" placeholder="Alamat tempat tinggal anak" class="uppercase placeholder:normal-case w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm"></textarea>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            updateAddChildButtonState();
        }

        function removeRow(rowId, isChild = false) {
            const row = document.getElementById(rowId);
            if (row) {
                row.remove();
            }
            if (isChild) {
                updateAddChildButtonState();
            }
        }

        function updateAddChildButtonState() {
            const btnAddChild = document.getElementById('btnAddChild');
            if (btnAddChild) {
                const currentChildrenCount = document.querySelectorAll('[id^="child_row_"]').length;
                if (currentChildrenCount >= maxChildren) {
                    btnAddChild.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    btnAddChild.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const familyForm = document.getElementById('familyForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const btnLoadingText = document.getElementById('btnLoadingText');
            const btnArrow = document.getElementById('btnArrow');

            function getOrCreatePhoneMsg(input) {
                let next = input.nextElementSibling;
                if (next && next.hasAttribute('data-family-phone-msg')) {
                    return next;
                }
                const span = document.createElement('span');
                span.setAttribute('data-family-phone-msg', '1');
                span.className = 'text-xs text-slate-500 block mt-1 transition-colors';
                input.insertAdjacentElement('afterend', span);
                return span;
            }

            function validateFamilyPhone(input, showError = false) {
                if (!input) return true;
                input.setAttribute('maxlength', '15');
                input.value = input.value.replace(/[^0-9]/g, '').slice(0, 15);
                const msgEl = getOrCreatePhoneMsg(input);
                const len = input.value.length;
                const isRequired = input.hasAttribute('required');

                input.classList.remove('border-emerald-500', 'ring-emerald-100', 'border-red-500', 'ring-red-100', 'ring-1', 'ring-2');

                if (len === 0) {
                    if (isRequired && showError) {
                        input.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                        msgEl.className = 'text-xs font-medium text-red-600 block mt-1 transition-colors';
                        msgEl.textContent = 'Nomor telepon wajib diisi (10-15 digit).';
                        return false;
                    }
                    input.classList.add('border-gray-300');
                    msgEl.className = 'text-xs text-slate-500 block mt-1 transition-colors';
                    msgEl.textContent = isRequired ? 'Nomor aktif WhatsApp (10-15 digit).' : 'Opsional — jika diisi harus 10-15 digit angka.';
                    return true;
                }

                if (len >= 10 && len <= 15) {
                    input.classList.remove('border-gray-300');
                    input.classList.add('border-emerald-500', 'ring-2', 'ring-emerald-100');
                    msgEl.className = 'text-xs font-medium text-emerald-700 block mt-1 transition-colors';
                    msgEl.textContent = `Nomor telepon valid (${len} digit).`;
                    return true;
                }

                if (showError) {
                    input.classList.remove('border-gray-300');
                    input.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                    msgEl.className = 'text-xs font-medium text-red-600 block mt-1 transition-colors';
                    msgEl.textContent = `Masih kurang ${10 - len} digit lagi (minimal 10 digit, saat ini ${len}).`;
                    return false;
                }

                input.classList.add('border-gray-300');
                msgEl.className = 'text-xs text-slate-500 block mt-1 transition-colors';
                msgEl.textContent = `Sedang mengetik: ${len} digit (minimal 10 digit).`;
                return false;
            }

            if (familyForm) {
                familyForm.querySelectorAll('input[name*="[phone_number]"]').forEach(function(input) {
                    input.setAttribute('maxlength', '15');
                    if (input.value.length >= 10) {
                        validateFamilyPhone(input, false);
                    }
                });

                familyForm.addEventListener('input', function(e) {
                    const input = e.target.closest('input[name*="[phone_number]"]');
                    if (!input) return;
                    validateFamilyPhone(input, input.dataset.phoneTouched === '1');
                });

                familyForm.addEventListener('focusout', function(e) {
                    const input = e.target.closest('input[name*="[phone_number]"]');
                    if (!input) return;
                    if (input.value.length > 0 && input.value.length < 10) {
                        input.dataset.phoneTouched = '1';
                        validateFamilyPhone(input, true);
                    }
                });

                familyForm.addEventListener('submit', function(e) {
                    const phoneInputs = familyForm.querySelectorAll('input[name*="[phone_number]"]');
                    let firstInvalid = null;

                    phoneInputs.forEach(function(input) {
                        const isValid = validateFamilyPhone(input, true);
                        if (!isValid && !firstInvalid) {
                            firstInvalid = input;
                        }
                    });

                    if (firstInvalid) {
                        e.preventDefault();
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (typeof showToast === 'function') {
                            showToast('warning', 'Validasi Gagal', 'Nomor telepon anggota keluarga harus antara 10 sampai 15 digit angka.');
                        }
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

            updateAddChildButtonState();
        });
    </script>
@endsection
