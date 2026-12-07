<x-layouts.public
    title="Berita dan Pengumuman"
    description="Berita kegiatan, pengumuman resmi, dan prestasi peserta didik serta pendidik SMKN 9 Kota Bekasi."
>
    <x-ui.page-header
        eyebrow="Publikasi Resmi"
        title="Berita &amp; Pengumuman"
        description="Informasi resmi kegiatan pembelajaran, prestasi peserta didik, pengumuman akademik, dan agenda SMKN 9 Kota Bekasi."
        :breadcrumbs="[['label' => 'Berita']]"
    />

    {{-- Filter bar (server-side links so it works without JavaScript) --}}
    <section aria-label="Filter berita" class="border-b border-line bg-white">
        <div class="container-site flex flex-col gap-4 py-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <span class="mr-1 text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Kategori:</span>

                <a
                    href="{{ route('news.index') }}"
                    @class([
                        'inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold transition',
                        'border-brand-800 bg-brand-800 text-white' => $activeCategory === null && $activeTag === null,
                        'border-line bg-mist text-brand-950 hover:border-brand-300' => $activeCategory !== null || $activeTag !== null,
                    ])
                >
                    Semua
                    <span class="opacity-75">({{ $categoryCounts['all'] }})</span>
                </a>

                <a
                    href="{{ route('news.index', ['kategori' => 'prestasi']) }}"
                    @class([
                        'inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold transition',
                        'border-brand-800 bg-brand-800 text-white' => $activeCategory === 'prestasi',
                        'border-line bg-mist text-brand-950 hover:border-brand-300' => $activeCategory !== 'prestasi',
                    ])
                >
                    Prestasi
                    <span class="opacity-75">({{ $categoryCounts['prestasi'] }})</span>
                </a>

                <a
                    href="{{ route('news.index', ['kategori' => 'pengumuman']) }}"
                    @class([
                        'inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-bold transition',
                        'border-brand-800 bg-brand-800 text-white' => $activeCategory === 'pengumuman',
                        'border-line bg-mist text-brand-950 hover:border-brand-300' => $activeCategory !== 'pengumuman',
                    ])
                >
                    Pengumuman
                    <span class="opacity-75">({{ $categoryCounts['pengumuman'] }})</span>
                </a>
            </div>

            @if ($availableTags->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">
                    <span class="mr-1 text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Tag:</span>
                    @foreach ($availableTags as $tagName => $tagCount)
                        <a
                            href="{{ route('news.index', array_filter(['kategori' => $activeCategory, 'tag' => $activeTag === $tagName ? null : $tagName])) }}"
                            @class([
                                'inline-flex items-center gap-1 rounded-lg border px-3 py-1.5 text-xs font-bold transition',
                                'border-sun-500 bg-sun-400 text-ink' => $activeTag === $tagName,
                                'border-line bg-mist text-brand-900 hover:border-brand-300' => $activeTag !== $tagName,
                            ])
                        >
                            #{{ $tagName }}
                            <span class="opacity-70">({{ $tagCount }})</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="bg-mist py-14 lg:py-20">
        <div class="container-site">
            @if ($featured)
                <article class="mb-12 overflow-hidden rounded-[2rem] border border-line bg-white shadow-soft">
                    <div class="grid items-center lg:grid-cols-12">
                        <a href="{{ route('news.show', $featured) }}" class="block bg-brand-950/5 lg:col-span-5">
                            @if ($featured->image_path)
                                <div class="aspect-[4/5] w-full overflow-hidden">
                                    <img
                                        src="{{ $featured->imageUrl() }}"
                                        alt="{{ $featured->image_alt ?? $featured->title }}"
                                        width="{{ $featured->image_width }}"
                                        height="{{ $featured->image_height }}"
                                        @class([
                                            'h-full w-full',
                                            'object-contain bg-brand-950/[0.03]' => $featured->is_poster,
                                            'object-cover' => ! $featured->is_poster,
                                        ])
                                    >
                                </div>
                            @endif
                        </a>

                        <div class="p-6 sm:p-10 lg:col-span-7">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-ink/60">
                                <x-ui.badge variant="sun">Berita Utama</x-ui.badge>
                                <x-ui.badge variant="brand">{{ $featured->categoryLabel() }}</x-ui.badge>
                                <time datetime="{{ $featured->published_at?->toDateString() }}">
                                    {{ $featured->published_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>

                            <h2 class="mt-4 text-2xl font-extrabold leading-snug tracking-[-0.03em] text-brand-950 sm:text-3xl">
                                <a href="{{ route('news.show', $featured) }}" class="transition hover:text-brand-800">
                                    {{ $featured->title }}
                                </a>
                            </h2>

                            @if ($featured->summary)
                                <p class="mt-4 text-base leading-relaxed text-ink/70">
                                    {{ $featured->summary }}
                                </p>
                            @endif

                            <div class="mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                                <x-ui.button href="{{ route('news.show', $featured) }}" variant="primary">
                                    Baca Berita Utama
                                </x-ui.button>
                                <span class="text-xs font-medium text-ink/50">
                                    Oleh {{ $featured->author_name }} &middot; {{ $featured->readingMinutes() }} menit baca
                                </span>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            @if ($articles->isEmpty() && ! $featured)
                <x-ui.empty-state
                    title="Belum ada artikel pada filter ini"
                    description="Silakan pilih kategori lain atau tampilkan semua berita sekolah."
                    :action-url="route('news.index')"
                    action-label="Tampilkan Semua Berita"
                />
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <x-ui.news-card :article="$article" />
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <nav aria-label="Navigasi halaman berita" class="mt-12">
                        {{ $articles->links() }}
                    </nav>
                @endif
            @endif
        </div>
    </section>
</x-layouts.public>
