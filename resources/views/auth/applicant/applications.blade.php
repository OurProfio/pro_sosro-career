@extends('auth.applicant.layouts.index')

@section('title', 'Riwayat Lamaran Saya')

@section('content')
    <div class="py-8 md:py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto font-figtree">
        {{-- Header Section --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl md:text-3xl text-gray-900 tracking-tight">
                    Riwayat <span class="text-[#B11116]">Lamaran Saya</span>
                </h2>
                <p class="text-gray-500 mt-1 font-medium text-sm">
                    Pantau status dan perkembangan lamaran pekerjaan Anda secara langsung.
                </p>
            </div>

            {{-- Counter Badge --}}
            @php
                $activeCount = $applications->whereNotIn('status', ['rejected', 'cancelled'])->count();
            @endphp
            <div
                class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-100 rounded-2xl shadow-sm self-start md:self-auto gap-4">
                <div class="flex items-center">
                    <div
                        class="w-8 h-8 rounded-xl bg-red-50 text-[#B11116] flex items-center justify-center mr-3 shrink-0 font-bold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] uppercase tracking-widest font-bold text-gray-400 leading-none mb-1">
                            Kuota Aktif
                        </span>
                        <span class="text-sm font-bold {{ $activeCount >= 3 ? 'text-amber-600' : 'text-gray-800' }} leading-none">
                            {{ $activeCount }} / 3 Posisi
                        </span>
                    </div>
                </div>
                <div class="h-8 w-px bg-gray-200"></div>
                <div class="flex flex-col">
                    <span class="text-[10px] uppercase tracking-widest font-bold text-gray-400 leading-none mb-1">
                        Total Riwayat
                    </span>
                    <span class="text-sm font-bold text-gray-600 leading-none">
                        {{ $applications->count() }} Lamaran
                    </span>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT AREA --}}
        @if ($applications->isEmpty())
            {{-- EMPTY STATE: Jika belum ada lamaran --}}
            <div
                class="bg-white rounded-2xl p-8 md:p-12 border border-gray-100 shadow-sm text-center max-w-2xl mx-auto my-6">
                <div
                    class="w-20 h-20 bg-red-50 text-[#B11116] rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">
                    Belum Ada Lamaran
                </h3>
                <p class="text-gray-500 text-sm leading-relaxed max-w-md mx-auto mb-8">
                    Sepertinya Anda belum melamar pekerjaan apapun saat ini. Jelajahi posisi menarik dan mulai karir Anda
                    bersama kami.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('applicant.dashboard') }}"
                        class="w-full sm:w-auto px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Dashboard
                    </a>

                    <a href="{{ route('guest.lowongan') }}"
                        class="w-full sm:w-auto px-6 py-2.5 bg-[#B11116] hover:bg-red-800 text-white font-bold text-xs rounded-xl shadow-md transition-all inline-flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Cari Lowongan Sekarang
                    </a>
                </div>
            </div>
        @else
            {{-- LIST STATE: Jika sudah melamar posisi --}}
            <div class="space-y-4">
                @foreach ($applications as $app)
                    <div
                        class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-400 font-medium">
                                    Melamar pada
                                    {{ \Carbon\Carbon::parse($app->created_at)->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-900">
                                {{ $app->job->title }}
                            </h3>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 font-medium">
                                <span class="flex items-center gap-1 min-w-0">
                                    <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span class="break-words">{{ $app->job->office?->name ?? '-' }}</span>
                                </span>
                                <span class="hidden sm:inline">•</span>
                                <span class="flex items-center gap-1 min-w-0">
                                    <svg class="w-4 h-4 shrink-0 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="break-words">{{ $app->job->location }}</span>
                                </span>
                            </div>
                        </div>

                        <div
                            class="flex flex-col sm:flex-row items-start sm:items-center gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-gray-100">
                            @php
                                $statusClasses = match (strtolower($app->status ?? 'pending')) {
                                    'accepted', 'hired' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'cancelled' => 'bg-gray-100 text-gray-600 border-gray-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };

                                $statusLabels = [
                                    'pending' => 'Dalam Peninjauan',
                                    'progress' => 'Sedang Diproses',
                                    'accepted' => 'Diterima',
                                    'hired' => 'Diterima',
                                    'rejected' => 'Ditolak',
                                    'cancelled' => 'Dibatalkan',
                                ];
                                $status = strtolower($app->status ?? 'pending');
                                $canCancel = ($status === 'pending');
                                $stageName = strtolower((string) $app->stage?->name);
                                $isDocumentStage = ($status === 'progress' && $stageName === 'lengkapi dokumen');
                            @endphp
                            @if ($app->stage && $status === 'progress')
                                <span class="px-3.5 py-1.5 border border-red-200 bg-red-50 text-[#B11116] rounded-xl text-xs font-bold">
                                    Tahap: {{ ucwords($app->stage->name) }}
                                </span>
                            @endif
                            <span class="px-3.5 py-1.5 border rounded-xl text-xs font-bold {{ $statusClasses }}">
                                Status: {{ $statusLabels[$status] ?? 'Dalam Peninjauan' }}
                            </span>

                            @if ($isDocumentStage)
                                <a href="{{ route('documents.index') }}"
                                    class="min-h-[40px] px-4 py-2 bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold rounded-xl transition-all inline-flex items-center gap-1.5 shadow-xs active:scale-95">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Lengkapi Berkas
                                </a>
                            @elseif ($status === 'accepted')
                                <a href="{{ route('documents.index') }}"
                                    class="min-h-[40px] px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition-all inline-flex items-center gap-1.5 shadow-2xs">
                                    Lihat Berkas
                                </a>
                            @endif

                            @if ($canCancel)
                                <button type="button"
                                    data-cancel-url="{{ route('applications.cancel', $app->id) }}" data-job-title="{{ $app->job->title ?? 'posisi ini' }}" onclick="bukaModalCancel(this.dataset.cancelUrl, this.dataset.jobTitle)"
                                    class="min-h-[40px] px-3.5 py-2 bg-white border border-gray-200 hover:border-red-300 hover:bg-red-50 text-gray-600 hover:text-[#B11116] text-xs font-semibold rounded-xl transition-all inline-flex items-center gap-1.5 cursor-pointer active:scale-95 shadow-sm"
                                    title="Batalkan Lamaran Ini">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Batalkan Lamaran
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex flex-col sm:flex-row sm:justify-between items-stretch sm:items-center gap-3 border-t border-gray-100 pt-6">
                <a href="{{ route('applicant.dashboard') }}"
                    class="w-full sm:w-auto min-h-[44px] px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs sm:text-sm rounded-xl transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>

                <a href="{{ route('guest.lowongan') }}"
                    class="w-full sm:w-auto min-h-[44px] px-6 py-2.5 bg-[#B11116] hover:bg-red-800 text-white font-bold text-xs sm:text-sm rounded-xl shadow-md transition-all inline-flex items-center justify-center gap-2 cursor-pointer active:scale-95">
                    Cari Lowongan Lainnya
                </a>
            </div>
        @endif
    </div>

    <div id="modalCancelApp" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all" role="dialog" aria-modal="true">
        <div class="bg-white w-full max-w-md max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl border border-slate-200 transform transition-all">
            <div class="p-6 text-center">
                <div class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 flex items-center justify-center text-[#B11116] mx-auto mb-4 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-slate-900">
                    Batalkan Lamaran Pekerjaan?
                </h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Apakah Anda yakin ingin membatalkan lamaran untuk posisi <span id="modalCancelJobTitle" class="font-semibold text-slate-800"></span>? Tindakan ini <span class="font-semibold text-[#B11116]">tidak dapat dibatalkan</span> kembali.
                </p>
            </div>
            <form id="formCancelApp" method="POST" class="px-6 py-4 bg-slate-50/70 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                @csrf
                @method('PATCH')
                <button type="button" onclick="tutupModalCancel()" class="min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-semibold text-sm transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 min-h-[44px] w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#B11116] hover:bg-[#940e13] text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                    Ya, Batalkan Lamaran
                </button>
            </form>
        </div>
    </div>

    <script>
        function bukaModalCancel(url, title) {
            const form = document.getElementById('formCancelApp');
            const titleEl = document.getElementById('modalCancelJobTitle');
            const modal = document.getElementById('modalCancelApp');

            if (form) form.action = url;
            if (titleEl) titleEl.textContent = title;
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function tutupModalCancel() {
            const modal = document.getElementById('modalCancelApp');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }

        document.getElementById('modalCancelApp')?.addEventListener('click', (e) => {
            if (e.target.id === 'modalCancelApp') tutupModalCancel();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !document.getElementById('modalCancelApp')?.classList.contains('hidden')) {
                tutupModalCancel();
            }
        });
    </script>
@endsection
