@props(['name'])

@php
    $class = (string) $attributes->get('class', '');
    $hasExplicitSize = (bool) preg_match('/(?:^|\s)(?:[a-z0-9-]+:)?(?:w-|size-)/', $class);
    $hasDisplay = (bool) preg_match('/(?:^|\s)(?:block|inline-block|inline-flex|flex|hidden)/', $class);
    $baseClass = trim(($hasDisplay ? '' : 'inline-block ').'shrink-0 align-middle');
    $defaultStyle = $hasExplicitSize ? null : 'width: 1em; height: 1em;';
@endphp

<svg {{ $attributes->merge(['class' => $baseClass, 'style' => $defaultStyle]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
    aria-hidden="true">
    @switch($name)
        @case('alternate_email')
            <circle cx="12" cy="12" r="4" />
            <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8" />
        @break

        @case('arrow_back')
        @case('arrow-left')
            <path d="m12 19-7-7 7-7" />
            <path d="M19 12H5" />
        @break

        @case('arrow_forward')
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
        @break

        @case('assignment_ind')
            <rect width="14" height="18" x="5" y="4" rx="2" />
            <path d="M9 4V2h6v2" />
            <circle cx="12" cy="11" r="2.5" />
            <path d="M8 18c.8-2 2.2-3 4-3s3.2 1 4 3" />
        @break

        @case('badge')
            <rect width="18" height="14" x="3" y="5" rx="2" />
            <circle cx="9" cy="11" r="2" />
            <path d="M6.5 16c.6-1.4 1.5-2 2.5-2s1.9.6 2.5 2" />
            <path d="M14 10h4" />
            <path d="M14 14h3" />
        @break

        @case('business_center')
        @case('work')
            <rect width="20" height="14" x="2" y="7" rx="2" />
            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" />
            <path d="M2 12h20" />
        @break

        @case('calendar_today')
            <rect width="18" height="18" x="3" y="4" rx="2" />
            <path d="M16 2v4" />
            <path d="M8 2v4" />
            <path d="M3 10h18" />
        @break

        @case('card_membership')
            <rect width="20" height="14" x="2" y="4" rx="2" />
            <path d="M2 10h20" />
            <path d="M9 18v4l3-2 3 2v-4" />
        @break

        @case('chat')
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            <path d="M8 9h8" />
            <path d="M8 13h5" />
        @break

        @case('check')
            <path d="M20 6 9 17l-5-5" />
        @break

        @case('check_circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m9 12 2 2 4-4" />
        @break

        @case('chevron_right')
            <path d="m9 18 6-6-6-6" />
        @break

        @case('close')
            <path d="M18 6 6 18" />
            <path d="m6 6 12 12" />
        @break

        @case('content_copy')
            <rect width="12" height="14" x="8" y="8" rx="2" />
            <path d="M4 16V6a2 2 0 0 1 2-2h10" />
        @break

        @case('description')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M8 13h8" />
            <path d="M8 17h6" />
        @break

        @case('edit_square')
            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
            <path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4z" />
        @break

        @case('engineering')
            <circle cx="9" cy="7" r="3" />
            <path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" />
            <circle cx="18" cy="12" r="2" />
            <path d="M18 8v1" />
            <path d="M18 15v1" />
            <path d="M14 12h1" />
            <path d="M21 12h1" />
        @break

        @case('event_available')
            <rect width="18" height="18" x="3" y="4" rx="2" />
            <path d="M16 2v4" />
            <path d="M8 2v4" />
            <path d="M3 10h18" />
            <path d="m9 16 2 2 4-4" />
        @break

        @case('factory')
            <path d="M2 20h20" />
            <path d="M3 20V8l6 4V8l6 4V4h6v16" />
            <path d="M17 16h2" />
            <path d="M13 16h2" />
        @break

        @case('folder')
            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
        @break

        @case('format_clear')
            <path d="M4 7V5h16v2" />
            <path d="M12 5 9 19" />
            <path d="m3 3 18 18" />
        @break

        @case('group')
        @case('groups')
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
        @break

        @case('group_off')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="m2 2 20 20" />
        @break

        @case('health_and_safety')
            <path d="M12 2 4 5v6c0 5.25 3.4 10.1 8 11 4.6-.9 8-5.75 8-11V5z" />
            <path d="M12 8v6" />
            <path d="M9 11h6" />
        @break

        @case('home_pin')
            <path d="M3 10.5 12 3l9 7.5" />
            <path d="M5 9.5V20h14V9.5" />
            <path d="M12 11a2 2 0 1 0 0 4 2 2 0 0 0 0-4z" />
        @break

        @case('hourglass_bottom')
        @case('hourglass_empty')
        @case('hourglass_top')
            <path d="M6 2h12" />
            <path d="M6 22h12" />
            <path d="M7 2v5l5 5-5 5v5" />
            <path d="M17 2v5l-5 5 5 5v5" />
        @break

        @case('how_to_reg')
            <circle cx="9" cy="7" r="4" />
            <path d="M3 21v-2a4 4 0 0 1 4-4h4" />
            <path d="m14 17 2 2 5-5" />
        @break

        @case('inbox')
            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
        @break

        @case('location_on')
            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
        @break

        @case('lock')
            <rect width="16" height="11" x="4" y="11" rx="2" />
            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
        @break

        @case('lock_clock')
            <path d="M11 21H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1" />
            <path d="M8 10V7a4 4 0 0 1 8 0v3" />
            <circle cx="17" cy="17" r="4" />
            <path d="M17 15v2l1.5 1" />
        @break

        @case('mail')
            <rect width="20" height="16" x="2" y="4" rx="2" />
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
        @break

        @case('open_in_new')
            <path d="M15 3h6v6" />
            <path d="M10 14 21 3" />
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
        @break

        @case('payments')
            <rect width="18" height="12" x="2" y="6" rx="2" />
            <circle cx="11" cy="12" r="2.5" />
            <path d="M6 18h14a2 2 0 0 0 2-2V9" />
        @break

        @case('person_cancel')
            <circle cx="9" cy="7" r="4" />
            <path d="M3 21v-2a4 4 0 0 1 4-4h4" />
            <path d="m16 14 5 5" />
            <path d="m21 14-5 5" />
        @break

        @case('person_pin')
            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="8.5" r="2" />
            <path d="M9 13.5c.7-1.2 1.8-1.8 3-1.8s2.3.6 3 1.8" />
        @break

        @case('picture_as_pdf')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M8 14h2.5a1.5 1.5 0 0 1 0 3H8v-3z" />
            <path d="M14 14h2" />
            <path d="M14 17h1.5" />
        @break

        @case('radio_button_unchecked')
            <circle cx="12" cy="12" r="9" />
        @break

        @case('save')
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
            <polyline points="17 21 17 13 7 13 7 21" />
            <polyline points="7 3 7 8 15 8" />
        @break

        @case('schedule')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
        @break

        @case('school')
            <path d="M22 10 12 5 2 10l10 5 10-5z" />
            <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
            <path d="M22 10v6" />
        @break

        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m21 21-4.3-4.3" />
        @break

        @case('send')
            <path d="M22 2 11 13" />
            <path d="m22 2-7 20-4-9-9-4 20-7z" />
        @break

        @case('shield-check')
        @case('verified_user')
            <path d="M12 2 4 5v6c0 5.25 3.4 10.1 8 11 4.6-.9 8-5.75 8-11V5z" />
            <path d="m9 12 2 2 4-4" />
        @break

        @case('smoke_free')
            <path d="M2 16h12" />
            <path d="M18 16h4v3h-4" />
            <path d="M2 19h15" />
            <path d="m2 2 20 20" />
        @break

        @case('smoking_rooms')
            <rect width="15" height="3" x="2" y="16" rx="1" />
            <path d="M20 16v3" />
            <path d="M18 12c0-1.5 1-2 1-3.5S18 6 18 5" />
            <path d="M21 12c0-1.5 1-2 1-3.5S21 6 21 5" />
        @break

        @case('sticky_note_2')
            <path d="M15.5 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5z" />
            <path d="M15 3v6h6" />
            <path d="M8 13h8" />
            <path d="M8 17h5" />
        @break

        @case('sync')
            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
            <path d="M16 16h5v5" />
        @break

        @case('target')
            <circle cx="12" cy="12" r="9" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="12" cy="12" r="1.5" />
        @break

        @case('task')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="m9 15 2 2 4-4" />
        @break

        @case('timer')
            <path d="M10 2h4" />
            <path d="M12 14v-4" />
            <circle cx="12" cy="14" r="8" />
        @break

        @case('trending_up')
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
            <polyline points="16 7 22 7 22 13" />
        @break

        @case('upload_file')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6" />
            <path d="M12 18v-6" />
            <path d="m9 15 3-3 3 3" />
        @break

        @case('user-plus')
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M19 8v6" />
            <path d="M16 11h6" />
        @break

        @case('verified')
            <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" />
            <path d="m9 12 2 2 4-4" />
        @break

        @case('warning')
            <path d="m10.29 3.86-8.48 14.7A2 2 0 0 0 3.53 21h16.94a2 2 0 0 0 1.72-2.44l-8.48-14.7a2 2 0 0 0-3.42 0Z" />
            <path d="M12 9v4" />
            <path d="M12 17h.01" />
        @break

        @case('work_off')
            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" />
            <path d="M8 7h12a2 2 0 0 1 2 2v9" />
            <path d="M2 7v12a2 2 0 0 0 2 2h14" />
            <path d="m2 2 20 20" />
        @break

        @case('workspace_premium')
            <circle cx="12" cy="9" r="5" />
            <path d="M8.5 13.5 7 22l5-2.5L17 22l-1.5-8.5" />
        @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
