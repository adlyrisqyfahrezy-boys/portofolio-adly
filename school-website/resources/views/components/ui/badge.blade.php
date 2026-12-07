@props([
    'variant' => 'brand',
])

@php
    $variants = [
        'brand' => 'border-brand-200 bg-brand-50 text-brand-800',
        'sun' => 'border-sun-500/40 bg-sun-100 text-ink',
        'dark' => 'border-white/20 bg-white/10 text-white',
        'neutral' => 'border-line bg-mist text-ink/70',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1 text-[0.68rem] font-bold uppercase tracking-[0.12em] '.($variants[$variant] ?? $variants['brand']),
]) }}>
    {{ $slot }}
</span>
