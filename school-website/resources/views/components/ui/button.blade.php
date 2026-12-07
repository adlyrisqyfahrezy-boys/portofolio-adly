@props([
    'href' => null,
    'variant' => 'primary',
    'icon' => 'arrow-right',
])

@php
    $variants = [
        'primary' => 'bg-brand-800 text-white shadow-soft hover:bg-brand-900',
        'sun' => 'bg-sun-400 text-ink shadow-soft hover:bg-sun-300',
        'light' => 'bg-white text-brand-950 shadow-soft hover:bg-brand-50',
        'outline' => 'border border-brand-900/20 bg-white text-brand-950 hover:border-brand-800 hover:bg-brand-50',
        'outline-light' => 'border border-white/30 text-white hover:border-white/60 hover:bg-white/10',
        'ghost' => 'text-brand-900 hover:bg-brand-50',
    ];

    $classes = 'group inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3.5 text-sm font-bold tracking-[-0.01em] transition duration-300 ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($icon)
            <x-ui.icon :name="$icon" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
        @endif
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }}>
        <span>{{ $slot }}</span>
        @if ($icon)
            <x-ui.icon :name="$icon" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" />
        @endif
    </button>
@endif
