@props([
    'article',
])

@php
    $categoryVariant = match ($article->category) {
        'prestasi' => 'sun',
        'pengumuman' => 'brand',
        default => 'neutral',
    };
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:border-brand-300">
    <a href="{{ route('news.show', $article) }}" class="block overflow-hidden bg-brand-950/5">
        @if ($article->image_path)
            <div class="relative aspect-[4/5] w-full overflow-hidden">
                <img
                    src="{{ $article->imageUrl() }}"
                    alt="{{ $article->image_alt ?? $article->title }}"
                    @if ($article->image_width) width="{{ $article->image_width }}" @endif
                    @if ($article->image_height) height="{{ $article->image_height }}" @endif
                    @class([
                        'h-full w-full transition duration-500 group-hover:scale-[1.02]',
                        'object-contain bg-brand-950/[0.03]' => $article->is_poster,
                        'object-cover' => ! $article->is_poster,
                    ])
                    loading="lazy"
                    decoding="async"
                >
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-2 text-xs text-ink/55">
            <x-ui.badge :variant="$categoryVariant">{{ $article->categoryLabel() }}</x-ui.badge>
            <time datetime="{{ $article->published_at?->toDateString() }}">
                {{ $article->published_at?->translatedFormat('d M Y') }}
            </time>
        </div>

        <h2 class="mt-3 text-lg font-extrabold leading-snug tracking-[-0.025em] text-brand-950 transition group-hover:text-brand-800">
            <a href="{{ route('news.show', $article) }}" class="focus-visible:outline-none">
                {{ $article->title }}
            </a>
        </h2>

        @if ($article->summary)
            <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-ink/65">
                {{ $article->summary }}
            </p>
        @endif

        <div class="mt-auto flex items-center justify-between border-t border-line pt-4 text-xs font-bold text-brand-800">
            <a href="{{ route('news.show', $article) }}" class="inline-flex items-center gap-1.5 transition hover:text-brand-950">
                Baca selengkapnya
                <x-ui.icon name="arrow-right" class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
            </a>
            <span class="font-medium text-ink/45">{{ $article->readingMinutes() }} menit baca</span>
        </div>
    </div>
</article>
