@props([
    'name' => '',
    'id' => null,
    'value' => '',
    'placeholder' => 'Cari atau pilih kota / kabupaten...',
    'required' => false,
    'hasError' => false,
    'scriptsOnly' => false,
])

@if (!$scriptsOnly)
    <div class="relative" data-city-select>
        <input type="text" @if ($id) id="{{ $id }}" @endif name="{{ $name }}"
            value="{{ $value }}" placeholder="{{ $placeholder }}" autocomplete="off" role="combobox"
            aria-autocomplete="list" aria-expanded="false" @if ($required) required @endif
            data-city-select-input
            {{ $attributes->merge([
                'class' =>
                    'uppercase placeholder:normal-case w-full px-4 pr-10 py-2.5 bg-white rounded-xl border ' .
                    ($hasError ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300') .
                    ' text-gray-900 text-sm transition-all focus:border-[#B11116] focus:ring-2 focus:ring-red-100 outline-none shadow-sm',
            ]) }}>
        <button type="button" tabindex="-1" data-city-select-toggle aria-label="Cari kota atau kabupaten" title="Ketik untuk mencari kota"
            class="absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-600 transition-colors cursor-pointer">
            <svg class="w-4 h-4" data-city-icon-search fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-4.35-4.35m1.35-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
            </svg>
            <svg class="w-4 h-4 hidden" data-city-icon-clear fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        <div data-city-select-menu
            class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto py-1">
            <ul data-city-select-list role="listbox" class="divide-y divide-slate-50 text-sm text-slate-800"></ul>
        </div>
    </div>
@endif

@once
    @php
        $indonesiaCities = array_values(array_unique(config('indonesia_cities', [])));
        sort($indonesiaCities);
    @endphp
    <script>
        (function() {
            window.__INDONESIA_CITIES = @json($indonesiaCities);
            if (window.__sosroCitySelectBound) return;
            window.__sosroCitySelectBound = true;

            const citySetLower = new Map();
            (window.__INDONESIA_CITIES || []).forEach(function(city) {
                citySetLower.set(city.toLowerCase(), city);
            });

            function getParts(wrapper) {
                return {
                    input: wrapper.querySelector('[data-city-select-input]'),
                    menu: wrapper.querySelector('[data-city-select-menu]'),
                    list: wrapper.querySelector('[data-city-select-list]'),
                    chevron: wrapper.querySelector('[data-city-select-chevron]'),
                    toggle: wrapper.querySelector('[data-city-select-toggle]'),
                };
            }

            function ensureFeedbackSlot(wrapper) {
                let slot = wrapper.nextElementSibling;
                if (!slot || !slot.hasAttribute('data-city-feedback')) {
                    slot = document.createElement('div');
                    slot.setAttribute('data-city-feedback', '1');
                    slot.className = 'mt-1.5 space-y-1 hidden';
                    wrapper.insertAdjacentElement('afterend', slot);
                }
                return slot;
            }

            function setInvalidState(wrapper, message) {
                const {
                    input
                } = getParts(wrapper);
                if (!input) return;

                input.setCustomValidity(message);
                input.classList.add('border-red-500', 'ring-1', 'ring-red-500');
                input.classList.remove('border-gray-300', 'border-amber-400', 'bg-amber-50/30');
                input.setAttribute('aria-invalid', 'true');

                const slot = ensureFeedbackSlot(wrapper);
                slot.classList.remove('hidden');
                slot.innerHTML = `
                    <p role="alert" class="text-xs font-medium text-red-600 flex items-start gap-1.5 leading-snug">
                        <svg class="w-3.5 h-3.5 shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                        <span>${message}</span>
                    </p>
                `;
            }

            function clearInvalidState(wrapper) {
                const {
                    input
                } = getParts(wrapper);
                if (!input) return;

                input.setCustomValidity('');
                input.classList.remove('border-red-500', 'ring-1', 'ring-red-500');
                if (wrapper.dataset.cityMode !== 'manual') {
                    input.classList.add('border-gray-300');
                }
                input.removeAttribute('aria-invalid');

                const slot = wrapper.nextElementSibling;
                if (slot && slot.hasAttribute('data-city-feedback') && wrapper.dataset.cityMode !== 'manual') {
                    slot.classList.add('hidden');
                    slot.innerHTML = '';
                }
            }

            function enterManualMode(wrapper, keepFocus) {
                const {
                    input,
                    menu,
                    chevron
                } = getParts(wrapper);
                if (!input) return;

                wrapper.dataset.cityMode = 'manual';
                input.value = input.value.trim().toUpperCase();
                if (menu) menu.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');
                input.setAttribute('aria-expanded', 'false');
                input.setCustomValidity('');
                input.removeAttribute('aria-invalid');
                input.classList.remove('border-red-500', 'ring-1', 'ring-red-500', 'border-gray-300');
                input.classList.add('border-amber-400', 'bg-amber-50/30');

                const slot = ensureFeedbackSlot(wrapper);
                slot.classList.remove('hidden');
                slot.innerHTML = `
                    <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 border border-amber-200 px-2 py-0.5 text-xs font-medium text-amber-800">
                        Input Manual (Luar Negeri / Lainnya)
                    </span>
                `;

                if (keepFocus) {
                    input.focus();
                }
            }

            function exitManualMode(wrapper, openList) {
                const {
                    input
                } = getParts(wrapper);
                if (!input) return;

                wrapper.dataset.cityMode = 'list';
                input.classList.remove('border-amber-400', 'bg-amber-50/30');
                input.classList.add('border-gray-300');
                clearInvalidState(wrapper);

                if (openList) {
                    input.value = '';
                    renderList(wrapper, '');
                    input.focus();
                }
            }

            function validateWrapper(wrapper) {
                const {
                    input
                } = getParts(wrapper);
                if (!input) return true;

                const raw = input.value.trim();
                if (raw === '') {
                    clearInvalidState(wrapper);
                    return true;
                }

                if (wrapper.dataset.cityMode === 'manual') {
                    input.value = raw.toUpperCase();
                    input.setCustomValidity('');
                    return true;
                }

                const matched = citySetLower.get(raw.toLowerCase());
                if (matched) {
                    input.value = matched.toUpperCase();
                    clearInvalidState(wrapper);
                    return true;
                }

                setInvalidState(wrapper,
                    'Pilih kota dari daftar, atau klik "Lainnya / Luar Negeri" untuk input manual.');
                return false;
            }

            function closeAll(exceptWrapper) {
                document.querySelectorAll('[data-city-select]').forEach(function(w) {
                    if (w === exceptWrapper) return;
                    const {
                        input,
                        menu,
                        chevron
                    } = getParts(w);
                    const wasOpen = menu && !menu.classList.contains('hidden');
                    if (menu) menu.classList.add('hidden');
                    if (chevron) chevron.classList.remove('rotate-180');
                    if (input) input.setAttribute('aria-expanded', 'false');
                    w.dataset.activeIndex = '-1';
                    if (wasOpen) {
                        validateWrapper(w);
                    }
                });
            }

            function escapeHtml(str) {
                return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            }

            function renderList(wrapper, query) {
                if (wrapper.dataset.cityMode === 'manual') return;

                const {
                    input,
                    menu,
                    list,
                    chevron
                } = getParts(wrapper);
                if (!input || !menu || !list) return;

                const q = (query || '').trim().toLowerCase();
                if (q === '') {
                    menu.classList.add('hidden');
                    if (chevron) chevron.classList.remove('rotate-180');
                    input.setAttribute('aria-expanded', 'false');
                    list.innerHTML = '';
                    wrapper.dataset.activeIndex = '-1';
                    return;
                }

                const cities = window.__INDONESIA_CITIES || [];

                const startsWith = [];
                const contains = [];
                for (let i = 0; i < cities.length; i++) {
                    const lower = cities[i].toLowerCase();
                    const stripped = lower.replace(/^(kota|kabupaten)\s+/, '');
                    if (lower.startsWith(q) || stripped.startsWith(q)) {
                        startsWith.push(cities[i]);
                    } else if (lower.includes(q)) {
                        contains.push(cities[i]);
                    }
                }

                const matches = startsWith.concat(contains).slice(0, 60);
                let html = '';

                if (matches.length > 0) {
                    matches.forEach(function(city) {
                        const isSelected = input.value.trim().toLowerCase() === city.toLowerCase();
                        html += `
                            <li>
                                <button type="button" data-city-option="${escapeHtml(city)}" role="option"
                                    class="w-full text-left px-3.5 py-2 text-xs sm:text-sm flex items-center justify-between transition-colors cursor-pointer ${isSelected ? 'bg-red-50 text-[#B11116] font-semibold' : 'text-slate-700 hover:bg-red-50/70 hover:text-[#B11116]'}">
                                    <span>${escapeHtml(city)}</span>
                                    ${isSelected ? '<svg class="w-4 h-4 text-[#B11116] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>' : ''}
                                </button>
                            </li>
                        `;
                    });
                } else {
                    html += '<li class="px-3.5 py-2.5 text-xs text-slate-500">Kota / Kabupaten tidak ditemukan di daftar Indonesia.</li>';
                }

                html += `
                    <li class="border-t border-slate-100 sticky bottom-0 bg-white">
                        <button type="button" data-city-manual-trigger role="option"
                            class="w-full text-left px-3.5 py-2.5 text-xs font-semibold text-[#B11116] bg-red-50/60 hover:bg-red-50 flex items-center gap-2 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Gunakan "${escapeHtml(query.trim().toUpperCase())}" (Luar Negeri / Lainnya)</span>
                        </button>
                    </li>
                `;

                list.innerHTML = html;
                wrapper.dataset.activeIndex = '-1';
                menu.classList.remove('hidden');
                if (chevron) chevron.classList.add('rotate-180');
                input.setAttribute('aria-expanded', 'true');
            }

            function selectOption(wrapper, value) {
                const {
                    input,
                    menu,
                    chevron
                } = getParts(wrapper);
                if (!input) return;
                wrapper.dataset.cityMode = 'list';
                input.value = value.toUpperCase();
                clearInvalidState(wrapper);
                input.dispatchEvent(new Event('change', {
                    bubbles: true
                }));
                if (menu) menu.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');
                input.setAttribute('aria-expanded', 'false');
            }

            function syncActionButton(wrapper) {
                const {
                    input,
                    toggle
                } = getParts(wrapper);
                if (!input || !toggle) return;

                if (!toggle.querySelector('[data-city-icon-search]')) {
                    toggle.innerHTML = `
                        <svg class="w-4 h-4" data-city-icon-search fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.35-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
                        </svg>
                        <svg class="w-4 h-4 hidden" data-city-icon-clear fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    `;
                }

                const searchIcon = toggle.querySelector('[data-city-icon-search]');
                const clearIcon = toggle.querySelector('[data-city-icon-clear]');
                const hasValue = input.value.trim().length > 0;

                if (searchIcon) searchIcon.classList.toggle('hidden', hasValue);
                if (clearIcon) clearIcon.classList.toggle('hidden', !hasValue);
                toggle.setAttribute('aria-label', hasValue ? 'Hapus isian kota' : 'Cari kota atau kabupaten');
                toggle.setAttribute('title', hasValue ? 'Hapus isian' : 'Ketik untuk mencari kota');
            }

            function initExistingValues() {
                document.querySelectorAll('[data-city-select]').forEach(function(wrapper) {
                    const {
                        input
                    } = getParts(wrapper);
                    if (!input) return;
                    const val = input.value.trim();
                    if (val !== '' && !citySetLower.has(val.toLowerCase())) {
                        enterManualMode(wrapper, false);
                    }
                    syncActionButton(wrapper);
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initExistingValues);
            } else {
                initExistingValues();
            }

            document.addEventListener('focusin', function(e) {
                const input = e.target.closest('[data-city-select-input]');
                if (!input) return;
                const wrapper = input.closest('[data-city-select]');
                if (!wrapper) return;
                closeAll(wrapper);
            });

            document.addEventListener('focusout', function(e) {
                const input = e.target.closest('[data-city-select-input]');
                if (!input) return;
                const wrapper = input.closest('[data-city-select]');
                if (!wrapper) return;
                setTimeout(function() {
                    if (!wrapper.contains(document.activeElement)) {
                        const {
                            menu,
                            chevron
                        } = getParts(wrapper);
                        if (menu) menu.classList.add('hidden');
                        if (chevron) chevron.classList.remove('rotate-180');
                        input.setAttribute('aria-expanded', 'false');
                        validateWrapper(wrapper);
                    }
                }, 150);
            });

            document.addEventListener('input', function(e) {
                const input = e.target.closest('[data-city-select-input]');
                if (!input) return;
                const wrapper = input.closest('[data-city-select]');
                if (!wrapper) return;
                if (wrapper.dataset.cityMode === 'manual') {
                    exitManualMode(wrapper, false);
                } else {
                    clearInvalidState(wrapper);
                }
                syncActionButton(wrapper);
                renderList(wrapper, input.value);
            });

            document.addEventListener('click', function(e) {
                const backBtn = e.target.closest('[data-city-back-to-list]');
                if (backBtn) {
                    const slot = backBtn.closest('[data-city-feedback]');
                    const wrapper = slot ? slot.previousElementSibling : null;
                    if (wrapper && wrapper.hasAttribute('data-city-select')) {
                        exitManualMode(wrapper, true);
                        syncActionButton(wrapper);
                    }
                    return;
                }

                const manualBtn = e.target.closest('[data-city-manual-trigger]');
                if (manualBtn) {
                    const wrapper = manualBtn.closest('[data-city-select]');
                    if (wrapper) {
                        enterManualMode(wrapper, true);
                        syncActionButton(wrapper);
                    }
                    return;
                }

                const optBtn = e.target.closest('[data-city-option]');
                if (optBtn) {
                    const wrapper = optBtn.closest('[data-city-select]');
                    if (wrapper) {
                        selectOption(wrapper, optBtn.getAttribute('data-city-option') || '');
                        syncActionButton(wrapper);
                    }
                    return;
                }

                const toggleBtn = e.target.closest('[data-city-select-toggle]');
                if (toggleBtn) {
                    const wrapper = toggleBtn.closest('[data-city-select]');
                    if (!wrapper) return;
                    const {
                        input,
                        menu
                    } = getParts(wrapper);
                    if (!input) return;

                    if (input.value.trim().length > 0) {
                        input.value = '';
                        if (wrapper.dataset.cityMode === 'manual') {
                            exitManualMode(wrapper, false);
                        } else {
                            clearInvalidState(wrapper);
                        }
                        if (menu) menu.classList.add('hidden');
                        input.setAttribute('aria-expanded', 'false');
                        syncActionButton(wrapper);
                    }
                    input.focus();
                    return;
                }

                if (!e.target.closest('[data-city-select]')) {
                    closeAll(null);
                }
            });

            document.addEventListener('keydown', function(e) {
                const input = e.target.closest('[data-city-select-input]');
                if (!input) return;
                const wrapper = input.closest('[data-city-select]');
                if (!wrapper) return;
                const {
                    menu,
                    list
                } = getParts(wrapper);
                if (!menu || menu.classList.contains('hidden')) return;

                const options = Array.from(list.querySelectorAll(
                    '[data-city-option], [data-city-manual-trigger]'));
                if (!options.length) return;

                let idx = parseInt(wrapper.dataset.activeIndex || '-1', 10);

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    idx = (idx + 1) % options.length;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    idx = idx <= 0 ? options.length - 1 : idx - 1;
                } else if (e.key === 'Enter' && idx >= 0 && options[idx]) {
                    e.preventDefault();
                    if (options[idx].hasAttribute('data-city-manual-trigger')) {
                        enterManualMode(wrapper, true);
                    } else {
                        selectOption(wrapper, options[idx].getAttribute('data-city-option') || '');
                    }
                    return;
                } else if (e.key === 'Escape') {
                    e.preventDefault();
                    closeAll(null);
                    return;
                } else {
                    return;
                }

                wrapper.dataset.activeIndex = String(idx);
                options.forEach(function(btn, i) {
                    btn.classList.toggle('bg-red-50', i === idx);
                    btn.classList.toggle('text-[#B11116]', i === idx);
                });
                options[idx].scrollIntoView({
                    block: 'nearest'
                });
            });

            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!form || typeof form.querySelectorAll !== 'function') return;

                let firstInvalid = null;
                form.querySelectorAll('[data-city-select]').forEach(function(wrapper) {
                    if (!validateWrapper(wrapper) && !firstInvalid) {
                        firstInvalid = getParts(wrapper).input;
                    }
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                    firstInvalid.reportValidity();
                }
            }, true);
        })
        ();
    </script>
@endonce
