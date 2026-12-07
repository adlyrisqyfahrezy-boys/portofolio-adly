@props([
    'items' => [],
    'theme' => 'dark',
])

@php
    $isDark = $theme === 'dark';

    $ldItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Beranda',
            'item' => route('home'),
        ],
    ];

    foreach ($items as $index => $item) {
        $entry = [
            '@type' => 'ListItem',
            'position' => $index + 2,
            'name' => $item['label'],
        ];
        if (! empty($item['url'])) {
            $entry['item'] = $item['url'];
        }
        $ldItems[] = $entry;
    }

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $ldItems,
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-1.5 text-xs font-medium']) }}>
    <a
        href="{{ route('home') }}"
        @class([
            'transition',
            'text-white/65 hover:text-white' => $isDark,
            'text-ink/55 hover:text-brand-800' => ! $isDark,
        ])
    >Beranda</a>

    @foreach ($items as $item)
        <x-ui.icon
            name="chevron-right"
            @class([
                'h-3.5 w-3.5 shrink-0',
                'text-white/35' => $isDark,
                'text-ink/30' => ! $isDark,
            ])
        />

        @if (! empty($item['url']) && ! $loop->last)
            <a
                href="{{ $item['url'] }}"
                @class([
                    'transition',
                    'text-white/65 hover:text-white' => $isDark,
                    'text-ink/55 hover:text-brand-800' => ! $isDark,
                ])
            >{{ $item['label'] }}</a>
        @else
            <span
                aria-current="page"
                @class([
                    'font-semibold',
                    'text-sun-300' => $isDark,
                    'text-brand-950' => ! $isDark,
                ])
            >{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
