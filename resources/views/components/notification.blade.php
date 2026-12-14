@props([
    'requiredWarningTitle' => 'Lengkapi Biodata',
    'requiredWarningMessage' => 'Silakan lengkapi biodata Anda terlebih dahulu sebelum melamar pekerjaan.',
    'showScamAlert' => false,
])

@php
    $initialToasts = [];

    if (session('success') || session('status')) {
        $initialToasts[] = [
            'type' => 'success',
            'title' => 'Berhasil',
            'message' => (string) (session('success') ?? session('status')),
        ];
    }

    if (session('error')) {
        $initialToasts[] = [
            'type' => 'error',
            'title' => 'Terjadi Kesalahan',
            'message' => (string) session('error'),
        ];
    }

    if (session('warning') || request('required')) {
        $initialToasts[] = [
            'type' => 'warning',
            'title' => session('warning') ? 'Perhatian' : $requiredWarningTitle,
            'message' => (string) (session('warning') ?? $requiredWarningMessage),
        ];
    }

    if (session('info')) {
        $initialToasts[] = [
            'type' => 'info',
            'title' => 'Informasi',
            'message' => (string) session('info'),
        ];
    }

    if ($errors->any()) {
        $initialToasts[] = [
            'type' => 'error',
            'title' => 'Validasi Gagal',
            'message' => (string) $errors->first(),
        ];
    }

    $toastThemes = [
        'success' => [
            'role' => 'status',
            'border' => 'border-slate-200 border-l-emerald-600',
            'iconBg' => 'bg-emerald-50 text-emerald-700',
            'bar' => 'bg-emerald-500',
            'duration' => 4500,
        ],
        'error' => [
            'role' => 'alert',
            'border' => 'border-red-200 border-l-red-600',
            'iconBg' => 'bg-red-50 text-red-700',
            'bar' => 'bg-red-600',
            'duration' => 0,
        ],
        'warning' => [
            'role' => 'alert',
            'border' => 'border-amber-200 border-l-amber-500',
            'iconBg' => 'bg-amber-50 text-amber-700',
            'bar' => 'bg-amber-500',
            'duration' => 6500,
        ],
        'info' => [
            'role' => 'status',
            'border' => 'border-slate-200 border-l-blue-600',
            'iconBg' => 'bg-blue-50 text-blue-700',
            'bar' => 'bg-blue-600',
            'duration' => 4500,
        ],
    ];
@endphp

@if ($showScamAlert)
    <div data-scam-alert="1" x-data="{ open: true }" x-show="open" x-cloak @click.self="open = false"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm flex justify-center items-center z-[60] px-3"
        style="background-color: rgba(0, 0, 0, 0.4); z-index: 60;">
        <div class="bg-white max-w-lg w-full mx-auto max-h-[90dvh] overflow-y-auto p-5 sm:p-6 rounded-xl shadow-xl border-l-8 border-red-700 relative"
            style="border-left: 8px solid #b91c1c;">

            <button type="button" @click="open = false" aria-label="Tutup peringatan"
                class="absolute right-2.5 top-2.5 w-11 h-11 flex items-center justify-center rounded-full text-gray-500 hover:text-gray-700 hover:bg-slate-100 text-2xl font-bold cursor-pointer transition">
                &times;
            </button>

            <h2 class="text-xl sm:text-2xl font-bold text-red-700 mb-3 pr-10">⚠ Waspada Penipuan!</h2>

            <div class="text-gray-700 text-sm sm:text-base leading-relaxed space-y-3 text-left">
                <p><strong>HATI-HATI TERHADAP PENIPUAN LOWONGAN PEKERJAAN!</strong></p>
                <p>
                    Waspadalah terhadap pihak yang mengatasnamakan
                    <strong>PT Sinar Sosro Gunung Slamat</strong>.
                    Kami <strong>tidak pernah</strong> meminta pelamar membayar biaya apapun selama proses rekrutmen.
                </p>
                <p>
                    Pastikan hanya mengikuti prosedur resmi melalui:<br>
                    • LinkedIn: <strong>PT Sinar Sosro Gunung Slamat</strong><br>
                    • Instagram: <strong>@sosrocareer</strong><br>
                    • Tiktok: <strong>@lifeatsosro</strong>
                </p>
                <p>Jika Anda menerima tawaran mencurigakan, segera laporkan!</p>
            </div>
        </div>
    </div>
@endif

