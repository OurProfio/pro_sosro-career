@props(['current' => 1, 'applicant' => null])

@php
    $resolvedApplicant = $applicant ?? auth()->user()?->applicant;
    $isEditMode = $resolvedApplicant !== null && $resolvedApplicant->isProfileComplete();

    $steps = [
        1 => [
            'key' => 'personal',
            'label' => 'Data Personal',
            'url' => $resolvedApplicant ? route('biodata.edit', $resolvedApplicant->id) : null,
        ],
        2 => [
            'key' => 'family',
            'label' => 'Keluarga',
            'url' => route('biodata.family.create'),
        ],
        3 => [
            'key' => 'education',
            'label' => 'Pendidikan',
            'url' => route('biodata.education.create'),
        ],
        4 => [
            'key' => 'workExperience',
            'label' => 'Pengalaman',
            'url' => route('biodata.workExperience.create'),
        ],
    ];
@endphp

<nav aria-label="Tahapan Biodata" class="mb-10" data-biodata-stepper>
    <ol class="flex items-center w-full text-xs font-semibold">
        @foreach ($steps as $number => $step)
            @php
                $isActive = (int) $current === $number;
                $isPassed = $number < (int) $current;
                $isClickable = $isEditMode && ! $isActive && filled($step['url']);
            @endphp

            <li @if ($isActive) aria-current="step" @endif class="flex items-center transition-colors">
                @if ($isClickable)
                    <a href="{{ $step['url'] }}"
                        data-stepper-target="{{ $step['key'] }}"
                        title="Simpan & buka langkah {{ $number }}: {{ $step['label'] }}"
                        class="flex items-center transition-colors cursor-pointer group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B11116]/40 rounded-full min-h-[44px] pr-1 {{ $isPassed ? 'text-[#B11116]' : 'text-slate-600 hover:text-[#B11116]' }}">
                        <span
                            class="flex items-center justify-center w-9 h-9 rounded-full border-2 sm:mr-2 shadow-sm transition-all text-xs font-bold shrink-0 {{ $isPassed ? 'border-[#B11116] bg-[#B11116] text-white group-hover:opacity-90' : 'border-slate-300 bg-white text-slate-600 group-hover:border-[#B11116] group-hover:text-[#B11116]' }}">
                            @if ($isPassed)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span>{{ $number }}</span>
                            @endif
                        </span>
                        <span class="hidden sm:inline {{ $isPassed ? 'font-bold' : 'font-semibold' }}">{{ $step['label'] }}</span>
                    </a>
                @else
                    <span
                        class="flex items-center select-none {{ $isActive ? 'text-[#B11116] font-bold' : ($isPassed ? 'text-[#B11116] font-bold' : 'text-gray-400') }}">
                        <span
                            class="flex items-center justify-center w-9 h-9 rounded-full border-2 sm:mr-2 shadow-sm transition-all text-xs font-bold shrink-0 {{ $isActive ? 'border-[#B11116] bg-[#B11116] text-white ring-4 ring-red-100' : ($isPassed ? 'border-[#B11116] bg-[#B11116] text-white' : 'border-gray-300 bg-white text-gray-400') }}">
                            @if ($isPassed)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <span>{{ $number }}</span>
                            @endif
                        </span>
                        <span class="hidden sm:inline">{{ $step['label'] }}</span>
                    </span>
                @endif
            </li>

            @if ($number < count($steps))
                <li aria-hidden="true"
                    class="flex-1 border-t-2 mx-2 sm:mx-4 transition-colors duration-300 {{ $number < (int) $current ? 'border-[#B11116]' : 'border-gray-200' }}">
                </li>
            @endif
        @endforeach
    </ol>
    <p class="sm:hidden text-center text-xs font-bold text-[#B11116] mt-2.5">
        Langkah {{ (int) $current }} dari {{ count($steps) }}: {{ $steps[(int) $current]['label'] ?? '' }}
    </p>
</nav>

@once
    <script>
        (function() {
            if (window.__sosroBiodataStepperBound) return;
            window.__sosroBiodataStepperBound = true;

            document.addEventListener('click', function(e) {
                const link = e.target.closest('[data-biodata-stepper] a[data-stepper-target]');
                if (!link) return;

                const targetStep = link.getAttribute('data-stepper-target');
                const redirectInput = document.getElementById('redirect_step');
                const form = redirectInput ? redirectInput.closest('form') : null;

                if (targetStep && redirectInput && form) {
                    e.preventDefault();
                    redirectInput.value = targetStep;
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }
            });
        })();
    </script>
@endonce
