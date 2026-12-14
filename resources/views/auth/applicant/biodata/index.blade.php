@extends('auth.applicant.layouts.index')

@section('title', 'Pratinjau Biodata Pelamar')

@section('content')
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        {{-- Control Bar --}}
        <div
            class="mb-6 flex flex-wrap justify-between items-center gap-4 bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center gap-3">
                <a href="{{ route('applicant.dashboard') }}"
                    class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition" title="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-base font-bold text-slate-800">Pratinjau Biodata</h2>
                    <p class="text-xs text-slate-500">Periksa kembali kelengkapan data biodata Anda</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('biodata.edit', auth()->user()->applicant->id) }}"
                    class="px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-lg text-xs font-semibold transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data
                </a>
                <a href="{{ route('applicant.dashboard') }}"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-2 shadow-md shadow-red-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        {{-- Main Layout --}}
        <div
            class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            {{-- COLUMN 1: Sidebar Informasi Pribadi & Kontak --}}
            <aside
                class="lg:col-span-4 bg-slate-50 border-b lg:border-b-0 lg:border-r border-slate-200 p-6 sm:p-8 flex flex-col justify-between">
                <div class="space-y-6">
                    {{-- Avatar Section --}}
                    <div class="text-center lg:text-left">
                        <div
                            class="w-32 h-40 mx-auto lg:mx-0 bg-slate-200 rounded-xl overflow-hidden border-2 border-white shadow-md relative flex items-center justify-center">
                            @if ($applicant->photo_url)
                                <img src="{{ asset('storage/' . $applicant->photo_url) }}" alt="Foto {{ $applicant->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <svg class="w-16 h-16 text-slate-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            @endif
                        </div>
                        <h1 class="mt-4 text-xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            {{ $applicant->name }}
                        </h1>
                        <p class="text-xs font-medium text-slate-500 mt-0.5">Pelamar Kerja</p>
                    </div>

                    {{-- Primary Contact Info --}}
                    <div class="space-y-3 pt-4 border-t border-slate-200 text-xs">
                        <div class="flex items-center gap-3 text-slate-700">
                            <div
                                class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <span class="font-semibold">{{ $applicant->phone_number }}</span>
                        </div>

                        <div class="flex items-center gap-3 text-slate-700">
                            <div
                                class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 text-[#B11116]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span class="font-medium truncate">{{ $applicant->email }}</span>
                        </div>

                        @if ($applicant->linkedin)
                            <div class="flex items-center gap-3 text-slate-700">
                                <div
                                    class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 text-[#0A66C2]">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                    </svg>
                                </div>
                                <span class="font-medium truncate">{{ $applicant->linkedin }}</span>
                            </div>
                        @endif

                        @if ($applicant->instagram)
                            <div class="flex items-center gap-3 text-slate-700">
                                <div
                                    class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center flex-shrink-0 text-[#E1306C]">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z" />
                                    </svg>
                                </div>
                                <span class="font-medium">{{ $applicant->instagram }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Detail Personal --}}
                    <div class="space-y-3 pt-4 border-t border-slate-200 text-xs">
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Detail Personal</h3>

                        <div class="grid grid-cols-2 gap-2 bg-white p-3 rounded-xl border border-slate-200">
                            <div>
                                <p class="text-[9px] text-slate-400 font-semibold uppercase">NIK</p>
                                <p class="font-bold text-slate-800 tracking-tight text-[11px]">{{ $applicant->nik }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] text-slate-400 font-semibold uppercase">Agama</p>
                                <p class="font-semibold text-slate-700">{{ $applicant->religion_name ?? ucfirst($applicant->religion) }}</p>
                            </div>
                            <div class="mt-2">
                                <p class="text-[9px] text-slate-400 font-semibold uppercase">Jenis Kelamin</p>
                                <p class="font-semibold text-slate-700">
                                    {{ $applicant->gender == 'l' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </div>
                            <div class="mt-2">
                                <p class="text-[9px] text-slate-400 font-semibold uppercase">Status</p>
                                <p class="font-semibold text-slate-700">
                                    @switch($applicant->marital_status)
                                        @case('single')
                                            Belum Menikah
                                        @break

                                        @case('married')
                                            Menikah
                                        @break

                                        @case('widow')
                                            Duda
                                        @break

                                        @case('widower')
                                            Janda
                                        @break

                                        @case('divorced')
                                            Bercerai
                                        @break

                                        @case('widowed')
                                            Duda/Janda
                                        @break

                                        @default
                                            {{ ucfirst($applicant->marital_status) }}
                                    @endswitch
                                </p>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <div class="flex justify-between py-1 border-b border-slate-200/60">
                                <span class="text-slate-500">TTL</span>
                                <span class="font-medium text-slate-800">
                                    {{ $applicant->place_of_birth }},
                                    {{ \Carbon\Carbon::parse($applicant->date_of_birth)->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/60">
                                <span class="text-slate-500">Tinggi / Berat</span>
                                <span class="font-medium text-slate-800">{{ $applicant->height }} cm /
                                    {{ $applicant->weight }} kg</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/60">
                                <span class="text-slate-500">Gol. Darah</span>
                                <span class="font-medium text-slate-800">{{ $applicant->blood_type ? 'Golongan ' . $applicant->blood_type : '-' }}</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/60">
                                <span class="text-slate-500">SIM</span>
                                <span class="font-medium text-slate-800">
                                    @php
                                        $licenses = is_array($applicant->driver_licenses)
                                            ? $applicant->driver_licenses
                                            : json_decode($applicant->driver_licenses ?? '[]', true);
                                    @endphp
                                    {{ !empty($licenses) ? implode(', ', array_map('strtoupper', $licenses)) : '-' }}
                                </span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-200/60">
                                <span class="text-slate-500">Rokok / Tato</span>
                                <span class="font-medium text-slate-800">
                                    {{ $applicant->is_smoker == 'y' ? 'Ya' : 'Tidak' }} /
                                    {{ $applicant->has_tattoo == 'y' ? 'Ya' : 'Tidak' }}
                                </span>
                            </div>
                            @if ($applicant->medical_history)
                                <div class="py-1 border-b border-slate-200/60">
                                    <span class="text-slate-500 block">Riwayat Medis:</span>
                                    <span class="font-medium text-slate-800">{{ $applicant->medical_history }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div class="space-y-3 pt-4 border-t border-slate-200 text-xs">
                        <h3 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Alamat</h3>

                        <div class="space-y-2">
                            <div>
                                <p class="text-[9px] font-bold text-slate-400 uppercase">KTP</p>
                                <p class="text-slate-700 leading-relaxed font-medium mt-0.5">
                                    {{ $applicant->address_ktp }}
                                </p>
                            </div>
                            <div class="pt-1">
                                <p class="text-[9px] font-bold text-slate-400 uppercase">Domisili Saat Ini</p>
                                <p class="text-slate-700 leading-relaxed font-medium mt-0.5">
                                    {{ $applicant->address_domisili }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- COLUMN 2: Main Content Area --}}
            <main class="lg:col-span-8 p-6 sm:p-8 space-y-8">

                {{-- 1. PENGALAMAN KERJA --}}
                <section class="break-inside-avoid">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-red-600 rounded-full"></div>
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pengalaman Kerja</h2>
                    </div>

                    @if ($applicant->workExperiences && $applicant->workExperiences->count() > 0)
                        <div class="space-y-4">
                            @foreach ($applicant->workExperiences->sortByDesc(fn($exp) => [$exp->end_date ?? '9999-12-31', $exp->start_date]) as $exp)
                                <div class="relative pl-6 border-l-2 border-slate-200 space-y-2">
                                    <div
                                        class="absolute -left-[7px] top-0 w-3 h-3 rounded-full bg-red-600 border-2 border-white">
                                    </div>

                                    <div class="flex flex-wrap justify-between items-start gap-1">
                                        <div>
                                            <h3 class="text-sm font-bold text-slate-900">{{ $exp->position ?? '-' }}</h3>
                                            <p class="text-xs font-semibold text-red-600">{{ $exp->company_name ?? '-' }}
                                                {{ $exp->division ? "({$exp->division})" : '' }}</p>
                                        </div>
                                        <span
                                            class="px-2.5 py-0.5 bg-slate-100 text-slate-600 rounded-md text-[10px] font-bold">
                                            {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->locale('id')->translatedFormat('M Y') : '-' }}
                                            -
                                            {{ $exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->locale('id')->translatedFormat('M Y') : 'Saat Ini' }}
                                        </span>
                                    </div>

                                    <div
                                        class="grid grid-cols-2 sm:grid-cols-3 gap-2 bg-slate-50 p-3 rounded-lg border border-slate-100 text-[11px] mt-2">
                                        <div>
                                            <span class="text-slate-400 text-[9px] block uppercase font-semibold">Gaji
                                                Terakhir</span>
                                            <span class="font-medium text-slate-700">
                                                {{ $exp->salary ? 'Rp ' . number_format($exp->salary, 0, ',', '.') : '-' }}
                                            </span>
                                        </div>
                                        <div>
                                            <span
                                                class="text-slate-400 text-[9px] block uppercase font-semibold">Referensi</span>
                                            <span
                                                class="font-medium text-slate-700">{{ $exp->reference_name ?? '-' }}</span>
                                        </div>
                                        <div class="col-span-2 sm:col-span-1">
                                            <span class="text-slate-400 text-[9px] block uppercase font-semibold">Alasan
                                                Berhenti</span>
                                            <span
                                                class="font-medium text-slate-700">{{ $exp->reason_for_leaving ?? '-' }}</span>
                                        </div>
                                        @if ($exp->facility)
                                            <div class="col-span-2 sm:col-span-3 pt-1 border-t border-slate-200/60">
                                                <span
                                                    class="text-slate-400 text-[9px] block uppercase font-semibold">Fasilitas</span>
                                                <span class="font-medium text-slate-700">{{ $exp->facility }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic bg-slate-50 p-3 rounded-lg border border-slate-100">
                            Belum memiliki pengalaman kerja (Fresh Graduate).
                        </p>
                    @endif
                </section>

                {{-- 2. PENDIDIKAN FORMAL --}}
                <section class="break-inside-avoid">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-red-600 rounded-full"></div>
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pendidikan Formal</h2>
                    </div>

                    @if ($applicant->educations && $applicant->educations->count() > 0)
                        <div class="space-y-3 text-xs">
                            @foreach ($applicant->educations as $edu)
                                <div
                                    class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex flex-wrap justify-between items-center gap-2">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="px-2 py-0.5 bg-slate-900 text-white font-bold text-[9px] rounded uppercase">
                                                {{ $edu->degree_level }}
                                            </span>
                                            <h3 class="font-bold text-slate-900">{{ $edu->institution_name }}</h3>
                                        </div>
                                        <p class="text-slate-600 mt-1">{{ $edu->faculty ? $edu->faculty . ' — ' : '' }}{{ $edu->major }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-slate-600 font-medium text-[11px]">
                                            {{ $edu->entry_year }} - {{ $edu->graduation_year }}
                                        </span>
                                        <p class="text-slate-500 text-[11px] mt-0.5 font-semibold">IPK / Nilai:
                                            {{ $edu->gpa }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic bg-slate-50 p-3 rounded-lg border border-slate-100">
                            Data pendidikan formal belum diisi.
                        </p>
                    @endif
                </section>

                {{-- 3. KELUARGA --}}
                <section class="break-inside-avoid">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1.5 h-4 bg-red-600 rounded-full"></div>
                        <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Data Keluarga Kandung</h2>
                    </div>

                    @if ($applicant->families && $applicant->families->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            @foreach ($applicant->families as $fam)
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <span class="font-bold text-slate-900">{{ $fam->name }}</span>
                                            @if ($fam->status === 'deceased')
                                                <span class="px-1.5 py-0.5 bg-slate-200 text-slate-700 font-bold text-[9px] rounded">Meninggal (+)</span>
                                            @endif
                                            @if ($fam->maritalStatusLabel())
                                                <span class="px-1.5 py-0.5 bg-amber-100 text-amber-800 font-bold text-[9px] rounded">{{ $fam->maritalStatusLabel() }}</span>
                                            @elseif ($fam->status === 'divorced')
                                                <span class="px-1.5 py-0.5 bg-amber-100 text-amber-700 font-bold text-[9px] rounded">Cerai</span>
                                            @endif
                                        </div>
                                        <span
                                            class="px-2 py-0.5 bg-red-100 text-red-700 font-bold text-[9px] rounded uppercase">
                                            @switch($fam->relationship)
                                                @case('father')
                                                    Ayah
                                                @break

                                                @case('mother')
                                                    Ibu
                                                @break

                                                @case('sibling')
                                                    Saudara
                                                @break

                                                @case('spouse')
                                                    Pasangan
                                                @break

                                                @case('child')
                                                    Anak
                                                @break

                                                @default
                                                    {{ ucfirst($fam->relationship) }}
                                            @endswitch
                                        </span>
                                    </div>
                                    <p class="text-slate-500 text-[11px]">
                                        {{ \Carbon\Carbon::parse($fam->date_of_birth)->age }} Th • {{ $fam->education }} •
                                        {{ $fam->work }}
                                    </p>
                                    <p class="text-slate-600 font-medium text-[11px] pt-1">Kontak:
                                        {{ $fam->phone_number }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic bg-slate-50 p-3 rounded-lg border border-slate-100">
                            Data keluarga belum diisi.
                        </p>
                    @endif
                </section>

                {{-- 4. PELATIHAN & DOKUMEN LAMPIRAN --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 break-inside-avoid">
                    {{-- Pelatihan --}}
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-1.5 h-3 bg-red-600 rounded-full"></div>
                            <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Pelatihan / Sertifikasi
                            </h2>
                        </div>
                        @if ($applicant->trainings && $applicant->trainings->count() > 0)
                            <div class="space-y-2 text-xs">
                                @foreach ($applicant->trainings as $train)
                                    <div class="p-2.5 bg-white border border-slate-200 rounded-lg">
                                        <p class="font-bold text-slate-800">{{ $train->training_name }}</p>
                                        <p class="text-[10px] text-slate-500">
                                            {{ $train->organizer }} •
                                            {{ \Carbon\Carbon::parse($train->finished)->locale('id')->translatedFormat('Y') }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                Belum ada riwayat pelatihan.
                            </p>
                        @endif
                    </div>

                    {{-- Lampiran Berkas Dinamis --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-3 bg-red-600 rounded-full"></div>
                                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Lampiran Berkas</h2>
                            </div>
                            @if ($applicant->canAccessDocumentUpload())
                                <a href="{{ route('documents.index') }}" class="text-[11px] font-bold text-red-600 hover:underline">
                                    Kelola Berkas &rarr;
                                </a>
                            @endif
                        </div>
                        @php
                            $uploadedByType = $applicant->documents->keyBy('document_type');
                        @endphp
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @foreach (\App\Models\ApplicantDocument::definitions() as $docType => $docDef)
                                @php
                                    $hasDoc = $uploadedByType->has($docType);
                                @endphp
                                <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-between gap-2 font-semibold text-slate-700">
                                    <span class="min-w-0 break-words" title="{{ $docDef['label'] }}">{{ $docDef['label'] }}</span>
                                    @if ($hasDoc)
                                        <span class="text-emerald-600 font-bold shrink-0">✓ Terunggah</span>
                                    @else
                                        <span class="text-slate-400 font-medium shrink-0">{{ $docDef['required'] ? 'Belum' : 'Opsional' }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
@endsection
