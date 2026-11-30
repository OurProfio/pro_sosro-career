@props(['target'])

<button type="button"
    data-password-toggle="{{ $target }}"
    aria-controls="{{ $target }}"
    aria-pressed="false"
    aria-label="Tampilkan kata sandi"
    title="Tampilkan kata sandi"
    {{ $attributes->merge(['class' => 'absolute inset-y-0 right-0 flex items-center justify-center px-3 text-slate-400 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116]/40 rounded-r-lg transition-colors cursor-pointer']) }}>
    <svg class="icon-eye w-4 h-4 pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
        stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
    </svg>
    <svg class="icon-eye-off hidden w-4 h-4 pointer-events-none" xmlns="http://www.w3.org/2000/svg" fill="none"
        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
    </svg>
</button>

@once
    <script>
        (function() {
            if (window.__sosroPasswordToggleBound) return;
            window.__sosroPasswordToggleBound = true;

            document.addEventListener('click', function(event) {
                const btn = event.target.closest('[data-password-toggle]');
                if (!btn) return;

                const targetId = btn.getAttribute('data-password-toggle');
                const input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                const start = input.selectionStart;
                const end = input.selectionEnd;
                const willShow = input.type === 'password';

                input.type = willShow ? 'text' : 'password';
                btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
                const nextLabel = willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
                btn.setAttribute('aria-label', nextLabel);
                btn.setAttribute('title', nextLabel);

                const eyeIcon = btn.querySelector('.icon-eye');
                const eyeOffIcon = btn.querySelector('.icon-eye-off');
                if (eyeIcon && eyeOffIcon) {
                    eyeIcon.classList.toggle('hidden', willShow);
                    eyeOffIcon.classList.toggle('hidden', !willShow);
                }

                input.focus({ preventScroll: true });
                if (typeof start === 'number' && typeof end === 'number') {
                    try {
                        input.setSelectionRange(start, end);
                    } catch (e) {}
                }
            });

            document.addEventListener('submit', function(event) {
                const form = event.target;
                if (!form || typeof form.querySelectorAll !== 'function') return;

                form.querySelectorAll('[data-password-toggle]').forEach(function(btn) {
                    const targetId = btn.getAttribute('data-password-toggle');
                    const input = targetId ? document.getElementById(targetId) : null;
                    if (input && input.type === 'text') {
                        input.type = 'password';
                    }
                });
            }, true);
        })();
    </script>
@endonce
