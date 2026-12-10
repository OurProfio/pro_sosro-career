<div id="stage-email-modal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 items-center justify-center overflow-y-auto overflow-x-hidden bg-black/40 p-4">

    <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="relative bg-white rounded-2xl shadow-xl">

            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-200">
                <div>
                    <h3 id="modal-title" class="text-lg font-bold text-slate-800">
                        Data Tahapan Applicant
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        Lengkapi data yang dibutuhkan untuk tahapan ini.
                    </p>
                </div>

                <button type="button" data-modal-hide="stage-email-modal"
                    class="inline-flex items-center justify-center w-9 h-9 text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-600 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="stage-email-form" action="" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PATCH')

                <input type="hidden" name="stages_id" id="modal-stage-id">
                <input type="hidden" name="status" id="modal-status" value="accepted" disabled>

                <div class="px-6 py-6 space-y-5">

                    <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl">
                        <p class="text-xs text-slate-400 mb-1">
                            Applicant
                        </p>

                        <p id="modal-applicant-name" class="text-sm font-semibold text-slate-800">
                            -
                        </p>

                        <p id="modal-applicant-email" class="text-xs text-slate-500 mt-1">
                            -
                        </p>
                    </div>

                    <div id="modal-stage-wrapper">
                        <label for="modal-stage-name" class="block mb-2 text-sm font-semibold text-slate-700">
                            Stage
                        </label>

                        <input type="text" id="modal-stage-name"
                            class="block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700"
                            readonly>
                    </div>

                    <div id="stage-fields">

                        <div id="fields-psikotes" class="stage-fields hidden space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="psikotes_date" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Tanggal Pelaksanaan
                                    </label>
                                    <input type="date" name="psikotes_date" id="psikotes_date"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                                <div>
                                    <label for="psikotes_time" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Batas Waktu / Jam
                                    </label>
                                    <input type="time" name="psikotes_time" id="psikotes_time"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                            </div>

                            <div>
                                <label for="psikotes_link" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Link Psikotes
                                </label>
                                <input type="url" name="psikotes_link" id="psikotes_link" placeholder="https://..."
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>

                            <div>
                                <label for="psikotes_code" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Kode Psikotes
                                </label>
                                <input type="text" name="psikotes_code" id="psikotes_code"
                                    placeholder="Masukkan kode psikotes"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>
                        </div>

                        <div id="fields-interview" class="stage-fields hidden space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="interview_date" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Tanggal Interview
                                    </label>
                                    <input type="date" name="interview_date" id="interview_date"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                                <div>
                                    <label for="interview_time" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Jam Interview
                                    </label>
                                    <input type="time" name="interview_time" id="interview_time"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                            </div>

                            <div>
                                <label for="interview_type" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Metode Interview
                                </label>
                                <select name="interview_type" id="interview_type"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                    <option value="online">Online</option>
                                    <option value="offline">Offline</option>
                                </select>
                            </div>

                            <div id="interview-online-field">
                                <label for="interview_link" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Link GMeet / Zoom
                                </label>
                                <input type="url" name="interview_link" id="interview_link"
                                    placeholder="https://meet.google.com/..."
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>

                            <div id="interview-offline-field" class="hidden">
                                <label for="interview_address" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Alamat Interview
                                </label>
                                <textarea name="interview_address" id="interview_address" rows="3" placeholder="Masukkan alamat interview"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"></textarea>
                            </div>
                        </div>

                        <div id="fields-mcu" class="stage-fields hidden space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="mcu_date" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Tanggal MCU
                                    </label>
                                    <input type="date" name="mcu_date" id="mcu_date"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                                <div>
                                    <label for="mcu_time" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Jam MCU
                                    </label>
                                    <input type="time" name="mcu_time" id="mcu_time"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                            </div>

                            <div>
                                <label for="mcu_location" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Nama Rumah Sakit / Klinik
                                </label>
                                <input type="text" name="mcu_location" id="mcu_location" placeholder="Contoh: RS Siloam / Klinik Kimia Farma"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>

                            <div>
                                <label for="mcu_address" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Alamat Lengkap RS / Klinik
                                </label>
                                <textarea name="mcu_address" id="mcu_address" rows="3" placeholder="Masukkan alamat lengkap RS / Klinik"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"></textarea>
                            </div>
                        </div>

                        <div id="fields-konfirmasi-user" class="stage-fields hidden space-y-4">
                            <div>
                                <label for="user_email" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Email User
                                </label>
                                <input type="email" name="user_email" id="user_email" placeholder="contoh: manager@sosro.co.id"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                <p class="mt-1.5 text-xs text-slate-500">Link konfirmasi akan dikirim ke email ini, bukan ke kandidat.</p>
                            </div>
                        </div>

                        <div id="fields-offering" class="stage-fields hidden space-y-4">
                            <div class="bg-white rounded-xl border border-amber-200 border-l-4 border-l-amber-500 p-3.5 flex items-start gap-3 shadow-xs">
                                <div class="shrink-0 w-7 h-7 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed pt-0.5">
                                    Email pemberitahuan tahap <strong class="text-slate-900">Offering Letter</strong> akan dikirimkan secara otomatis kepada kandidat.
                                </p>
                            </div>
                        </div>

                        <div id="fields-study-case" class="stage-fields hidden space-y-4">
                            <div>
                                <label for="study_case_file" class="block mb-2 text-sm font-semibold text-slate-700">
                                    File Materi Study Case (PDF)
                                </label>
                                <input type="file" name="study_case_file" id="study_case_file" accept=".pdf"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600">
                            </div>

                            <div>
                                <label for="study_case_link" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Link Google Drive
                                </label>
                                <input type="url" name="study_case_link" id="study_case_link"
                                    placeholder="https://drive.google.com/..."
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>
                        </div>

                        <div id="fields-panel-bod" class="stage-fields hidden space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="panel_bod_date" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Tanggal Interview BOD
                                    </label>
                                    <input type="date" name="panel_bod_date" id="panel_bod_date"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                                <div>
                                    <label for="panel_bod_time" class="block mb-2 text-sm font-semibold text-slate-700">
                                        Jam Interview BOD
                                    </label>
                                    <input type="time" name="panel_bod_time" id="panel_bod_time"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                </div>
                            </div>

                            <div>
                                <label for="panel_bod_type" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Metode Interview
                                </label>
                                <select name="panel_bod_type" id="panel_bod_type"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                    <option value="online">Online</option>
                                    <option value="offline">Offline</option>
                                </select>
                            </div>

                            <div id="panel-bod-online-field">
                                <label for="panel_bod_link" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Link GMeet / Zoom
                                </label>
                                <input type="url" name="panel_bod_link" id="panel_bod_link"
                                    placeholder="https://meet.google.com/..."
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>

                            <div id="panel-bod-offline-field" class="hidden">
                                <label for="panel_bod_address" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Alamat Interview
                                </label>
                                <textarea name="panel_bod_address" id="panel_bod_address" rows="3" placeholder="Masukkan alamat interview"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"></textarea>
                            </div>
                        </div>

                        <div id="fields-document" class="stage-fields hidden space-y-4">
                            <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-emerald-600 p-3.5 flex items-start gap-3 shadow-xs">
                                <div class="shrink-0 w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed pt-0.5">
                                    Email <strong>Pengumpulan Berkas Calon Karyawan</strong> akan dikirim otomatis kepada kandidat.
                                </p>
                            </div>

                            <div>
                                <label for="document_deadline" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Batas Pengumpulan Berkas (Tanggal &amp; Jam)
                                </label>
                                <input type="datetime-local" name="document_deadline" id="document_deadline"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                <p class="mt-1 text-xs text-slate-500">Opsional — akan ditampilkan sebagai batas waktu (WIB) pada email pengumpulan berkas.</p>
                            </div>
                        </div>

                        <div id="fields-accept" class="stage-fields hidden space-y-4">

                            <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-emerald-600 p-3.5 flex items-center gap-3 shadow-xs">
                                <div class="shrink-0 w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </div>
                                <p class="text-xs text-slate-600">
                                    Template email: <strong id="modal-office-type" class="text-slate-900">-</strong>
                                </p>
                            </div>

                            <div>
                                <label for="request_code" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Request Code FPTK <span class="text-red-600">*</span>
                                </label>

                                <input type="text" name="request_code" id="request_code"
                                    placeholder="Contoh: RCR20261117235"
                                    class="uppercase placeholder:normal-case block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                <p class="mt-1 text-xs text-slate-500">Kode FPTK dari HRIS yang akan disimpan ke data transfer HRIS.</p>
                            </div>

                            <div class="relative">
                                <label for="position_search" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Posisi HRIS (Position) <span class="text-red-600">*</span>
                                </label>
                                <input type="hidden" name="position_id" id="position_id" value="">
                                <input type="text" id="position_search" autocomplete="off"
                                    placeholder="Ketik nama atau ID posisi (contoh: RECRUITMENT STAFF / 42036)..."
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                <div id="position_dropdown"
                                    class="hidden absolute z-50 mt-1 max-h-56 w-full overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-lg">
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Pilih posisi dari master THRMPosition HRIS untuk Applied &amp; Expected Position.</p>
                            </div>

                            <div>
                                <label for="grade_id" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Grade <span class="text-red-600">*</span>
                                </label>
                                <select name="grade_id" id="grade_id"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                    <option value="">-- Pilih Grade --</option>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->GRADE_ID }}">{{ $grade->GRADE_LABEL }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-slate-500">Kode grade masuk ke Applied Grade dan angkanya masuk ke Applied &amp; Expected Job Title HRIS.</p>
                            </div>

                            <div>
                                <label for="start_date" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Tanggal Mulai Kerja
                                </label>

                                <input type="date" name="start_date" id="start_date"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            </div>

                            <div>
                                <label for="work_address" class="block mb-2 text-sm font-semibold text-slate-700">
                                    Alamat Lokasi Hari Pertama
                                </label>

                                <textarea name="work_address" id="work_address" rows="3" placeholder="Masukkan alamat lokasi"
                                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"></textarea>
                            </div>

                        </div>

                        <div id="fields-reject" class="stage-fields hidden space-y-4">
                            <div class="bg-white rounded-xl border border-red-200 border-l-4 border-l-red-600 p-3.5 flex items-start gap-3 shadow-xs">
                                <div class="shrink-0 w-7 h-7 rounded-lg bg-red-50 text-red-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" /></svg>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed pt-0.5">
                                    Email penolakan akan dikirimkan secara otomatis kepada kandidat.
                                </p>
                            </div>
                        </div>

                        <div id="fields-none" class="stage-fields hidden">
                            <div class="bg-white rounded-xl border border-slate-200 border-l-4 border-l-blue-600 p-3.5 flex items-start gap-3 shadow-xs">
                                <div class="shrink-0 w-7 h-7 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed pt-0.5">
                                    Tahapan ini tidak membutuhkan input tambahan.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div id="modal-notes-wrapper" class="hidden">
                        <label for="modal-notes" class="block mb-2 text-sm font-semibold text-slate-700">
                            Catatan HR
                        </label>
                        <textarea name="notes" id="modal-notes" rows="3" maxlength="2000" disabled
                            placeholder="Contoh: hasil interview, kekuatan & kekurangan kandidat"
                            class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"></textarea>
                        <p class="mt-1 text-xs text-slate-500">Catatan ini terlihat di detail pelamar dan oleh user saat konfirmasi.</p>
                    </div>

                </div>

                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200">

                    <button type="button" data-modal-hide="stage-email-modal"
                        class="px-4 py-2.5 text-sm font-semibold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                        Batal
                    </button>

                    <button type="submit" id="modal-submit-btn"
                        class="px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <span>Lanjutkan</span>
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script>
    (function () {
        const positions = @json($positions->map(fn ($p) => ['id' => $p->POSITION_ID, 'name' => $p->POSITION_NAME_EN])->values());
        const searchInput = document.getElementById('position_search');
        const hiddenInput = document.getElementById('position_id');
        const dropdown = document.getElementById('position_dropdown');
        const form = document.getElementById('stage-email-form');

        if (!searchInput || !hiddenInput || !dropdown) {
            return;
        }

        function renderOptions(query) {
            const q = (query || '').trim().toLowerCase();
            const filtered = q === ''
                ? positions.slice(0, 50)
                : positions.filter(p =>
                    String(p.id).includes(q) || (p.name || '').toLowerCase().includes(q)
                ).slice(0, 50);

            dropdown.innerHTML = '';

            if (filtered.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'px-3 py-2 text-xs text-slate-400';
                empty.textContent = 'Posisi tidak ditemukan.';
                dropdown.appendChild(empty);
                return;
            }

            filtered.forEach(p => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'flex w-full items-center justify-between px-3 py-2 text-left text-sm text-slate-700 hover:bg-emerald-50 hover:text-emerald-700';
                const nameSpan = document.createElement('span');
                nameSpan.className = 'truncate';
                nameSpan.textContent = p.name ?? '';

                const idSpan = document.createElement('span');
                idSpan.className = 'ml-2 shrink-0 text-xs text-slate-400';
                idSpan.textContent = String(p.id ?? '');

                btn.append(nameSpan, idSpan);
                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    hiddenInput.value = p.id;
                    searchInput.value = `${p.name} (${p.id})`;
                    dropdown.classList.add('hidden');
                });
                dropdown.appendChild(btn);
            });
        }

        searchInput.addEventListener('focus', function () {
            renderOptions(this.value);
            dropdown.classList.remove('hidden');
        });

        searchInput.addEventListener('input', function () {
            hiddenInput.value = '';
            renderOptions(this.value);
            dropdown.classList.remove('hidden');
        });

        searchInput.addEventListener('blur', function () {
            setTimeout(() => dropdown.classList.add('hidden'), 150);
        });

        form?.addEventListener('reset', function () {
            hiddenInput.value = '';
            searchInput.value = '';
            dropdown.classList.add('hidden');
        });
    })();
</script>