<div id="global-toast-container" aria-live="polite"
    class="fixed top-20 sm:top-5 left-3 right-3 sm:left-auto sm:right-5 z-[9999] flex flex-col gap-3 max-w-sm sm:w-[calc(100%-2.5rem)] pointer-events-none font-sans">
    @foreach ($initialToasts as $toast)
        @php
            $theme = $toastThemes[$toast['type']] ?? $toastThemes['info'];
        @endphp
        <div data-hci-toast data-duration="{{ $theme['duration'] }}" role="{{ $theme['role'] }}"
            class="pointer-events-auto bg-white rounded-xl border border-l-4 {{ $theme['border'] }} shadow-xl overflow-hidden transition-all duration-200">
            <div class="p-4 flex items-start gap-3">
                <div class="shrink-0 w-8 h-8 rounded-lg {{ $theme['iconBg'] }} flex items-center justify-center">
                    @if ($toast['type'] === 'success')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @elseif ($toast['type'] === 'error')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    @elseif ($toast['type'] === 'warning')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-slate-900" data-toast-title="{{ $toast['title'] }}">{{ $toast['title'] }}</p>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-toast-message="{{ $toast['message'] }}">{{ $toast['message'] }}</p>
                </div>
                <button type="button" aria-label="Tutup notifikasi"
                    class="hci-close-btn shrink-0 w-10 h-10 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            @if ($theme['duration'] > 0)
                <div class="h-1 bg-slate-100 w-full overflow-hidden">
                    <div class="hci-progress h-full {{ $theme['bar'] }}" style="width: 100%; transition: width {{ $theme['duration'] }}ms linear;"></div>
                </div>
            @endif
        </div>
    @endforeach
</div>

