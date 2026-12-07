@props([
    'href' => null,
    'theme' => 'light',
    'loading' => 'eager',
])

@php
    $isDark = $theme === 'dark';
@endphp

<a
    href="{{ $href ?? route('home') }}"
    {{ $attributes->merge(['class' => 'group inline-flex min-w-0 items-center gap-3 text-current']) }}
    aria-label="{{ config('school.name') }} — beranda"
>
    <span @class([
        'shrink-0',
        'rounded-2xl bg-white p-1.5 shadow-[0_8px_30px_-16px_rgba(0,0,0,0.55)]' => $isDark,
    ])>
        <img
            src="{{ asset(config('school.logo_small')) }}"
            alt="Logo {{ config('school.name') }}"
            width="128"
            height="128"
            class="h-11 w-11 object-contain transition duration-500 group-hover:-translate-y-0.5 sm:h-12 sm:w-12"
            loading="{{ $loading }}"
            decoding="async"
        >
    </span>

    <span class="flex min-w-0 flex-col leading-none">
        <span @class([
            'truncate text-[1.05rem] font-extrabold tracking-[-0.035em] sm:text-[1.15rem]',
            'text-white' => $isDark,
            'text-brand-950' => ! $isDark,
        ])>{{ config('school.name') }}</span>

        <span @class([
            'mt-1.5 hidden truncate text-[0.56rem] font-bold uppercase tracking-[0.17em] xl:block',
            'text-white/55' => $isDark,
            'text-ink/50' => ! $isDark,
        ])>{{ config('school.tagline') }}</span>
    </span>
</a>
