@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->summary ?: str(strip_tags($article->content))->limit(160)->toString(),
        'image' => $article->image_path ? [$article->imageUrl()] : [asset(config('school.hero.image'))],
        'datePublished' => $article->published_at?->toAtomString(),
        'dateModified' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
        'author' => [
            '@type' => 'Organization',
            'name' => $article->author_name ?: config('school.name'),
        ],
        'publisher' => [
            '@type' => 'EducationalOrganization',
            'name' => config('school.legal_name'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset(config('school.logo')),
            ],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('news.show', $article),
        ],
    ];
@endphp

<x-layouts.public
    :title="$article->title"
    :description="$article->summary ?: str(strip_tags($article->content))->limit(155)->toString()"
    :image="$article->image_path"
    :image-alt="$article->image_alt ?? $article->title"
    type="article"
    :published-time="$article->published_at?->toAtomString()"
    :canonical="route('news.show', $article)"
>
    @push('head')
        <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <x-ui.page-header
        :eyebrow="$article->categoryLabel()"
        :title="$article->title"
        :breadcrumbs="[
            ['label' => 'Berita', 'url' => route('news.index')],
            ['label' => $article->categoryLabel(), 'url' => route('news.index', ['kategori' => $article->category])],
            ['label' => str($article->title)->limit(45)->toString()],
        ]"
    />

    <article class="bg-mist py-14 lg:py-20">
        <div class="container-site max-w-4xl">
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-line bg-white px-6 py-4 shadow-soft">
                <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-ink/65">
                    <x-ui.badge :variant="$article->category === 'prestasi' ? 'sun' : 'brand'">
                        {{ $article->categoryLabel() }}
                    </x-ui.badge>
                    <time datetime="{{ $article->published_at?->toDateString() }}" class="inline-flex items-center gap-1.5">
                        <x-ui.icon name="calendar" class="h-3.5 w-3.5 text-brand-700" />
                        {{ $article->published_at?->translatedFormat('d F Y') }}
                    </time>
                    <span aria-hidden="true">&middot;</span>
                    <span>Oleh <strong class="text-brand-950">{{ $article->author_name }}</strong></span>
                    <span aria-hidden="true">&middot;</span>
                    <span>{{ $article->readingMinutes() }} menit baca</span>
                </div>

                {{-- Share button using Web Share API with clipboard fallback --}}
                <div
                    x-data="{
                        copied: false,
                        async share() {
                            const data = {
                                title: @js($article->title),
                                url: window.location.href,
                            };
                            if (navigator.share) {
                                try {
                                    await navigator.share(data);
                                    return;
                                } catch (e) {}
                            }
                            if (navigator.clipboard) {
                                await navigator.clipboard.writeText(window.location.href);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2500);
                            }
                        }
                    }"
                >
                    <button
                        type="button"
                        @click="share()"
                        class="inline-flex items-center gap-2 rounded-xl border border-brand-900/15 bg-mist px-3.5 py-2 text-xs font-bold text-brand-950 transition hover:border-brand-700 hover:bg-brand-50"
                    >
                        <x-ui.icon name="share" class="h-3.5 w-3.5" />
                        <span x-text="copied ? 'Tautan disalin' : 'Bagikan'">Bagikan</span>
                    </button>
                </div>
            </div>

            @if ($article->image_path)
                <figure class="mt-8 overflow-hidden rounded-[1.75rem] border border-line bg-white shadow-soft">
                    <img
                        src="{{ $article->imageUrl() }}"
                        alt="{{ $article->image_alt ?? $article->title }}"
                        width="{{ $article->image_width }}"
                        height="{{ $article->image_height }}"
                        class="mx-auto max-h-[760px] w-auto max-w-full object-contain"
                    >
                </figure>
            @endif

            <div class="mt-8 rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-10">
                @if ($article->summary)
                    <p class="rounded-xl border-l-4 border-brand-600 bg-brand-50/70 px-5 py-4 text-base font-medium leading-relaxed text-brand-950">
                        {{ $article->summary }}
                    </p>
                @endif

                <div class="mt-7 space-y-5 text-base leading-[1.85] text-ink/80 [&_a]:font-semibold [&_a]:text-brand-800 [&_a]:underline [&_a]:underline-offset-2 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6 [&_strong]:font-bold [&_strong]:text-brand-950 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6">
                    {!! $article->content !!}
                </div>

                @if (! empty($article->tags) || $article->major)
                    <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-line pt-6">
                        @foreach ($article->tags ?? [] as $tag)
                            <a href="{{ route('news.index', ['tag' => $tag]) }}" class="rounded-lg border border-line bg-mist px-3 py-1.5 text-xs font-bold text-brand-800 hover:border-brand-300">
                                #{{ $tag }}
                            </a>
                        @endforeach

                        @if ($article->major)
                            <a href="{{ route('majors.show', $article->major) }}" class="rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-bold text-brand-900 hover:border-brand-400">
                                Program: {{ $article->major->short_name }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
                <x-ui.button href="{{ route('news.index') }}" variant="outline" icon="arrow-left">
                    Kembali ke Daftar Berita
                </x-ui.button>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-white py-16 lg:py-20">
            <div class="container-site">
                <p class="eyebrow text-brand-700">Bacaan Lainnya</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-[-0.03em] text-brand-950 sm:text-3xl">
                    Berita Terkait
                </h2>
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-ui.news-card :article="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