<script>
    (function () {
        if (window.__hciToastInitialized) {
            return;
        }
        window.__hciToastInitialized = true;

        function bindToastBehavior(toast, duration) {
            const dismiss = () => {
                if (toast.dataset.closing === '1') return;
                toast.dataset.closing = '1';
                toast.classList.add('opacity-0', '-translate-y-1');
                setTimeout(() => toast.remove(), 200);
            };

            const closeBtn = toast.querySelector('.hci-close-btn');
            if (closeBtn) {
                closeBtn.addEventListener('click', dismiss);
            }

            if (duration > 0) {
                let remaining = duration;
                let startTime = Date.now();
                let timer = setTimeout(dismiss, remaining);
                const bar = toast.querySelector('.hci-progress');

                requestAnimationFrame(() => {
                    if (bar) bar.style.width = '0%';
                });

                toast.addEventListener('mouseenter', () => {
                    clearTimeout(timer);
                    remaining = Math.max(0, remaining - (Date.now() - startTime));
                    if (bar) {
                        const pct = (remaining / duration) * 100;
                        bar.style.transition = 'none';
                        bar.style.width = pct + '%';
                    }
                });

                toast.addEventListener('mouseleave', () => {
                    startTime = Date.now();
                    const nextDuration = Math.max(500, remaining);
                    timer = setTimeout(dismiss, nextDuration);
                    if (bar) {
                        bar.style.transition = `width ${nextDuration}ms linear`;
                        requestAnimationFrame(() => {
                            bar.style.width = '0%';
                        });
                    }
                });
            }

            return dismiss;
        }

        const toastTranslationsEn = {
            // Titles
            'Berhasil': 'Success',
            'Terjadi Kesalahan': 'Error',
            'Perhatian': 'Warning',
            'Informasi': 'Information',
            'Validasi Gagal': 'Validation Failed',
            'Lengkapi Biodata': 'Complete Your Profile',
            'Batas Maksimum Tercapai': 'Maximum Limit Reached',
            'Tutup notifikasi': 'Close notification',

            // Auth & Verification messages
            'Email atau password yang Anda masukkan salah.': 'The email or password you entered is incorrect.',
            'Alamat email wajib diisi.': 'Email address is required.',
            'Format alamat email tidak valid.': 'Invalid email address format.',
            'Password wajib diisi.': 'Password is required.',
            'Akun ini terdaftar sebagai Admin. Silakan masuk melalui halaman login Admin.': 'This account is registered as an Admin. Please sign in via the Admin login page.',
            'Akun ini bukan akun Admin. Silakan masuk melalui halaman login Pelamar.': 'This is not an Admin account. Please sign in via the Applicant login page.',
            'Akun Anda telah dinonaktifkan. Silakan hubungi pihak administrator.': 'Your account has been deactivated. Please contact the administrator.',
            'Akun Anda telah dinonaktifkan.': 'Your account has been deactivated.',
            'Akun Admin Anda telah dinonaktifkan. Silakan hubungi Superadmin.': 'Your Admin account has been deactivated. Please contact the Superadmin.',
            'Akun Admin Anda telah dinonaktifkan.': 'Your Admin account has been deactivated.',
            'Link verifikasi telah dikirim ke email Anda. Silakan verifikasi email Anda terlebih dahulu.': 'A verification link has been sent to your email. Please verify your email first.',
            'Link verifikasi baru telah dikirim ke email Anda.': 'A new verification link has been sent to your email.',
            'Pendaftaran berhasil. Silakan cek email Anda untuk verifikasi akun.': 'Registration successful. Please check your email to verify your account.',
            'Email berhasil diverifikasi.': 'Email verified successfully.',
            'Email berhasil diverifikasi! Silakan masuk untuk melanjutkan.': 'Email verified successfully! Please sign in to continue.',

            // Contact, Feedback, Confirmation
            'Pesan Anda berhasil dikirim! Tim rekrutmen kami akan segera menindaklanjutinya.': 'Your message has been sent! Our recruitment team will follow up shortly.',
            'Terima kasih! Kritik dan saran berhasil dikirim.': 'Thank you! Your feedback has been submitted.',
            'Keputusan Anda telah disimpan.': 'Your decision has been saved.',
            'Proses seleksi kandidat ini sudah dilanjutkan oleh tim rekrutmen.': 'The selection process for this candidate has already been continued by the recruitment team.',
            'Nama lengkap wajib diisi.': 'Full name is required.',
            'Tujuan wilayah wajib dipilih.': 'Target region must be selected.',
            'Tujuan wilayah yang dipilih tidak valid.': 'The selected target region is invalid.',
            'Pesan wajib diisi.': 'Message is required.',

            // Application & Biodata
            'Silakan lengkapi biodata Anda terlebih dahulu sebelum melamar pekerjaan.': 'Please complete your profile first before applying for a job.',
            'Silakan lengkapi seluruh tahapan biodata Anda terlebih dahulu sebelum melamar pekerjaan.': 'Please complete all profile steps first before applying for a job.',
            'Lowongan pekerjaan ini sudah ditutup (melewati batas tanggal).': 'This job vacancy has closed (past the closing date).',
            'Lowongan pekerjaan ini sudah tidak aktif.': 'This job vacancy is no longer active.',
            'Anda sebelumnya telah melamar posisi ini dan tidak terpilih.': 'You have previously applied for this position and were not selected.',
            'Anda sebelumnya telah membatalkan lamaran untuk posisi ini.': 'You have previously cancelled your application for this position.',
            'Anda sudah melamar posisi pekerjaan ini.': 'You have already applied for this job position.',
            'Anda sudah mencapai batas maksimal 3 lamaran aktif yang sedang berjalan.': 'You have reached the maximum limit of 3 active ongoing applications.',
            'Berhasil melamar pekerjaan.': 'Successfully applied for the job.',
            'Lamaran ini sudah tidak dapat dibatalkan.': 'This application can no longer be cancelled.',
            'Lamaran pekerjaan berhasil dibatalkan.': 'Job application cancelled successfully.',
            'NIK harus terdiri dari tepat 16 digit angka.': 'National ID (NIK) must consist of exactly 16 digits.',
            'Nomor telepon harus antara 10 sampai 15 digit angka.': 'Phone number must be between 10 and 15 digits.',
        };

        function getActiveLang() {
            const docLang = document.documentElement.lang;
            if (docLang === 'en' || docLang === 'id') {
                return docLang;
            }
            return localStorage.getItem('preferred_lang') === 'en' ? 'en' : 'id';
        }

        function translateToastText(text, lang) {
            if (!text || lang !== 'en') return text ?? '';
            const trimmed = String(text).trim();
            if (toastTranslationsEn[trimmed]) {
                return toastTranslationsEn[trimmed];
            }
            const verifiedMatch = trimmed.match(/^Email untuk akun (.+) berhasil diverifikasi\.$/);
            if (verifiedMatch) {
                return `Email for account ${verifiedMatch[1]} has been verified.`;
            }
            return text;
        }

        function applyToastLanguage(lang) {
            const container = document.getElementById('global-toast-container');
            if (!container) return;

            container.querySelectorAll('[data-toast-title]').forEach((el) => {
                el.textContent = translateToastText(el.dataset.toastTitle, lang);
            });
            container.querySelectorAll('[data-toast-message]').forEach((el) => {
                el.textContent = translateToastText(el.dataset.toastMessage, lang);
            });
            container.querySelectorAll('.hci-close-btn').forEach((btn) => {
                btn.setAttribute('aria-label', translateToastText('Tutup notifikasi', lang));
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        window.showToast = function (type, title, message, options = {}) {
            const container = document.getElementById('global-toast-container');
            if (!container) return;

            const activeLang = getActiveLang();
            const rawTitle = String(title ?? '');
            const rawMessage = String(message ?? '');
            const renderedTitle = translateToastText(rawTitle, activeLang);
            const renderedMessage = translateToastText(rawMessage, activeLang);
            const closeLabel = translateToastText('Tutup notifikasi', activeLang);

            const themes = {
                success: {
                    role: 'status',
                    border: 'border-slate-200 border-l-emerald-600',
                    iconBg: 'bg-emerald-50 text-emerald-700',
                    bar: 'bg-emerald-500',
                    actionText: 'text-emerald-700 hover:text-emerald-800',
                    duration: 4500,
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>',
                },
                error: {
                    role: 'alert',
                    border: 'border-red-200 border-l-red-600',
                    iconBg: 'bg-red-50 text-red-700',
                    bar: 'bg-red-600',
                    actionText: 'text-red-700 hover:text-red-800',
                    duration: 0,
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>',
                },
                warning: {
                    role: 'alert',
                    border: 'border-amber-200 border-l-amber-500',
                    iconBg: 'bg-amber-50 text-amber-700',
                    bar: 'bg-amber-500',
                    actionText: 'text-amber-800 hover:text-amber-900',
                    duration: 6500,
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                },
                info: {
                    role: 'status',
                    border: 'border-slate-200 border-l-blue-600',
                    iconBg: 'bg-blue-50 text-blue-700',
                    bar: 'bg-blue-600',
                    actionText: 'text-blue-700 hover:text-blue-800',
                    duration: 4500,
                    icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                },
            };

            const theme = themes[type] || themes.info;
            const duration = typeof options.duration === 'number' ? options.duration : theme.duration;

            const toast = document.createElement('div');
            toast.setAttribute('role', theme.role);
            toast.className = `pointer-events-auto bg-white rounded-xl border border-l-4 ${theme.border} shadow-xl overflow-hidden transition-all duration-200 opacity-0 translate-y-2`;

            const actionHtml = options.actionLabel
                ? `<div class="mt-2"><button type="button" class="hci-action-btn text-xs font-bold ${theme.actionText} underline underline-offset-2 cursor-pointer">${escapeHtml(options.actionLabel)}</button></div>`
                : '';

            const progressHtml = duration > 0
                ? `<div class="h-1 bg-slate-100 w-full overflow-hidden"><div class="hci-progress h-full ${theme.bar}" style="width: 100%; transition: width ${duration}ms linear;"></div></div>`
                : '';

            toast.innerHTML = `
                <div class="p-4 flex items-start gap-3">
                    <div class="shrink-0 w-8 h-8 rounded-lg ${theme.iconBg} flex items-center justify-center">
                        ${theme.icon}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-900" data-toast-title="${escapeHtml(rawTitle)}">${escapeHtml(renderedTitle)}</p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed" data-toast-message="${escapeHtml(rawMessage)}">${escapeHtml(renderedMessage)}</p>
                        ${actionHtml}
                    </div>
                    <button type="button" aria-label="${escapeHtml(closeLabel)}" class="hci-close-btn shrink-0 w-10 h-10 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                ${progressHtml}
            `;

            container.prepend(toast);
            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-2');
            });

            const dismiss = bindToastBehavior(toast, duration);
            const actionBtn = toast.querySelector('.hci-action-btn');
            if (actionBtn) {
                actionBtn.addEventListener('click', () => {
                    if (typeof options.onAction === 'function') {
                        options.onAction();
                    }
                    dismiss();
                });
            }
        };

        window.addEventListener('sosro:language-changed', (event) => {
            const nextLang = event?.detail?.lang === 'en' ? 'en' : 'id';
            applyToastLanguage(nextLang);
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('#global-toast-container [data-hci-toast]').forEach((toast) => {
                const duration = parseInt(toast.dataset.duration || '0', 10);
                bindToastBehavior(toast, Number.isNaN(duration) ? 0 : duration);
            });
            applyToastLanguage(localStorage.getItem('preferred_lang') === 'en' ? 'en' : 'id');
        });
    })();
</script>
