<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Design Preview — Input Message &amp; Validasi Form</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen font-sans">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

        <header class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 text-[#B11116] border border-red-100 mb-2">
                    DEV / UI PLAYGROUND
                </span>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                    Katalog Input Message &amp; Validasi Form
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Perbandingan rekomendasi standar IMK (bagian atas) dengan seluruh gaya pesan di sekitar input yang saat ini ada di Sosro Career Hub (bagian bawah).
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="#preview-upload-dokumen-imk" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-[#B11116] hover:bg-red-800 text-white transition">Upload Dokumen IMK</a>
                <a href="#preview-city-select" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Tempat Lahir</a>
                <a href="#imk-input" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Rekomendasi IMK</a>
                <a href="#existing-counter" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Counter Biodata</a>
                <a href="#existing-register" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Register &amp; Login</a>
                <a href="#existing-sizes" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Perbedaan Ukuran</a>
                <a href="#existing-other" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">Helper &amp; Tanpa Teks</a>
            </div>
        </header>

        <section id="preview-upload-dokumen-imk" class="bg-white rounded-2xl border-2 border-[#B11116]/25 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="space-y-2 pb-5 border-b border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            PROTOTIPE IMK / HCI — UPLOAD DOKUMEN
                        </span>
                        <span class="text-xs font-medium text-slate-500">
                            Miller's Law Chunking • Gestalt Proximity • Error Prevention • Undoable Actions
                        </span>
                    </div>
                    <button type="button" id="imkDocSeedToggle"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-900 hover:bg-slate-800 text-white transition cursor-pointer shrink-0">
                        Isi Contoh Terunggah
                    </button>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Desain Upload Dokumen Berbasis Ilmu Interaksi Manusia &amp; Komputer
                </h2>
                <p class="text-xs text-slate-600 max-w-4xl leading-relaxed">
                    Alih-alih menampilkan 13 kotak file input besar sekaligus yang melelahkan secara visual dan kognitif, daftar berkas dipecah ke <strong>4 kelompok logis</strong> dengan baris ringkas <em>(high scannability)</em>, <strong>drag &amp; drop langsung di seluruh baris</strong>, validasi ukuran &amp; format seketika sebelum kirim, <strong>Quick Preview</strong>, dan <strong>Undo 5 detik</strong> saat menghapus file.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <p class="font-bold text-slate-900">1. Chunking (Miller's Law)</p>
                    <p class="text-slate-600 mt-1 leading-relaxed">13 berkas dipecah jadi 4 grup bermakna (3–4 item/grup) agar tidak membebani memori kerja pelamar.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <p class="font-bold text-slate-900">2. Gestalt Proximity</p>
                    <p class="text-slate-600 mt-1 leading-relaxed">Input Nomor Rekening BCA diletakkan tepat bersama unggah Buku Tabungan / SS m-Banking BCA dalam satu konteks.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <p class="font-bold text-slate-900">3. Error Prevention</p>
                    <p class="text-slate-600 mt-1 leading-relaxed">Tolak format salah (mis. PDF pada Pas Foto) &amp; ukuran &gt; 5 MB di sisi klien dengan pesan solusi, serta Reward Early pada No. Rekening.</p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <p class="font-bold text-slate-900">4. Progressive Disclosure &amp; Undo</p>
                    <p class="text-slate-600 mt-1 leading-relaxed">Dokumen opsional dilipat rapi; hapus berkas langsung berlaku dengan toast <strong>Urungkan (5 detik)</strong> tanpa pop-up berulang.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Kesiapan Kelengkapan Berkas</p>
                        <p id="imkDocOverallText" class="text-base font-extrabold text-slate-900 mt-0.5 tabular-nums">
                            0 dari 10 syarat wajib selesai
                        </p>
                    </div>
                    <span id="imkDocPercentBadge"
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 text-[#B11116] border border-red-200 tabular-nums self-start sm:self-auto">
                        0% Wajib Lengkap
                    </span>
                </div>

                <div class="w-full h-2.5 rounded-full bg-slate-200 overflow-hidden">
                    <div id="imkDocProgressBar" class="h-full bg-[#B11116] transition-all duration-300 rounded-full" style="width: 0%"></div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                    <a href="#imk-chunk-identitas" class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-700 truncate">1. Identitas</span>
                        <span id="imkPillIdentitas" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0">0/3</span>
                    </a>
                    <a href="#imk-chunk-keluarga" class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-700 truncate">2. Keluarga &amp; Foto</span>
                        <span id="imkPillKeluarga" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0">0/3</span>
                    </a>
                    <a href="#imk-chunk-pendidikan" class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-[#B11116]/40 transition flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-700 truncate">3. Pendidikan &amp; BCA</span>
                        <span id="imkPillPendidikan" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0">0/4</span>
                    </a>
                    <a href="#imk-chunk-opsional" class="p-2.5 rounded-xl bg-white border border-slate-200 hover:border-slate-300 transition flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-700 truncate">4. Opsional</span>
                        <span id="imkPillOpsional" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0">0/4</span>
                    </a>
                </div>
            </div>

            @php
                $imkChunkIdentitas = [
                    ['key' => 'ktp', 'label' => 'KTP', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan/foto e-KTP asli dengan NIK terlihat jelas.', 'highlight' => false],
                    ['key' => 'sim', 'label' => 'SIM', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan/foto SIM yang masih berlaku.', 'highlight' => false],
                    ['key' => 'npwp', 'label' => 'NPWP', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Kartu NPWP atau bukti NPWP digital (Coretax/DJP).', 'highlight' => false],
                ];
                $imkChunkKeluarga = [
                    ['key' => 'kk', 'label' => 'Kartu Keluarga (KK)', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan Kartu Keluarga terbaru yang terbaca utuh.', 'highlight' => false],
                    ['key' => 'akta_kelahiran', 'label' => 'Akta Kelahiran', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan Akta Kelahiran pelamar.', 'highlight' => false],
                    ['key' => 'pas_foto', 'label' => 'Pas Foto', 'mimes' => ['jpg', 'jpeg', 'png'], 'accept' => '.jpg,.jpeg,.png', 'format' => 'JPG/PNG • Maks 5 MB', 'note' => 'Wajib menggunakan pakaian batik dengan latar belakang polos.', 'highlight' => true],
                ];
                $imkChunkPendidikanBca = [
                    ['key' => 'buku_tabungan_bca', 'label' => 'Buku Tabungan BCA', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Jika tidak memiliki buku tabungan fisik, unggah screenshot aplikasi mobile banking BCA (BCA Mobile / myBCA) yang menunjukkan nomor rekening.', 'highlight' => true],
                    ['key' => 'ijazah', 'label' => 'Ijazah', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan ijazah pendidikan terakhir.', 'highlight' => false],
                    ['key' => 'transkrip_nilai', 'label' => 'Transkrip Nilai', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Scan transkrip nilai pendidikan terakhir.', 'highlight' => false],
                ];
                $imkChunkOpsional = [
                    ['key' => 'bpjs_kesehatan', 'label' => 'BPJS Kesehatan', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Tidak wajib. Unggah jika sudah memiliki kartu BPJS Kesehatan.', 'highlight' => false],
                    ['key' => 'bpjs_ketenagakerjaan', 'label' => 'BPJS Ketenagakerjaan (BPJS TK)', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Tidak wajib. Unggah jika sudah memiliki kartu BPJS Ketenagakerjaan.', 'highlight' => false],
                    ['key' => 'buku_nikah', 'label' => 'Buku Nikah', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Tidak wajib. Unggah khusus bagi pelamar yang sudah menikah.', 'highlight' => false],
                    ['key' => 'paklaring', 'label' => 'Paklaring (Surat Pengalaman Kerja)', 'mimes' => ['pdf', 'jpg', 'jpeg', 'png'], 'accept' => '.pdf,.jpg,.jpeg,.png', 'format' => 'PDF/JPG/PNG • Maks 5 MB', 'note' => 'Tidak wajib. Surat keterangan kerja dari perusahaan sebelumnya jika ada.', 'highlight' => false],
                ];
            @endphp

            <form id="imkDocDemoForm" class="space-y-6">
                <div id="imk-chunk-identitas" class="rounded-2xl border border-slate-200 overflow-hidden bg-white scroll-mt-6">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Grup 1 — Identitas &amp; Legalitas</h3>
                            <p class="text-xs text-slate-500">Seret file langsung ke baris dokumen atau klik tombol Unggah.</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#B11116] border border-red-200 shrink-0">3 Wajib</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($imkChunkIdentitas as $doc)
                            <div class="imk-doc-row p-4 sm:px-5 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                data-imk-doc="{{ $doc['key'] }}"
                                data-label="{{ $doc['label'] }}"
                                data-required="1"
                                data-chunk="identitas"
                                data-mimes="{{ implode(',', $doc['mimes']) }}"
                                data-default-note="{{ $doc['note'] }}"
                                data-highlight="0">
                                <div class="flex items-start gap-3 min-w-0 flex-1">
                                    <span data-row-status-icon class="mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">{{ $doc['label'] }} <span class="text-[#B11116]">*</span></span>
                                            <span class="text-xs text-slate-500">{{ $doc['format'] }}</span>
                                        </div>
                                        <p data-row-msg class="text-xs text-slate-500 leading-snug">{{ $doc['note'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pl-9 sm:pl-0" data-row-actions>
                                    <label for="imk_file_{{ $doc['key'] }}"
                                        class="px-3.5 py-1.5 rounded-xl bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                        Unggah
                                    </label>
                                    <input id="imk_file_{{ $doc['key'] }}" type="file" accept="{{ $doc['accept'] }}" class="sr-only" data-imk-input="{{ $doc['key'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="imk-chunk-keluarga" class="rounded-2xl border border-slate-200 overflow-hidden bg-white scroll-mt-6">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Grup 2 — Dokumen Keluarga &amp; Pas Foto</h3>
                            <p class="text-xs text-slate-500">Perhatikan ketentuan foto batik berlatar polos pada slot Pas Foto.</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#B11116] border border-red-200 shrink-0">3 Wajib</span>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($imkChunkKeluarga as $doc)
                            <div class="imk-doc-row p-4 sm:px-5 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                data-imk-doc="{{ $doc['key'] }}"
                                data-label="{{ $doc['label'] }}"
                                data-required="1"
                                data-chunk="keluarga"
                                data-mimes="{{ implode(',', $doc['mimes']) }}"
                                data-default-note="{{ $doc['note'] }}"
                                data-highlight="{{ $doc['highlight'] ? '1' : '0' }}">
                                <div class="flex items-start gap-3 min-w-0 flex-1">
                                    <span data-row-status-icon class="mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">{{ $doc['label'] }} <span class="text-[#B11116]">*</span></span>
                                            <span class="text-xs text-slate-500">{{ $doc['format'] }}</span>
                                            @if ($doc['highlight'])
                                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">Batik &amp; Latar Polos</span>
                                            @endif
                                        </div>
                                        <p data-row-msg class="text-xs {{ $doc['highlight'] ? 'text-amber-800 font-medium' : 'text-slate-500' }} leading-snug">{{ $doc['note'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pl-9 sm:pl-0" data-row-actions>
                                    <label for="imk_file_{{ $doc['key'] }}"
                                        class="px-3.5 py-1.5 rounded-xl bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                        Unggah
                                    </label>
                                    <input id="imk_file_{{ $doc['key'] }}" type="file" accept="{{ $doc['accept'] }}" class="sr-only" data-imk-input="{{ $doc['key'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="imk-chunk-pendidikan" class="rounded-2xl border border-slate-200 overflow-hidden bg-white scroll-mt-6">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Grup 3 — Rekening Payroll BCA &amp; Pendidikan</h3>
                            <p class="text-xs text-slate-500">Nomor rekening BCA disatukan berdekatan dengan unggah bukti tabungan (Prinsip Kedekatan Gestalt).</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#B11116] border border-red-200 shrink-0">Rekening + 3 Wajib</span>
                    </div>

                    <div class="p-4 sm:px-5 bg-blue-50/40 border-b border-slate-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <label for="imk_bank_code" class="text-xs font-bold text-slate-700">Kode Bank</label>
                                    <span class="text-[11px] font-semibold text-slate-500">Terkunci</span>
                                </div>
                                <input id="imk_bank_code" type="text" value="BCA" readonly
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-700 font-bold text-sm cursor-not-allowed">
                                <p class="text-xs text-slate-500">Payroll khusus Bank Central Asia.</p>
                            </div>

                            <div class="space-y-1">
                                <div class="flex items-center justify-between">
                                    <label for="imk_bank_account" class="text-xs font-bold text-slate-700">
                                        Nomor Rekening BCA <span class="text-[#B11116]">*</span>
                                    </label>
                                    <span id="imk_bank_counter" class="text-xs font-semibold tabular-nums text-slate-500">0 / 8–20 digit</span>
                                </div>
                                <input id="imk_bank_account" type="text" inputmode="numeric" maxlength="20"
                                    placeholder="Ketik 8–20 digit no. rekening..."
                                    aria-describedby="imk_bank_msg"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none transition">
                                <p id="imk_bank_msg" class="text-xs text-slate-500 flex items-center gap-1.5">
                                    Angka sesuai buku tabungan atau m-Banking BCA.
                                </p>
                            </div>

                            <div class="space-y-1">
                                <label for="imk_account_name" class="text-xs font-bold text-slate-700 block">
                                    Nama Pemilik Rekening
                                </label>
                                <input id="imk_account_name" type="text" value="BUDI SANTOSO"
                                    placeholder="Sesuai buku tabungan BCA"
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none transition">
                                <p class="text-xs text-slate-500">Default mengikuti nama lengkap Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($imkChunkPendidikanBca as $doc)
                            <div class="imk-doc-row p-4 sm:px-5 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                data-imk-doc="{{ $doc['key'] }}"
                                data-label="{{ $doc['label'] }}"
                                data-required="1"
                                data-chunk="pendidikan"
                                data-mimes="{{ implode(',', $doc['mimes']) }}"
                                data-default-note="{{ $doc['note'] }}"
                                data-highlight="{{ $doc['highlight'] ? '1' : '0' }}">
                                <div class="flex items-start gap-3 min-w-0 flex-1">
                                    <span data-row-status-icon class="mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">{{ $doc['label'] }} <span class="text-[#B11116]">*</span></span>
                                            <span class="text-xs text-slate-500">{{ $doc['format'] }}</span>
                                            @if ($doc['highlight'])
                                                <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[11px] font-bold">Bisa SS m-Banking BCA</span>
                                            @endif
                                        </div>
                                        <p data-row-msg class="text-xs {{ $doc['highlight'] ? 'text-amber-800 font-medium' : 'text-slate-500' }} leading-snug">{{ $doc['note'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pl-9 sm:pl-0" data-row-actions>
                                    <label for="imk_file_{{ $doc['key'] }}"
                                        class="px-3.5 py-1.5 rounded-xl bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                        Unggah
                                    </label>
                                    <input id="imk_file_{{ $doc['key'] }}" type="file" accept="{{ $doc['accept'] }}" class="sr-only" data-imk-input="{{ $doc['key'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <details id="imk-chunk-opsional" class="group rounded-2xl border border-slate-200 overflow-hidden bg-white scroll-mt-6">
                    <summary class="px-5 py-4 bg-slate-50 hover:bg-slate-100/70 flex items-center justify-between gap-3 cursor-pointer list-none transition [&::-webkit-details-marker]:hidden">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-extrabold text-slate-900">Grup 4 — Dokumen Tambahan / Opsional</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-200 text-slate-700">4 Opsional (Tidak Wajib)</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Klik untuk membuka jika memiliki BPJS Kesehatan, BPJS TK, Buku Nikah, atau Paklaring.
                            </p>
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
                        @foreach ($imkChunkOpsional as $doc)
                            <div class="imk-doc-row p-4 sm:px-5 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                data-imk-doc="{{ $doc['key'] }}"
                                data-label="{{ $doc['label'] }}"
                                data-required="0"
                                data-chunk="opsional"
                                data-mimes="{{ implode(',', $doc['mimes']) }}"
                                data-default-note="{{ $doc['note'] }}"
                                data-highlight="0">
                                <div class="flex items-start gap-3 min-w-0 flex-1">
                                    <span data-row-status-icon class="mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900">{{ $doc['label'] }}</span>
                                            <span class="text-xs text-slate-500">{{ $doc['format'] }}</span>
                                        </div>
                                        <p data-row-msg class="text-xs text-slate-500 leading-snug">{{ $doc['note'] }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pl-9 sm:pl-0" data-row-actions>
                                    <label for="imk_file_{{ $doc['key'] }}"
                                        class="px-3.5 py-1.5 rounded-xl bg-slate-700 hover:bg-slate-900 text-white text-xs font-bold cursor-pointer transition shadow-2xs">
                                        Unggah
                                    </label>
                                    <input id="imk_file_{{ $doc['key'] }}" type="file" accept="{{ $doc['accept'] }}" class="sr-only" data-imk-input="{{ $doc['key'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </details>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-0.5">
                        <p id="imkDocSubmitSummary" class="text-xs font-bold text-slate-800">
                            Masih kurang 10 syarat wajib (9 dokumen + Rekening BCA).
                        </p>
                        <p id="imkDocSubmitHint" class="text-xs text-slate-500">
                            Anda dapat menyimpan bertahap atau mencoba unggah file langsung di tiap baris.
                        </p>
                    </div>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold shadow-xs transition cursor-pointer shrink-0">
                        Simpan Kelengkapan Berkas
                    </button>
                </div>
            </form>

            <div id="imkDocPreviewModal"
                class="fixed inset-0 z-[110] hidden items-center justify-center p-4 bg-slate-900/65 backdrop-blur-xs"
                role="dialog" aria-modal="true" aria-labelledby="imkPreviewModalTitle">
                <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Quick Preview Berkas</p>
                            <h3 id="imkPreviewModalTitle" class="text-sm font-bold text-slate-900 truncate"></h3>
                        </div>
                        <button type="button" id="imkPreviewCloseBtn" aria-label="Tutup Pratinjau"
                            class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm flex items-center justify-center cursor-pointer transition shrink-0">
                            &times;
                        </button>
                    </div>
                    <div id="imkPreviewBody" class="p-6 bg-slate-50 flex flex-col items-center justify-center text-center min-h-[220px]"></div>
                </div>
            </div>

            <div id="imkUndoToast"
                class="fixed bottom-5 right-5 z-[120] hidden items-center gap-3 px-4 py-3 rounded-2xl bg-slate-900 text-white shadow-2xl border border-slate-700 text-xs">
                <span id="imkUndoToastText" class="font-medium"></span>
                <button type="button" id="imkUndoToastBtn"
                    class="px-3 py-1 rounded-lg bg-red-600 hover:bg-red-500 text-white font-bold cursor-pointer transition shrink-0">
                    Urungkan
                </button>
            </div>
        </section>

        <section id="preview-city-select" class="bg-white rounded-2xl border-2 border-[#B11116]/25 p-6 sm:p-7 shadow-sm space-y-6">
            <div class="space-y-1.5 pb-4 border-b border-slate-100">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-50 text-[#B11116] border border-red-200">
                        REVIEW KOMPONEN BARU
                    </span>
                    <span class="text-xs font-medium text-slate-500">514 Kabupaten &amp; Kota Resmi (38 Provinsi) + Mode Ketat</span>
                </div>
                <h2 class="text-xl font-bold text-slate-900">
                    Searchable Select — Tempat Lahir &amp; Kota / Kabupaten
                </h2>
                <p class="text-xs text-slate-600 max-w-3xl leading-relaxed">
                    Coba ketik <strong>"bekasi"</strong> atau <strong>"bandung"</strong> (opsi baru muncul setelah mengetik). Coba juga ketik typo seperti <strong>"jakrata"</strong> lalu klik di luar input / tekan Test Submit untuk melihat validasi ketat, atau pilih <strong>"Lainnya / Luar Negeri (Input Manual)"</strong>.
                </p>
            </div>

            <form id="demoCityForm" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label for="preview_place_of_birth" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Tempat Lahir (Kosong — Mode Create) <span class="text-[#B11116]">*</span>
                        </label>
                        <x-city-select
                            id="preview_place_of_birth"
                            name="preview_place_of_birth"
                            placeholder="Ketik untuk mencari kota / kabupaten..."
                            :required="true"
                        />
                        <span class="text-xs text-slate-500 block">Ketik minimal 1 huruf untuk melihat daftar 514 Kabupaten/Kota.</span>
                    </div>

                    <div class="space-y-1.5">
                        <label for="preview_place_of_birth_foreign" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Tempat Lahir (Terisi Luar Negeri — Mode Edit)
                        </label>
                        <x-city-select
                            id="preview_place_of_birth_foreign"
                            name="preview_place_of_birth_foreign"
                            value="SINGAPURA"
                            placeholder="Ketik untuk mencari kota / kabupaten..."
                        />
                        <span class="text-xs text-slate-500 block">Nilai lama di luar 514 kota otomatis terbuka di Mode Input Manual.</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#B11116] hover:bg-red-800 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Test Submit Validasi
                    </button>
                    <span id="demoCityResult" class="text-xs font-medium text-slate-600"></span>
                </div>
            </form>

            <script>
                document.getElementById('demoCityForm')?.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const v1 = document.getElementById('preview_place_of_birth')?.value || '-';
                    const v2 = document.getElementById('preview_place_of_birth_foreign')?.value || '-';
                    const out = document.getElementById('demoCityResult');
                    if (out) {
                        out.className = 'text-xs font-semibold text-emerald-700';
                        out.textContent = `Lolos validasi! Tersimpan: Tempat Lahir = "${v1}", Luar Negeri = "${v2}"`;
                    }
                });
            </script>
        </section>

        <section id="imk-input" class="bg-white rounded-2xl border-2 border-[#B11116]/20 p-6 sm:p-7 shadow-sm space-y-6">
            <div class="space-y-1.5 pb-5 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        REKOMENDASI STANDAR IMK / HCI
                    </span>
                    <span class="text-xs font-medium text-slate-400">Reward Early, Punish Late + WCAG 2.1 AA</span>
                </div>
                <h2 class="text-xl font-bold text-slate-900">
                    Desain Input Message yang Baik &amp; Benar (Coba Ketik Langsung di Bawah)
                </h2>
                <p class="text-xs text-slate-600 max-w-3xl leading-relaxed">
                    Setiap input cukup punya <strong>1 slot pesan</strong> (error menggantikan helper text agar tidak dobel), ukuran font seragam <strong>12px (`text-xs`)</strong>, warna helper kontras tinggi (<strong>`text-slate-500`</strong> bukan `gray-400`), ikon status agar ramah buta warna, dan validasi <strong>Reward Early, Punish Late</strong> (jangan langsung merah selagi user baru mengetik — tampilkan counter netral dulu, hijau begitu valid, baru merah saat pindah field / `blur`).
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <p class="font-bold text-slate-800">1. Reward Early, Punish Late</p>
                    <p class="text-slate-600 mt-0.5">Counter netral saat mengetik, langsung hijau saat valid, merah baru muncul saat <code class="text-[11px]">blur</code> / submit.</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <p class="font-bold text-slate-800">2. 1 Slot Pesan (Anti Dobel)</p>
                    <p class="text-slate-600 mt-0.5">Saat ada error, pesan error menggantikan helper text sehingga tidak bertumpuk 2 baris.</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <p class="font-bold text-slate-800">3. Kontras &amp; Ukuran Seragam</p>
                    <p class="text-slate-600 mt-0.5">Selalu <code class="text-[11px]">text-xs</code> (12px) + <code class="text-[11px]">text-slate-500</code> (WCAG AA), tidak ada lagi <code class="text-[11px]">text-[10px]</code> atau <code class="text-[11px]">gray-400</code>.</p>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                    <p class="font-bold text-slate-800">4. Ikon + Solusi Jelas</p>
                    <p class="text-slate-600 mt-0.5">Pesan error pakai ikon + solusi nyata (contoh: link <em>Masuk di sini</em> saat email sudah dipakai).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="imk_nik" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            NIK (Sesuai KTP) <span class="text-[#B11116]">*</span>
                        </label>
                        <span id="imk_nik_counter" class="text-xs font-semibold tabular-nums text-slate-500">0 / 16 digit</span>
                    </div>
                    <div class="relative">
                        <input id="imk_nik" type="text" inputmode="numeric" maxlength="16"
                            placeholder="Ketik 16 digit angka KTP..."
                            aria-describedby="imk_nik_msg"
                            class="w-full px-4 py-2.5 pr-10 bg-white rounded-xl border border-slate-300 text-slate-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-xs">
                        <span id="imk_nik_icon" class="hidden absolute inset-y-0 right-3 flex items-center pointer-events-none"></span>
                    </div>
                    <p id="imk_nik_msg" class="text-xs text-slate-500 flex items-center gap-1.5">
                        Masukkan 16 digit angka sesuai KTP. Coba ketik sebagian lalu klik di luar input.
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="imk_email_error" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Alamat Email (Contoh Error Server) <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative">
                        <input id="imk_email_error" type="email" value="budi.santoso@gmail.com" aria-invalid="true" aria-describedby="imk_email_msg"
                            class="w-full px-4 py-2.5 pr-10 bg-white rounded-xl border border-red-500 ring-2 ring-red-100 text-slate-900 text-sm outline-none shadow-xs">
                        <span class="absolute inset-y-0 right-3 flex items-center text-red-600 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </span>
                    </div>
                    <p id="imk_email_msg" role="alert" class="text-xs text-red-600 font-medium flex items-start gap-1.5 leading-snug">
                        <svg class="w-3.5 h-3.5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008" />
                        </svg>
                        <span>Email ini sudah terdaftar. Gunakan email lain atau <a href="#imk-input" class="underline font-bold hover:text-red-800">Masuk di sini</a>.</span>
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="imk_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Password Baru (Live Checklist) <span class="text-[#B11116]">*</span>
                    </label>
                    <input id="imk_password" type="password" placeholder="Ketik password minimal 8 karakter..."
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-xs">
                    <div class="flex flex-wrap gap-x-4 gap-y-1 pt-0.5 text-xs">
                        <span id="imk_pw_len" class="inline-flex items-center gap-1 text-slate-500 transition-colors">
                            <span class="w-3.5 h-3.5 rounded-full border border-slate-300 inline-flex items-center justify-center text-[10px]">•</span>
                            Minimal 8 karakter
                        </span>
                        <span id="imk_pw_num" class="inline-flex items-center gap-1 text-slate-500 transition-colors">
                            <span class="w-3.5 h-3.5 rounded-full border border-slate-300 inline-flex items-center justify-center text-[10px]">•</span>
                            Mengandung angka
                        </span>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="imk_email_locked" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Email Akun (Read-Only / Terkunci)
                        </label>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            Terkunci
                        </span>
                    </div>
                    <input id="imk_email_locked" type="email" value="budi.santoso@gmail.com" readonly
                        class="w-full px-4 py-2.5 bg-slate-100 rounded-xl border border-slate-200 text-slate-600 text-sm cursor-not-allowed outline-none">
                    <p class="text-xs text-slate-500">Mengikuti email akun yang terdaftar dan tidak dapat diubah di biodata.</p>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="imk_optional" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Username LinkedIn
                        </label>
                        <span class="text-xs font-normal text-slate-500">Opsional</span>
                    </div>
                    <input id="imk_optional" type="text" placeholder="Contoh: budi-santoso"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-slate-300 text-slate-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-xs">
                    <p class="text-xs text-slate-500">Cukup tulis username saja tanpa https://linkedin.com/in/.</p>
                </div>

                <div class="space-y-1.5">
                    <label for="imk_valid" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Kode Pos (State Valid) <span class="text-[#B11116]">*</span>
                    </label>
                    <div class="relative">
                        <input id="imk_valid" type="text" value="17132" readonly
                            class="w-full px-4 py-2.5 pr-10 bg-white rounded-xl border border-emerald-500 text-slate-900 text-sm outline-none shadow-xs">
                        <span class="absolute inset-y-0 right-3 flex items-center text-emerald-600 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-xs text-emerald-700 font-medium flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Kode pos valid (5 digit).
                    </p>
                </div>
            </div>
        </section>

        <div class="flex items-center gap-4 pt-2">
            <div class="h-px flex-1 bg-slate-200"></div>
            <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Input Message Existing di Web Anda Saat Ini</span>
            <div class="h-px flex-1 bg-slate-200"></div>
        </div>

        <section id="existing-counter" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">1. Live Digit Counter di Biodata (NIK, No. HP, Kode Pos)</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sumber: <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">biodata/create/biodata.blade.php</code> &amp; <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">biodata/edit.blade.php</code>
                    — Catatan IMK: langsung merah saat baru ketik 1 digit (premature error) &amp; helper awal pakai <code class="px-1 py-0.5 bg-slate-100 rounded">text-[11px] text-gray-400</code> (kontras rendah).
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label for="old_nik" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        NIK (Sesuai KTP) <span class="text-[#B11116]">*</span>
                    </label>
                    <input id="old_nik" type="text" inputmode="numeric" maxlength="16" placeholder="Coba ketik angka..."
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-gray-300 text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm">
                    <span id="old_msg_nik" class="text-[11px] text-gray-400 block transition-colors">Harus berisi 16 digit angka.</span>
                </div>

                <div class="space-y-1.5">
                    <label for="old_phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        No. Telepon / WA <span class="text-[#B11116]">*</span>
                    </label>
                    <input id="old_phone" type="tel" inputmode="numeric" maxlength="15" value="081234"
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-red-500 text-gray-900 text-sm outline-none shadow-sm">
                    <span class="text-[11px] text-red-600 font-medium block">Minimal 10 digit angka (6/10 digit).</span>
                </div>

                <div class="space-y-1.5">
                    <label for="old_postal" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                        Kode Pos KTP
                    </label>
                    <input id="old_postal" type="text" value="17132" readonly
                        class="w-full px-4 py-2.5 bg-white rounded-xl border border-emerald-500 text-gray-900 text-sm outline-none shadow-sm">
                    <span class="text-[11px] text-emerald-600 font-medium block">✓ Kode pos valid (5 digit).</span>
                </div>
            </div>
        </section>

        <section id="existing-register" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">2. Error Server + Helper Text Dobel &amp; Password Terpisah (Register)</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sumber: <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">resources/views/guest/register.blade.php</code>
                    — Catatan IMK: saat email sudah dipakai, pesan error (<code class="px-1 py-0.5 bg-slate-100 rounded">text-sm</code>) &amp; helper text tampil bertumpuk; error password ditaruh di bawah grid terpisah dari inputnya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-semibold text-gray-700 text-sm mb-1">Alamat Email</label>
                    <input type="email" value="budi.santoso@gmail.com" readonly
                        class="block w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none">
                    <p class="text-sm text-red-600 mt-1.5 font-medium">Email sudah terdaftar.</p>
                    <span class="text-xs text-gray-400 mt-1.5 block">Gunakan alamat email resmi yang aktif (contoh: nama@domain.com).</span>
                </div>

                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-gray-700 text-sm mb-1">Password</label>
                            <input type="password" value="12345" readonly
                                class="block w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none">
                            <span class="text-xs text-gray-400 mt-1 block">Minimal 8 karakter.</span>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 text-sm mb-1">Konfirmasi</label>
                            <input type="password" value="1234" readonly
                                class="block w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none">
                            <span class="text-xs text-gray-400 mt-1 block">Ulangi password di atas.</span>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-sm text-red-600 font-medium">Password minimal 8 karakter.</p>
                        <p class="text-sm text-red-600 font-medium">Konfirmasi password tidak cocok.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="existing-sizes" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">3. Perbedaan 3 Ukuran Font Error di Halaman Berbeda</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Saat ini ada 3 ukuran font error berbeda: <code class="px-1 py-0.5 bg-slate-100 rounded">text-sm</code> (Login/Register), <code class="px-1 py-0.5 bg-slate-100 rounded">text-xs</code> (Biodata/Keluarga/Pendidikan), dan <code class="px-1 py-0.5 bg-slate-100 rounded">text-[10px]</code> (Referensi Pengalaman Kerja).
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="space-y-1.5">
                    <label class="block font-semibold text-gray-700 text-sm">Login Admin (<code class="text-xs">text-sm</code>)</label>
                    <input type="email" value="salah@sosro.com" readonly class="block w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                    <p class="text-sm text-red-600 mt-1.5 font-medium">Email atau kata sandi salah.</p>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Biodata (<code class="normal-case">text-xs</code>)</label>
                    <input type="text" value="" readonly placeholder="Nama Lengkap" class="w-full px-4 py-2.5 bg-white rounded-xl border border-red-500 ring-1 ring-red-500 text-sm">
                    <p class="text-xs text-red-600 font-medium mt-1">Nama lengkap wajib diisi.</p>
                </div>

                <div class="space-y-1">
                    <label class="block text-[11px] font-semibold text-gray-600">Referensi Kerja (<code>text-[10px]</code>)</label>
                    <input type="text" value="" readonly placeholder="Nama Referensi" class="w-full px-3 py-2 bg-white rounded-xl border border-red-500 ring-1 ring-red-500 text-xs">
                    <p class="text-[10px] text-red-600 font-medium">Nomor telepon referensi maksimal 20 karakter.</p>
                </div>
            </div>
        </section>

        <section id="existing-other" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">4. Helper Text Admin &amp; Border Merah Tanpa Pesan Teks</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sumber: <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">modal-email.blade.php</code>, <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">admin/user/edit.blade.php</code>, dan Tinggi/Berat Badan di <code class="px-1.5 py-0.5 bg-slate-100 rounded text-slate-700">biodata.blade.php</code>.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block mb-2 text-sm font-semibold text-slate-700">Request Code FPTK (Modal)</label>
                    <input type="text" placeholder="Contoh: RCR20261117235" readonly class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm">
                    <p class="mt-1 text-xs text-slate-400">Kode FPTK dari HRIS yang akan disimpan ke data transfer HRIS.</p>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-semibold text-slate-700">Password User (Admin Edit)</label>
                    <input type="password" placeholder="••••••••" readonly class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm">
                    <p class="mt-1.5 text-xs text-slate-400 italic">Isi hanya jika ingin mengganti password user.</p>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tinggi Badan (cm) — Tanpa Pesan</label>
                    <input type="number" value="50" readonly class="w-full px-4 py-2.5 bg-white rounded-xl border border-red-500 text-sm">
                    <span class="text-[11px] text-slate-400 block">(Di biodata sekarang cuma merah border-nya, tidak ada teks keterangan min 100–250 cm)</span>
                </div>
            </div>
        </section>

    </div>

    <x-notification />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const imkNik = document.getElementById('imk_nik');
            const imkNikCounter = document.getElementById('imk_nik_counter');
            const imkNikMsg = document.getElementById('imk_nik_msg');
            const imkNikIcon = document.getElementById('imk_nik_icon');
            let nikTouched = false;

            const iconCheck = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
            const iconError = '<svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>';

            function updateImkNik(showErrorOnIncomplete) {
                imkNik.value = imkNik.value.replace(/[^0-9]/g, '');
                const len = imkNik.value.length;
                imkNikCounter.textContent = `${len} / 16 digit`;

                imkNik.classList.remove('border-slate-300', 'border-emerald-500', 'border-red-500', 'ring-2', 'ring-red-100');

                if (len === 16) {
                    imkNik.classList.add('border-emerald-500');
                    imkNik.removeAttribute('aria-invalid');
                    imkNikCounter.className = 'text-xs font-semibold tabular-nums text-emerald-700';
                    imkNikIcon.innerHTML = iconCheck;
                    imkNikIcon.classList.remove('hidden');
                    imkNikMsg.className = 'text-xs text-emerald-700 font-medium flex items-center gap-1.5';
                    imkNikMsg.innerHTML = `${iconCheck}<span>NIK valid (16 digit angka).</span>`;
                } else if (showErrorOnIncomplete && len > 0) {
                    imkNik.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                    imkNik.setAttribute('aria-invalid', 'true');
                    imkNikCounter.className = 'text-xs font-semibold tabular-nums text-red-600';
                    imkNikIcon.innerHTML = iconError;
                    imkNikIcon.classList.remove('hidden');
                    imkNikMsg.className = 'text-xs text-red-600 font-medium flex items-center gap-1.5';
                    imkNikMsg.innerHTML = `${iconError}<span>NIK masih kurang ${16 - len} digit lagi (wajib 16 digit sesuai KTP).</span>`;
                } else {
                    imkNik.classList.add('border-slate-300');
                    imkNik.removeAttribute('aria-invalid');
                    imkNikCounter.className = 'text-xs font-semibold tabular-nums text-slate-500';
                    imkNikIcon.classList.add('hidden');
                    imkNikMsg.className = 'text-xs text-slate-500 flex items-center gap-1.5';
                    imkNikMsg.textContent = len === 0
                        ? 'Masukkan 16 digit angka sesuai KTP. Coba ketik sebagian lalu klik di luar input.'
                        : `Sedang mengetik — butuh ${16 - len} digit lagi (tidak langsung merah sebelum selesai).`;
                }
            }

            imkNik.addEventListener('input', () => updateImkNik(nikTouched));
            imkNik.addEventListener('blur', () => {
                if (imkNik.value.length > 0 && imkNik.value.length < 16) {
                    nikTouched = true;
                    updateImkNik(true);
                }
            });

            const imkPw = document.getElementById('imk_password');
            const imkPwLen = document.getElementById('imk_pw_len');
            const imkPwNum = document.getElementById('imk_pw_num');

            function setCheck(el, ok, label) {
                el.className = ok
                    ? 'inline-flex items-center gap-1 text-emerald-700 font-medium transition-colors'
                    : 'inline-flex items-center gap-1 text-slate-500 transition-colors';
                el.innerHTML = ok
                    ? `<span class="w-3.5 h-3.5 rounded-full bg-emerald-600 text-white inline-flex items-center justify-center text-[10px]">✓</span>${label}`
                    : `<span class="w-3.5 h-3.5 rounded-full border border-slate-300 inline-flex items-center justify-center text-[10px]">•</span>${label}`;
            }

            imkPw.addEventListener('input', () => {
                setCheck(imkPwLen, imkPw.value.length >= 8, 'Minimal 8 karakter');
                setCheck(imkPwNum, /[0-9]/.test(imkPw.value), 'Mengandung angka');
            });

            const oldNik = document.getElementById('old_nik');
            const oldMsgNik = document.getElementById('old_msg_nik');
            oldNik.addEventListener('input', () => {
                oldNik.value = oldNik.value.replace(/[^0-9]/g, '');
                const len = oldNik.value.length;
                oldNik.classList.remove('border-gray-300', 'border-red-500', 'border-emerald-500');
                if (len === 0) {
                    oldNik.classList.add('border-gray-300');
                    oldMsgNik.className = 'text-[11px] text-gray-400 block transition-colors';
                    oldMsgNik.textContent = 'Harus berisi 16 digit angka.';
                } else if (len < 16) {
                    oldNik.classList.add('border-red-500');
                    oldMsgNik.className = 'text-[11px] text-red-600 font-medium block transition-colors';
                    oldMsgNik.textContent = `Masih kurang ${16 - len} digit lagi (${len}/16 digit).`;
                } else {
                    oldNik.classList.add('border-emerald-500');
                    oldMsgNik.className = 'text-[11px] text-emerald-600 font-medium block transition-colors';
                    oldMsgNik.textContent = '✓ NIK valid (16 digit).';
                }
            });

            const imkDocState = {};
            const imkDocRows = document.querySelectorAll('.imk-doc-row');
            const imkBankInput = document.getElementById('imk_bank_account');
            const imkBankCounter = document.getElementById('imk_bank_counter');
            const imkBankMsg = document.getElementById('imk_bank_msg');
            const imkSeedToggle = document.getElementById('imkDocSeedToggle');
            const imkPreviewModal = document.getElementById('imkDocPreviewModal');
            const imkPreviewTitle = document.getElementById('imkPreviewModalTitle');
            const imkPreviewBody = document.getElementById('imkPreviewBody');
            const imkPreviewClose = document.getElementById('imkPreviewCloseBtn');
            const imkUndoToast = document.getElementById('imkUndoToast');
            const imkUndoText = document.getElementById('imkUndoToastText');
            const imkUndoBtn = document.getElementById('imkUndoToastBtn');
            const imkDocForm = document.getElementById('imkDocDemoForm');
            let imkBankTouched = false;
            let imkSeeded = false;
            let imkLastDeleted = null;
            let imkUndoTimer = null;

            function formatImkBytes(bytes) {
                if (bytes >= 1048576) return (bytes / 1048576).toFixed(2).replace('.', ',') + ' MB';
                if (bytes >= 1024) return (bytes / 1024).toFixed(1).replace('.', ',') + ' KB';
                return bytes + ' B';
            }

            function isImkBankValid() {
                const len = imkBankInput ? imkBankInput.value.length : 0;
                return len >= 8 && len <= 20;
            }

            function updateImkBankUi(showErrorOnIncomplete) {
                if (!imkBankInput) return;
                imkBankInput.value = imkBankInput.value.replace(/[^0-9]/g, '');
                const len = imkBankInput.value.length;
                if (imkBankCounter) {
                    imkBankCounter.textContent = `${len} / 8–20 digit`;
                }

                imkBankInput.classList.remove('border-slate-300', 'border-emerald-500', 'border-red-500', 'ring-2', 'ring-red-100');

                if (len >= 8 && len <= 20) {
                    imkBankInput.classList.add('border-emerald-500');
                    if (imkBankCounter) imkBankCounter.className = 'text-xs font-semibold tabular-nums text-emerald-700';
                    if (imkBankMsg) {
                        imkBankMsg.className = 'text-xs text-emerald-700 font-medium flex items-center gap-1.5';
                        imkBankMsg.innerHTML = `${iconCheck}<span>Nomor rekening BCA valid (${len} digit).</span>`;
                    }
                } else if (showErrorOnIncomplete && len > 0) {
                    imkBankInput.classList.add('border-red-500', 'ring-2', 'ring-red-100');
                    if (imkBankCounter) imkBankCounter.className = 'text-xs font-semibold tabular-nums text-red-600';
                    if (imkBankMsg) {
                        imkBankMsg.className = 'text-xs text-red-600 font-medium flex items-center gap-1.5';
                        imkBankMsg.innerHTML = `${iconError}<span>Minimal 8 digit angka untuk rekening BCA (masih kurang ${8 - len} digit).</span>`;
                    }
                } else {
                    imkBankInput.classList.add('border-slate-300');
                    if (imkBankCounter) imkBankCounter.className = 'text-xs font-semibold tabular-nums text-slate-500';
                    if (imkBankMsg) {
                        imkBankMsg.className = 'text-xs text-slate-500 flex items-center gap-1.5';
                        imkBankMsg.textContent = len === 0
                            ? 'Angka sesuai buku tabungan atau m-Banking BCA.'
                            : `Sedang mengetik — butuh minimal ${8 - len} digit lagi.`;
                    }
                }
                refreshImkDocProgress();
            }

            function renderImkRow(row, errorMsg) {
                const key = row.dataset.imkDoc;
                const label = row.dataset.label;
                const isHighlight = row.dataset.highlight === '1';
                const defaultNote = row.dataset.defaultNote;
                const iconBox = row.querySelector('[data-row-status-icon]');
                const msgEl = row.querySelector('[data-row-msg]');
                const actionsEl = row.querySelector('[data-row-actions]');
                const fileData = imkDocState[key];

                row.classList.remove('bg-emerald-50/35', 'bg-red-50/35');

                if (errorMsg) {
                    row.classList.add('bg-red-50/35');
                    iconBox.className = 'mt-0.5 w-6 h-6 rounded-full border-2 border-red-500 bg-red-50 text-red-600 flex items-center justify-center shrink-0 transition';
                    iconBox.innerHTML = '<span class="text-xs font-extrabold">!</span>';
                    msgEl.className = 'text-xs text-red-600 font-medium leading-snug';
                    msgEl.setAttribute('role', 'alert');
                    msgEl.textContent = errorMsg;
                } else if (fileData) {
                    row.classList.add('bg-emerald-50/35');
                    iconBox.className = 'mt-0.5 w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 transition';
                    iconBox.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>';
                    msgEl.removeAttribute('role');
                    msgEl.className = 'text-xs text-emerald-700 font-semibold leading-snug';
                    msgEl.textContent = `✓ ${fileData.name} (${fileData.sizeText})`;
                } else {
                    iconBox.className = 'mt-0.5 w-6 h-6 rounded-full border-2 border-slate-300 bg-white text-slate-400 flex items-center justify-center shrink-0 transition';
                    iconBox.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>';
                    msgEl.removeAttribute('role');
                    msgEl.className = `text-xs ${isHighlight ? 'text-amber-800 font-medium' : 'text-slate-500'} leading-snug`;
                    msgEl.textContent = defaultNote;
                }

                const existingInput = document.getElementById(`imk_file_${key}`);
                if (fileData) {
                    actionsEl.innerHTML = '';
                    const viewBtn = document.createElement('button');
                    viewBtn.type = 'button';
                    viewBtn.className = 'px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold cursor-pointer transition';
                    viewBtn.textContent = 'Lihat';
                    viewBtn.addEventListener('click', () => openImkPreview(label, fileData));

                    const replaceLabel = document.createElement('label');
                    replaceLabel.htmlFor = `imk_file_${key}`;
                    replaceLabel.className = 'px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold cursor-pointer transition';
                    replaceLabel.textContent = 'Ganti';

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.className = 'px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-[#B11116] border border-red-100 text-xs font-bold cursor-pointer transition';
                    delBtn.textContent = 'Hapus';
                    delBtn.addEventListener('click', () => deleteImkDoc(key, row));

                    actionsEl.append(viewBtn, replaceLabel, delBtn, existingInput);
                } else {
                    actionsEl.innerHTML = '';
                    const uploadLabel = document.createElement('label');
                    uploadLabel.htmlFor = `imk_file_${key}`;
                    uploadLabel.className = `px-3.5 py-1.5 rounded-xl ${row.dataset.required === '1' ? 'bg-[#B11116] hover:bg-red-800' : 'bg-slate-700 hover:bg-slate-900'} text-white text-xs font-bold cursor-pointer transition shadow-2xs`;
                    uploadLabel.textContent = 'Unggah';
                    actionsEl.append(uploadLabel, existingInput);
                }
            }

            function refreshImkDocProgress() {
                const counts = { identitas: 0, keluarga: 0, pendidikan: 0, opsional: 0 };
                let reqUploaded = 0;

                imkDocRows.forEach((row) => {
                    const key = row.dataset.imkDoc;
                    const chunk = row.dataset.chunk;
                    if (imkDocState[key]) {
                        counts[chunk]++;
                        if (row.dataset.required === '1') {
                            reqUploaded++;
                        }
                    }
                });

                const bankOk = isImkBankValid();
                const pendidikanDone = counts.pendidikan + (bankOk ? 1 : 0);
                const totalDone = reqUploaded + (bankOk ? 1 : 0);
                const pct = Math.round((totalDone / 10) * 100);

                const overallEl = document.getElementById('imkDocOverallText');
                const pctBadge = document.getElementById('imkDocPercentBadge');
                const barEl = document.getElementById('imkDocProgressBar');
                const summaryEl = document.getElementById('imkDocSubmitSummary');

                if (overallEl) overallEl.textContent = `${totalDone} dari 10 syarat wajib selesai`;
                if (pctBadge) {
                    pctBadge.textContent = `${pct}% Wajib Lengkap`;
                    pctBadge.className = totalDone === 10
                        ? 'inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums self-start sm:self-auto'
                        : 'inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold bg-red-50 text-[#B11116] border border-red-200 tabular-nums self-start sm:self-auto';
                }
                if (barEl) {
                    barEl.style.width = `${pct}%`;
                    barEl.className = `h-full transition-all duration-300 rounded-full ${totalDone === 10 ? 'bg-emerald-600' : 'bg-[#B11116]'}`;
                }

                const setPill = (id, val, max) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    el.textContent = `${val}/${max}`;
                    el.className = val >= max
                        ? 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 tabular-nums shrink-0'
                        : 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 tabular-nums shrink-0';
                };
                setPill('imkPillIdentitas', counts.identitas, 3);
                setPill('imkPillKeluarga', counts.keluarga, 3);
                setPill('imkPillPendidikan', pendidikanDone, 4);
                setPill('imkPillOpsional', counts.opsional, 4);

                if (summaryEl) {
                    if (totalDone === 10) {
                        summaryEl.textContent = 'Semua syarat wajib lengkap — Siap Simpan Kelengkapan Berkas.';
                        summaryEl.className = 'text-xs font-bold text-emerald-700';
                    } else {
                        summaryEl.textContent = `Masih kurang ${10 - totalDone} syarat wajib (${9 - reqUploaded} dokumen${bankOk ? '' : ' + Rekening BCA'}).`;
                        summaryEl.className = 'text-xs font-bold text-slate-800';
                    }
                }
            }

            function handleImkFileSelection(row, file) {
                if (!file) return;
                const key = row.dataset.imkDoc;
                const allowed = (row.dataset.mimes || '').split(',').filter(Boolean);
                const ext = (file.name.split('.').pop() || '').toLowerCase();

                if (!allowed.includes(ext)) {
                    renderImkRow(row, `Format ".${ext || '?'}" ditolak. Gunakan ${allowed.map((x) => x.toUpperCase()).join('/')}.`);
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    renderImkRow(row, `Ukuran ${formatImkBytes(file.size)} melebihi batas maksimal 5 MB.`);
                    return;
                }

                const entry = {
                    name: file.name,
                    sizeText: formatImkBytes(file.size),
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

                imkDocState[key] = entry;
                renderImkRow(row, null);
                refreshImkDocProgress();
            }

            function deleteImkDoc(key, row) {
                const previous = imkDocState[key];
                if (!previous) return;
                delete imkDocState[key];
                const input = document.getElementById(`imk_file_${key}`);
                if (input) input.value = '';
                renderImkRow(row, null);
                refreshImkDocProgress();

                imkLastDeleted = { key, row, data: previous };
                if (imkUndoToast && imkUndoText) {
                    imkUndoText.textContent = `Berkas ${row.dataset.label} dihapus.`;
                    imkUndoToast.classList.remove('hidden');
                    imkUndoToast.classList.add('flex');
                    clearTimeout(imkUndoTimer);
                    imkUndoTimer = setTimeout(() => {
                        imkUndoToast.classList.add('hidden');
                        imkUndoToast.classList.remove('flex');
                        imkLastDeleted = null;
                    }, 5000);
                }
            }

            function openImkPreview(label, fileData) {
                if (!imkPreviewModal || !imkPreviewTitle || !imkPreviewBody) return;
                imkPreviewTitle.textContent = `${label} — ${fileData.name}`;
                if (fileData.isImage && fileData.dataUrl) {
                    imkPreviewBody.innerHTML = `<img src="${fileData.dataUrl}" alt="${label}" class="max-h-72 rounded-xl border border-slate-200 shadow-xs object-contain bg-white">`;
                } else {
                    imkPreviewBody.innerHTML = `
                        <div class="w-16 h-16 rounded-2xl bg-red-50 border border-red-200 text-[#B11116] flex items-center justify-center font-extrabold text-sm mb-3">
                            ${fileData.isImage ? 'IMG' : 'PDF'}
                        </div>
                        <p class="text-sm font-bold text-slate-900">${fileData.name}</p>
                        <p class="text-xs text-slate-500 mt-1">${fileData.sizeText} • Berkas siap diverifikasi tim HR</p>
                    `;
                }
                imkPreviewModal.classList.remove('hidden');
                imkPreviewModal.classList.add('flex');
            }

            function closeImkPreview() {
                if (!imkPreviewModal) return;
                imkPreviewModal.classList.add('hidden');
                imkPreviewModal.classList.remove('flex');
            }

            imkDocRows.forEach((row) => {
                const key = row.dataset.imkDoc;
                row.addEventListener('change', (e) => {
                    if (e.target && e.target.matches(`#imk_file_${key}`) && e.target.files[0]) {
                        handleImkFileSelection(row, e.target.files[0]);
                    }
                });
                row.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    row.classList.add('bg-red-50/60');
                });
                row.addEventListener('dragleave', () => {
                    row.classList.remove('bg-red-50/60');
                });
                row.addEventListener('drop', (e) => {
                    e.preventDefault();
                    row.classList.remove('bg-red-50/60');
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
                        handleImkFileSelection(row, e.dataTransfer.files[0]);
                    }
                });
            });

            if (imkBankInput) {
                imkBankInput.addEventListener('input', () => updateImkBankUi(imkBankTouched));
                imkBankInput.addEventListener('blur', () => {
                    if (imkBankInput.value.length > 0 && !isImkBankValid()) {
                        imkBankTouched = true;
                        updateImkBankUi(true);
                    }
                });
            }

            if (imkUndoBtn) {
                imkUndoBtn.addEventListener('click', () => {
                    if (!imkLastDeleted) return;
                    imkDocState[imkLastDeleted.key] = imkLastDeleted.data;
                    renderImkRow(imkLastDeleted.row, null);
                    refreshImkDocProgress();
                    imkLastDeleted = null;
                    clearTimeout(imkUndoTimer);
                    imkUndoToast?.classList.add('hidden');
                    imkUndoToast?.classList.remove('flex');
                });
            }

            imkPreviewClose?.addEventListener('click', closeImkPreview);
            imkPreviewModal?.addEventListener('click', (e) => {
                if (e.target === imkPreviewModal) closeImkPreview();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && imkPreviewModal && !imkPreviewModal.classList.contains('hidden')) {
                    closeImkPreview();
                }
            });

            if (imkSeedToggle) {
                imkSeedToggle.addEventListener('click', () => {
                    imkSeeded = !imkSeeded;
                    if (imkSeeded) {
                        imkSeedToggle.textContent = 'Reset Simulasi';
                        if (imkBankInput) imkBankInput.value = '8810234567';
                        const samples = {
                            ktp: { name: 'e-KTP_Budi_Santoso.pdf', sizeText: '420,5 KB', isImage: false, dataUrl: null },
                            sim: { name: 'SIM_A_Budi_Santoso.jpg', sizeText: '615,2 KB', isImage: true, dataUrl: null },
                            npwp: { name: 'NPWP_Digital_DJP.pdf', sizeText: '284,0 KB', isImage: false, dataUrl: null },
                            kk: { name: 'Kartu_Keluarga_2026.pdf', sizeText: '812,4 KB', isImage: false, dataUrl: null },
                            pas_foto: { name: 'Pas_Foto_Batik_Polos.png', sizeText: '540,8 KB', isImage: true, dataUrl: null },
                            buku_tabungan_bca: { name: 'SS_myBCA_Rekening.jpg', sizeText: '310,1 KB', isImage: true, dataUrl: null },
                            ijazah: { name: 'Ijazah_S1_Teknik.pdf', sizeText: '1,24 MB', isImage: false, dataUrl: null },
                        };
                        imkDocRows.forEach((row) => {
                            const key = row.dataset.imkDoc;
                            if (samples[key]) imkDocState[key] = samples[key];
                            else delete imkDocState[key];
                            renderImkRow(row, null);
                        });
                    } else {
                        imkSeedToggle.textContent = 'Isi Contoh Terunggah';
                        if (imkBankInput) imkBankInput.value = '';
                        imkBankTouched = false;
                        imkDocRows.forEach((row) => {
                            delete imkDocState[row.dataset.imkDoc];
                            renderImkRow(row, null);
                        });
                    }
                    updateImkBankUi(false);
                });
            }

            imkDocForm?.addEventListener('submit', (e) => {
                e.preventDefault();
                const hintEl = document.getElementById('imkDocSubmitHint');
                if (imkBankInput && imkBankInput.value.length > 0 && !isImkBankValid()) {
                    imkBankTouched = true;
                    updateImkBankUi(true);
                    imkBankInput.focus();
                    return;
                }
                const uploadedCount = Object.keys(imkDocState).length;
                if (hintEl) {
                    hintEl.className = 'text-xs font-semibold text-emerald-700';
                    hintEl.textContent = `Simulasi tersimpan: ${uploadedCount} berkas terunggah${isImkBankValid() ? ' & Rekening BCA valid (' + imkBankInput.value + ')' : ''}.`;
                }
            });
        });
    </script>
</body>

</html>
