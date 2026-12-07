@props([
    'name' => 'arrow-right',
])

<svg
    {{ $attributes->merge([
        'class' => 'h-5 w-5',
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.8',
        'aria-hidden' => 'true',
    ]) }}
>
    @switch($name)
        @case('arrow-right')
            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('arrow-left')
            <path d="M19 12H5m6 6-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('arrow-up-right')
            <path d="M7 17 17 7M8 7h9v9" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('arrow-down')
            <path d="M12 5v14M6 13l6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('chevron-down')
            <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('chevron-right')
            <path d="m9 6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('chevron-left')
            <path d="m15 6-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" />
            @break

        @case('close')
            <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" />
            @break

        @case('map-pin')
            <path d="M12 21s6.5-5.4 6.5-11a6.5 6.5 0 1 0-13 0c0 5.6 6.5 11 6.5 11Z" stroke-linejoin="round" />
            <circle cx="12" cy="10" r="2.25" />
            @break

        @case('phone')
            <path d="M7.5 3.75 10 8.5 8 10.25a13.5 13.5 0 0 0 5.75 5.75L15.5 14l4.75 2.5-.5 3.75c-.1.7-.7 1.2-1.4 1.15C10.2 20.7 3.3 13.8 2.6 5.65c-.05-.7.45-1.3 1.15-1.4l3.75-.5Z" stroke-linejoin="round" />
            @break

        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2.5" />
            <path d="m4 6.5 8 6 8-6" stroke-linejoin="round" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M12 7.5V12l3 2" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
            <path d="M8 3.5V6.5M16 3.5V6.5M3.5 10h17" stroke-linecap="round" />
            @break

        @case('badge-check')
            <path d="M12 3.25 14.35 5.5l3.3.3.3 3.3 2.3 2.35-2.3 2.35-.3 3.3-3.3.3L12 20.75l-2.35-2.35-3.3-.3-.3-3.3L3.75 12l2.3-2.35.3-3.3 3.3-.3L12 3.25Z" stroke-linejoin="round" />
            <path d="m9.25 12 1.8 1.8 3.7-3.9" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('download')
            <path d="M12 4v11m0 0-4-4m4 4 4-4M4.5 19.5h15" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('share')
            <circle cx="18" cy="5.5" r="2.25" />
            <circle cx="6" cy="12" r="2.25" />
            <circle cx="18" cy="18.5" r="2.25" />
            <path d="m8 11 8-4.5M8 13l8 4.5" stroke-linecap="round" />
            @break

        @case('play')
            <polygon points="8,5.5 19,12 8,18.5" fill="currentColor" stroke="none" />
            @break

        @case('image')
            <rect x="3.5" y="4.5" width="17" height="15" rx="2.5" />
            <circle cx="9" cy="9.5" r="1.5" />
            <path d="m4.5 17 5-5 3.5 3.5 2.5-2.5 4 4" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('video')
            <rect x="3" y="6" width="13.5" height="12" rx="2.5" />
            <path d="m16.5 10 4.5-2.5v9L16.5 14Z" stroke-linejoin="round" />
            @break

        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5.5M12 7.75h.01" stroke-linecap="round" />
            @break

        @case('instagram')
            <rect x="3.5" y="3.5" width="17" height="17" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <circle cx="17.4" cy="6.7" r="0.8" fill="currentColor" stroke="none" />
            @break

        @case('youtube')
            <rect x="2.75" y="5.5" width="18.5" height="13" rx="4" />
            <path d="m10 9.25 5 2.75-5 2.75v-5.5Z" fill="currentColor" stroke="none" />
            @break
    @endswitch
</svg>
