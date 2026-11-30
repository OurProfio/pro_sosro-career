@extends('auth.admin.layouts.index')

@section('title', 'Data Grade HRIS - Sinar Sosro Gunung Slamat')

@section('content')
    @php
        $totalGrades = $grades->count();
        $uniqueCodes = $grades->pluck('GRADE_CODE')->unique()->count();
        $minGrade = $grades->min('GRADE_ID');
        $maxGrade = $grades->max('GRADE_ID');
    @endphp

    <div class="flex flex-col w-full font-sans space-y-6"
        x-data="{
            search: '',
            openCreateModal: {{ $errors->any() && ! old('_method') ? 'true' : 'false' }},
            openEditModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
            openDeleteModal: false,
            editData: {
                id: '{{ old('edit_id') }}',
                code: '{{ old('GRADE_CODE') }}'
            },
            deleteData: {
                id: null,
                label: ''
            },
            openEdit(grade) {
                this.editData = {
                    id: grade.GRADE_ID,
                    code: grade.GRADE_CODE
                };
                this.openEditModal = true;
            },
            openDelete(grade) {
                this.deleteData = {
                    id: grade.GRADE_ID,
                    label: grade.GRADE_LABEL
                };
                this.openDeleteModal = true;
            },
            resetFilters() {
                this.search = '';
            }
        }">

        <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-4 border-b border-slate-200">
            <div class="space-y-1">
                <nav class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#9b1b1f] transition">Portal Karir</a>
                    <x-icon name="chevron_right" class="text-xs" />
                    <span class="text-slate-500">Operasional &amp; Konfigurasi</span>
                    <x-icon name="chevron_right" class="text-xs" />
                    <span class="text-[#9b1b1f] font-bold">Data Grade HRIS</span>
                </nav>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl font-bold tracking-tight text-slate-900">Data Grade HRIS</h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Master thrm_list_grade
                    </span>
                </div>
                <p class="text-xs text-slate-500 max-w-2xl">
                    Kelola daftar grade (1–13) untuk pilihan di modal Accepted. Kode grade masuk ke <strong>APPLIED_GRADE</strong> dan angkanya masuk ke <strong>APPLIED_JOBTITLE</strong> &amp; <strong>EXPECTED_JOBTITLE</strong> HRIS.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" @click="openCreateModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#A6192E] hover:bg-[#7f1d1d] text-white text-xs font-bold shadow-sm shadow-red-950/20 hover:shadow-md transition duration-150 ease-in-out cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <span>Tambah Grade Baru</span>
                </button>
            </div>
        </section>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/90 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center text-[#A6192E] shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                        {{ $totalGrades }} Total
                    </span>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-bold text-slate-900 tracking-tight">{{ $totalGrades }} <span class="text-xs font-normal text-slate-500">Grade</span></div>
                    <div class="text-xs font-bold text-slate-700 mt-0.5">Total Grade Terdaftar</div>
                    <p class="text-xs text-slate-500 mt-0.5">Rentang angka: {{ $minGrade ?? '-' }} s/d {{ $maxGrade ?? '-' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/90 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/60">
                        Level
                    </span>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-bold text-slate-900 tracking-tight">{{ $uniqueCodes }} <span class="text-xs font-normal text-slate-500">Kode</span></div>
                    <div class="text-xs font-bold text-slate-700 mt-0.5">Kelompok Kode Grade</div>
                    <p class="text-xs text-slate-500 mt-0.5">NSTF, SVP, ASTMEN, MGM, GM, VDIR, CH, MD, CEO</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/90 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-[#A6192E] flex items-center justify-center shadow-2xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-[#A6192E] border border-red-100">
                        HRIS Sync
                    </span>
                </div>
                <div class="mt-4">
                    <div class="text-2xl font-bold text-[#A6192E] tracking-tight">THRM</div>
                    <div class="text-xs font-bold text-slate-700 mt-0.5">Terhubung ke Modal Accepted</div>
                    <p class="text-xs text-slate-500 mt-0.5">Otomatis mengisi APPLIED_GRADE &amp; JOBTITLE</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/90 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative flex-1 min-w-[260px]">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" x-model="search"
                    class="w-full pl-10 pr-4 py-2 bg-slate-50/80 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-[#A6192E] focus:ring-2 focus:ring-[#A6192E]/20 transition"
                    placeholder="Cari angka grade atau kode (contoh: 5, ASTMEN, CEO)...">
            </div>

            <button type="button" @click="resetFilters()"
                class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 border border-slate-200 rounded-xl transition cursor-pointer self-end sm:self-auto"
                title="Reset Pencarian">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/90 overflow-hidden flex flex-col">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-rose-50/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-rose-100/60 select-none">
                            <th scope="col" class="py-3.5 pl-6 pr-4 w-32">ANGKA GRADE</th>
                            <th scope="col" class="py-3.5 px-4 min-w-[160px]">KODE GRADE (APPLIED_GRADE)</th>
                            <th scope="col" class="py-3.5 px-4 min-w-[200px]">LABEL DI MODAL ACCEPTED</th>
                            <th scope="col" class="py-3.5 pr-6 pl-4 text-center w-32">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($grades as $grade)
                            <tr class="hover:bg-slate-50/70 transition-colors group"
                                x-show="search === '' || '{{ strtolower($grade->GRADE_ID . ' ' . $grade->GRADE_CODE . ' ' . $grade->GRADE_LABEL) }}'.includes(search.toLowerCase())">
                                <td class="py-4 pl-6 pr-4">
                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-red-50 text-[#A6192E] font-bold text-sm border border-red-100">
                                        {{ $grade->GRADE_ID }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $grade->GRADE_CODE }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $grade->GRADE_LABEL }}
                                </td>
                                <td class="py-4 pr-6 pl-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1 bg-slate-50 p-1 rounded-lg border border-slate-200/80">
                                        <button type="button"
                                            @click="openEdit({{ $grade->toJson() }})"
                                            class="p-1.5 text-slate-500 hover:text-[#A6192E] hover:bg-white rounded-md transition cursor-pointer"
                                            title="Edit Grade">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 15.07a4.5 4.5 0 0 1-1.897 1.13l-2.685.805.805-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 7.125 16.875 4.5" />
                                            </svg>
                                        </button>
                                        <button type="button"
                                            @click="openDelete({{ $grade->toJson() }})"
                                            class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-white rounded-md transition cursor-pointer"
                                            title="Hapus Grade">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-500 text-xs">
                                    Belum ada data grade terdaftar. Klik tombol <strong>Tambah Grade Baru</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="openCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openCreateModal = false" class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tambah Grade Baru</h3>
                        <p class="text-xs text-slate-500">Tambahkan angka &amp; kode grade untuk master HRIS.</p>
                    </div>
                    <button type="button" @click="openCreateModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form action="{{ route('grade.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="create_grade_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Angka Grade <span class="text-[#A6192E]">*</span>
                        </label>
                        <input type="number" name="GRADE_ID" id="create_grade_id" min="1" max="99" value="{{ old('GRADE_ID') }}" required
                            placeholder="Contoh: 14"
                            class="w-full px-3.5 py-2.5 text-sm bg-white border {{ $errors->has('GRADE_ID') ? 'border-red-500 ring-1 ring-red-500' : 'border-slate-300' }} rounded-xl outline-none focus:border-[#A6192E] focus:ring-2 focus:ring-red-100">
                        @error('GRADE_ID')
                            <x-input-error :message="$message" />
                        @else
                            <p class="text-xs text-slate-500">Angka grade unik (mis. 1 sampai 13) yang masuk ke APPLIED_JOBTITLE &amp; EXPECTED_JOBTITLE.</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="create_grade_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kode Grade <span class="text-[#A6192E]">*</span>
                        </label>
                        <input type="text" name="GRADE_CODE" id="create_grade_code" maxlength="20" value="{{ old('GRADE_CODE') }}" required
                            placeholder="Contoh: NSTF, SVP, ASTMEN, MGM, GM"
                            class="uppercase placeholder:normal-case w-full px-3.5 py-2.5 text-sm bg-white border {{ $errors->has('GRADE_CODE') ? 'border-red-500 ring-1 ring-red-500' : 'border-slate-300' }} rounded-xl outline-none focus:border-[#A6192E] focus:ring-2 focus:ring-red-100">
                        @error('GRADE_CODE')
                            <x-input-error :message="$message" />
                        @else
                            <p class="text-xs text-slate-500">Kode grade akan otomatis diformat huruf kapital dan masuk ke APPLIED_GRADE.</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                        <button type="button" @click="openCreateModal = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-[#A6192E] hover:bg-[#7f1d1d] rounded-xl transition cursor-pointer">
                            Simpan Grade
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openEditModal = false" class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Edit Grade <span x-text="editData.id"></span></h3>
                        <p class="text-xs text-slate-500">Perbarui kode grade untuk angka grade ini.</p>
                    </div>
                    <button type="button" @click="openEditModal = false" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form :action="'{{ url('admin/grade') }}/' + editData.id" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="edit_id" :value="editData.id">

                    <div class="space-y-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Angka Grade</label>
                        <input type="text" :value="editData.id" readonly
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
                    </div>

                    <div class="space-y-1.5">
                        <label for="edit_grade_code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kode Grade <span class="text-[#A6192E]">*</span>
                        </label>
                        <input type="text" name="GRADE_CODE" id="edit_grade_code" maxlength="20" x-model="editData.code" required
                            class="uppercase placeholder:normal-case w-full px-3.5 py-2.5 text-sm bg-white border {{ $errors->has('GRADE_CODE') ? 'border-red-500 ring-1 ring-red-500' : 'border-slate-300' }} rounded-xl outline-none focus:border-[#A6192E] focus:ring-2 focus:ring-red-100">
                        @error('GRADE_CODE')
                            <x-input-error :message="$message" />
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                        <button type="button" @click="openEditModal = false"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-[#A6192E] hover:bg-[#7f1d1d] rounded-xl transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @click.away="openDeleteModal = false" class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-sm overflow-hidden p-6 text-center space-y-4">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Hapus Grade?</h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Grade <strong class="text-slate-800" x-text="deleteData.label"></strong> akan dihapus dari master <code>thrm_list_grade</code>.
                    </p>
                </div>
                <form :action="'{{ url('admin/grade') }}/' + deleteData.id" method="POST" class="flex items-center justify-center gap-2 pt-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" @click="openDeleteModal = false"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl transition cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
