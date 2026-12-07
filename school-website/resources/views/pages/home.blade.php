@php
    $hero = config('school.hero');
    $profile = config('school.profile');
    $principal = config('school.principal');
    $accreditation = config('school.accreditation');
    $statsSource = config('school.stats_source');
    $greeting = explode('. ', $principal['quote'], 2);
    $greetingLead = $greeting[0];
    $greetingBody = $greeting[1] ?? '';

    $trustStats = [
        ['value' => $accreditation['grade'], 'label' => 'Akreditasi BAN-PDM'],
        ['value' => (string) $majors->count(), 'label' => 'Konsentrasi Keahlian'],
        ['value' => '917', 'label' => 'Siswa Terdata'],
        ['value' => '41', 'label' => 'Guru'],
    ];

    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => config('school.legal_name'),
        'alternateName' => config('school.name'),
        'url' => route('home'),
        'logo' => asset(config('school.logo')),
        'image' => asset($hero['image']),
        'description' => config('school.description'),
        'telephone' => config('school.phone'),
        'email' => config('school.email'),
        'foundingDate' => config('school.founded'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => config('school.address'),
            'addressLocality' => 'Bekasi Selatan',
            'addressRegion' => 'Jawa Barat',
            'postalCode' => '17146',
            'addressCountry' => 'ID',
        ],
        'sameAs' => array_column(config('school.socials'), 'url'),
        'hasCredential' => [
            '@type' => 'EducationalOccupationalCredential',
            'credentialCategory' => 'accreditation',
            'name' => $accreditation['label'],
            'recognizedBy' => [
                '@type' => 'Organization',
                'name' => $accreditation['body'],
            ],
        ],
    ];
@endphp

<x-layouts.public>
    @push('head')
        <link rel="preload" as="image" href="{{ asset($hero['image']) }}" type="image/webp">
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- 1. Hero --}}
    <section class="relative isolate overflow-hidden bg-brand-950 text-white">
        <div class="absolute inset-0 -z-10">
            <img
                src="{{ asset($hero['image']) }}"
                srcset="@foreach ($hero['srcset'] as $path => $width){{ asset($path) }} {{ $width }}{{ ! $loop->last ? ', ' : '' }}@endforeach"
                sizes="100vw"
                alt="{{ $hero['alt'] }}"
                width="1536"
                height="1024"
                class="h-full w-full object-cover object-[62%_center] lg:object-center"
                fetchpriority="high"
                decoding="async"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-950/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/15 to-brand-950/45"></div>
            <div class="blueprint-grid absolute inset-0 opacity-30" aria-hidden="true"></div>
        </div>

        <div class="container-site relative flex min-h-[calc(100svh-5rem)] flex-col justify-center py-16 sm:py-20 lg:min-h-[calc(100svh-5.5rem)] lg:py-24">
            <div class="max-w-4xl">
                <p class="enter-up eyebrow text-white/70" style="--enter-delay: 80ms">
                    <span class="h-px w-10 bg-sun-400" aria-hidden="true"></span>
                    {{ config('school.tagline') }}
                </p>

                <h1 class="enter-up mt-7 text-[clamp(2.65rem,6.4vw,5.6rem)] font-extrabold leading-[0.96] tracking-[-0.05em]" style="--enter-delay: 180ms">
                    Mencetak Talenta<br>
                    <span class="text-sun-300">Siap Kerja</span> &amp; Siap Kuliah
                </h1>

                <p class="enter-up mt-7 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg" style="--enter-delay: 320ms">
                    {{ config('school.intro') }}
                </p>

                <div class="enter-up mt-9 flex flex-wrap items-center gap-3" style="--enter-delay: 460ms">
                    <x-ui.button href="{{ route('profile.index') }}" variant="sun">Jelajahi Profil</x-ui.button>
                    <x-ui.button href="{{ route('spmb') }}" variant="outline-light">Info SPMB</x-ui.button>
                </div>
            </div>

            <div class="enter-fade mt-14 flex flex-col gap-6 border-t border-white/15 pt-6 sm:flex-row sm:items-center sm:justify-between" style="--enter-delay: 620ms">
                <p class="flex items-center gap-3 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/55">
                    <span class="h-1.5 w-1.5 rounded-full bg-sun-400" aria-hidden="true"></span>
                    NPSN {{ config('school.npsn') }} &middot; {{ $accreditation['label'] }}
                </p>

                <a href="#profil" class="group inline-flex items-center gap-3 text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/60 transition hover:text-white">
                    Telusuri sekolah
                    <x-ui.icon name="arrow-down" class="h-4 w-4 transition-transform duration-300 group-hover:translate-y-1" />
                </a>
            </div>
        </div>
    </section>

    {{-- 2. Strip kepercayaan --}}
    <section aria-labelledby="stats-heading" class="border-b border-line bg-white">
        <div class="container-site">
            <div class="grid gap-8 py-9 lg:grid-cols-12 lg:items-end lg:gap-12 lg:py-11">
                <div class="lg:col-span-4">
                    <p class="eyebrow text-brand-700">Data Resmi Sekolah</p>
                    <h2 id="stats-heading" class="mt-3 text-2xl font-extrabold tracking-[-0.04em] text-brand-950">
                        Sekolah dalam angka
                    </h2>
                </div>

                <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-4 lg:col-span-8">
                    @foreach ($trustStats as $stat)
                        <div class="bg-white px-5 py-6">
                            <p class="text-[2.15rem] font-extrabold leading-none tracking-[-0.055em] text-brand-950">
                                {{ $stat['value'] }}
                            </p>
                            <p class="mt-2 text-[0.65rem] font-bold uppercase tracking-[0.15em] text-ink/55">
                                {{ $stat['label'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-2 border-t border-line py-4 text-xs leading-relaxed text-ink/55 sm:flex-row sm:items-center sm:justify-between">
                <p>
                    Sumber:
                    <a
                        href="{{ $statsSource['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="font-semibold text-brand-800 underline decoration-brand-300 underline-offset-2 transition hover:text-brand-950"
                    >{{ $statsSource['label'] }}</a>
                    &middot; {{ $statsSource['period'] }} (25 rombel, 19 ruang kelas, luas tanah 9.601 m&sup2;).
                    Akreditasi: {{ $accreditation['body'] }}, {{ $accreditation['year'] }}.
                </p>
                <p>Diakses {{ $statsSource['accessed'] }}.</p>
            </div>
        </div>
    </section>

    {{-- 3. Sambutan singkat Kepala Sekolah --}}
    <section id="sambutan" aria-labelledby="sambutan-heading" class="scroll-mt-24 bg-white py-20 lg:py-24">
        <div class="container-site">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5" data-reveal>
                    <figure class="relative mx-auto max-w-sm lg:ml-0">
                        <div class="absolute -left-3 -top-3 h-full w-full rounded-[1.9rem] border border-brand-300" aria-hidden="true"></div>

                        <div class="relative overflow-hidden rounded-[1.75rem] bg-brand-100 shadow-lift">
                            <img
                                src="{{ asset($principal['photo']) }}"
                                alt="{{ $principal['photo_alt'] }}"
                                width="1024"
                                height="1536"
                                class="aspect-[2/3] w-full object-cover object-top"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-950 via-brand-950/60 to-transparent px-5 pb-5 pt-16">
                                <p class="text-sm font-bold text-white">{{ $principal['name'] }}</p>
                                <p class="mt-1 text-[0.62rem] font-bold uppercase tracking-[0.15em] text-white/65">
                                    {{ $principal['role'] }}
                                </p>
                            </div>
                        </div>
                    </figure>
                </div>

                <div class="lg:col-span-7" data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">01</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Sambutan Kepala Sekolah</span>
                    </div>

                    <h2 id="sambutan-heading" class="mt-6 text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Percaya pada potensi <span class="text-brand-700">setiap siswa</span>.
                    </h2>

                    <blockquote class="mt-7 border-l-4 border-sun-400 pl-5 text-xl font-semibold leading-[1.55] text-brand-950 sm:text-2xl">
                        &ldquo;{{ $greetingLead }}.&rdquo;
                    </blockquote>

                    <p class="mt-5 max-w-2xl text-base leading-[1.8] text-ink/70">
                        {{ $greetingBody }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-end justify-between gap-5 border-t border-brand-900/10 pt-6">
                        <div>
                            <p class="text-sm font-bold text-brand-950">{{ $principal['name'] }}</p>
                            <p class="mt-1 text-xs font-medium text-ink/55">{{ $principal['role'] }}</p>
                        </div>
                        <p class="text-xs font-medium text-ink/50">
                            <time datetime="2026-02-23">{{ $principal['date'] }}</time>
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <x-ui.button href="{{ route('profile.principal') }}" variant="primary">
                            Baca Sambutan Lengkap
                        </x-ui.button>
                        <x-ui.button href="{{ route('profile.accreditation') }}" variant="outline">
                            Status Akreditasi A
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Profil, Visi dan Nilai Sekolah --}}
    <section id="profil" class="scroll-mt-24 bg-mist py-20 lg:py-24">
        <div class="container-site">
            <div id="visi-misi" class="relative overflow-hidden rounded-[2rem] bg-brand-950 text-white shadow-lift" data-reveal>
                <div class="blueprint-grid pointer-events-none absolute inset-0 opacity-35" aria-hidden="true"></div>
                <div class="absolute -right-24 -top-28 h-[26rem] w-[26rem] rounded-full border border-brand-400/20" aria-hidden="true"></div>

                <div class="relative grid gap-12 px-6 py-11 sm:px-10 lg:grid-cols-12 lg:gap-16 lg:px-14 lg:py-14">
                    <div class="lg:col-span-6">
                        <p class="eyebrow text-sun-300">02 &middot; Visi &amp; Nilai Sekolah</p>

                        <h2 class="mt-6 max-w-[14ch] text-[clamp(2rem,3.6vw,3.25rem)] leading-[1.08] text-white">
                            Arah pendidikan kami
                        </h2>

                        <p class="mt-7 text-xl font-semibold leading-[1.55] text-white/90 sm:text-2xl">
                            &ldquo;{{ $profile['vision'] }}&rdquo;
                        </p>

                        <div class="mt-8">
                            <p class="eyebrow text-white/50">Nilai Sekolah</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($profile['values'] as $value)
                                    <span class="rounded-lg border border-sun-400/35 bg-sun-400/10 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-sun-300">
                                        {{ $value }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-8 border-t border-white/10 pt-5">
                            <p class="eyebrow text-white/45">Motto</p>
                            <p class="mt-2 max-w-md text-sm italic leading-relaxed text-white/70">
                                {{ $profile['motto'] }}
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <p class="eyebrow text-sun-300">Misi Sekolah</p>
                        <ol class="mt-4 border-t border-white/10">
                            @foreach ($profile['missions'] as $mission)
                                <li class="flex gap-4 border-b border-white/10 py-4">
                                    <span class="pt-0.5 text-xs font-bold tracking-[0.16em] text-sun-300">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="text-sm leading-[1.7] text-white/80">{{ $mission }}</p>
                                </li>
                            @endforeach
                        </ol>

                        <div class="mt-8">
                            <x-ui.button href="{{ route('profile.index') }}" variant="sun">
                                Lihat Profil &amp; Sejarah Lengkap
                            </x-ui.button>
                        </div>
                    </div>
                </div>

                <div class="brand-rule h-1"></div>
            </div>
        </div>
    </section>

    {{-- 5. Konsentrasi Keahlian --}}
    <section id="konsentrasi-keahlian" aria-labelledby="majors-heading" class="scroll-mt-24 bg-white py-20 lg:py-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">03</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Program Vokasi</span>
                    </div>
                    <h2 id="majors-heading" class="mt-5 max-w-[18ch] text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Konsentrasi Keahlian
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink/65">
                        Tiga jalur kompetensi keahlian unggulan yang disusun bersama dunia usaha dan dunia industri untuk kesiapan kerja dan studi lanjut.
                    </p>
                </div>

                <x-ui.button href="{{ route('majors.index') }}" variant="outline" class="self-start lg:self-auto">
                    Semua Konsentrasi Keahlian
                </x-ui.button>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach ($majors as $major)
                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-mist shadow-soft transition duration-300 hover:-translate-y-1 hover:border-brand-300" data-reveal>
                        <div class="relative aspect-[16/10] overflow-hidden bg-brand-950">
                            @if ($major->cover_image_path)
                                <img
                                    src="{{ $major->coverImageUrl() }}"
                                    alt="{{ $major->name }} SMKN 9 Kota Bekasi"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/75 via-brand-950/15 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-3">
                                <span class="rounded-lg bg-sun-400 px-2.5 py-1 text-xs font-extrabold tracking-[0.12em] text-ink">
                                    {{ $major->short_name }}
                                </span>
                                <span class="rounded-lg border border-white/20 bg-brand-950/60 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur-sm">
                                    {{ $major->study_duration }} &middot; {{ $major->class_count }} kelas
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-xl font-extrabold leading-snug tracking-[-0.025em] text-brand-950">
                                <a href="{{ route('majors.show', $major) }}" class="transition group-hover:text-brand-800">
                                    {{ $major->name }}
                                </a>
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-ink/70">
                                {{ $major->summary }}
                            </p>

                            <div class="mt-auto flex items-center justify-between border-t border-line pt-4">
                                <a href="{{ route('majors.show', $major) }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-800 transition hover:text-brand-950">
                                    Lihat detail program
                                    <x-ui.icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Fasilitas --}}
    <section id="fasilitas" aria-labelledby="facilities-heading" class="scroll-mt-24 bg-mist py-20 lg:py-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">04</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Sarana &amp; Prasarana</span>
                    </div>
                    <h2 id="facilities-heading" class="mt-5 max-w-[18ch] text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Fasilitas Pembelajaran
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink/65">
                        Dokumentasi asli fasilitas belajar, ruang praktik keahlian, olahraga, dan lingkungan sekolah.
                    </p>
                </div>

                <x-ui.button href="{{ route('facilities.index') }}" variant="outline" class="self-start lg:self-auto">
                    Jelajahi Semua Fasilitas
                </x-ui.button>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-12">
                @foreach ($facilities as $facility)
                    @php
                        $colSpan = $loop->first || $loop->last ? 'lg:col-span-7' : 'lg:col-span-5';
                    @endphp
                    <a
                        href="{{ route('facilities.show', $facility) }}"
                        class="group relative flex min-h-[280px] overflow-hidden rounded-2xl bg-brand-950 shadow-soft {{ $colSpan }}"
                        data-reveal
                    >
                        <img
                            src="{{ $facility->imageUrl() }}"
                            alt="{{ $facility->image_alt }}"
                            class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/35 to-transparent"></div>

                        <div class="relative mt-auto flex w-full items-end justify-between gap-4 p-6 text-white">
                            <div>
                                <p class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-sun-300">
                                    {{ $facility->category }}
                                </p>
                                <h3 class="mt-1.5 text-xl font-extrabold tracking-[-0.025em]">
                                    {{ $facility->name }}
                                </h3>
                                <p class="mt-1.5 line-clamp-2 max-w-lg text-sm text-white/75">
                                    {{ $facility->summary }}
                                </p>
                            </div>
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/25 bg-white/10 transition group-hover:border-sun-300 group-hover:bg-sun-400 group-hover:text-ink">
                                <x-ui.icon name="arrow-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Berita dan Prestasi --}}
    <section id="berita" aria-labelledby="news-heading" class="scroll-mt-24 bg-white py-20 lg:py-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">05</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Kabar Resmi</span>
                    </div>
                    <h2 id="news-heading" class="mt-5 max-w-[18ch] text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Berita &amp; Prestasi Sekolah
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink/65">
                        Informasi kegiatan, pengumuman akademik, dan capaian peserta didik serta pendidik SMKN 9 Kota Bekasi.
                    </p>
                </div>

                <x-ui.button href="{{ route('news.index') }}" variant="outline" class="self-start lg:self-auto">
                    Semua Berita
                </x-ui.button>
            </div>

            @if ($featuredNews)
                <div class="mt-12 grid gap-8 lg:grid-cols-12">
                    <article class="group overflow-hidden rounded-2xl border border-line bg-mist shadow-soft lg:col-span-6" data-reveal>
                        <a href="{{ route('news.show', $featuredNews) }}" class="block overflow-hidden bg-brand-950/5">
                            @if ($featuredNews->image_path)
                                <div class="aspect-[4/5] w-full overflow-hidden">
                                    <img
                                        src="{{ $featuredNews->imageUrl() }}"
                                        alt="{{ $featuredNews->image_alt ?? $featuredNews->title }}"
                                        width="{{ $featuredNews->image_width }}"
                                        height="{{ $featuredNews->image_height }}"
                                        @class([
                                            'h-full w-full transition duration-500 group-hover:scale-[1.02]',
                                            'object-contain bg-brand-950/[0.03]' => $featuredNews->is_poster,
                                            'object-cover' => ! $featuredNews->is_poster,
                                        ])
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                            @endif
                        </a>
                        <div class="p-6 sm:p-8">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs text-ink/55">
                                <x-ui.badge variant="sun">Berita Utama</x-ui.badge>
                                <x-ui.badge variant="brand">{{ $featuredNews->categoryLabel() }}</x-ui.badge>
                                <time datetime="{{ $featuredNews->published_at?->toDateString() }}">
                                    {{ $featuredNews->published_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>

                            <h3 class="mt-4 text-2xl font-extrabold leading-snug tracking-[-0.03em] text-brand-950">
                                <a href="{{ route('news.show', $featuredNews) }}" class="transition group-hover:text-brand-800">
                                    {{ $featuredNews->title }}
                                </a>
                            </h3>

                            @if ($featuredNews->summary)
                                <p class="mt-3 text-sm leading-relaxed text-ink/70 sm:text-base">
                                    {{ $featuredNews->summary }}
                                </p>
                            @endif

                            <x-ui.button href="{{ route('news.show', $featuredNews) }}" variant="primary" class="mt-6">
                                Baca Artikel
                            </x-ui.button>
                        </div>
                    </article>

                    <div class="flex flex-col divide-y divide-line rounded-2xl border border-line bg-white lg:col-span-6" data-reveal>
                        @foreach ($latestNews as $article)
                            <article class="group flex flex-col justify-between gap-4 p-5 transition hover:bg-mist sm:flex-row sm:items-center sm:p-6">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-ink/55">
                                        <span class="font-bold uppercase tracking-[0.12em] text-brand-800">
                                            {{ $article->categoryLabel() }}
                                        </span>
                                        <span aria-hidden="true">&middot;</span>
                                        <time datetime="{{ $article->published_at?->toDateString() }}">
                                            {{ $article->published_at?->translatedFormat('d M Y') }}
                                        </time>
                                    </div>
                                    <h3 class="mt-2 text-base font-extrabold leading-snug tracking-[-0.02em] text-brand-950 transition group-hover:text-brand-800 sm:text-lg">
                                        <a href="{{ route('news.show', $article) }}">
                                            {{ $article->title }}
                                        </a>
                                    </h3>
                                    @if ($article->summary)
                                        <p class="mt-1.5 line-clamp-2 text-sm text-ink/65">
                                            {{ $article->summary }}
                                        </p>
                                    @endif
                                </div>

                                @if ($article->image_path)
                                    <a href="{{ route('news.show', $article) }}" class="aspect-[4/5] w-20 shrink-0 overflow-hidden rounded-xl border border-line bg-mist sm:w-24">
                                        <img
                                            src="{{ $article->imageUrl() }}"
                                            alt="{{ $article->image_alt ?? $article->title }}"
                                            @class([
                                                'h-full w-full',
                                                'object-contain' => $article->is_poster,
                                                'object-cover' => ! $article->is_poster,
                                            ])
                                            loading="lazy"
                                            decoding="async"
                                        >
                                    </a>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 8. Galeri --}}
    <section id="galeri" aria-labelledby="gallery-heading" class="scroll-mt-24 bg-mist py-20 lg:py-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">06</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Dokumentasi Resmi</span>
                    </div>
                    <h2 id="gallery-heading" class="mt-5 max-w-[18ch] text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Galeri Foto &amp; Video
                    </h2>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink/65">
                        Cuplikan dokumentasi kegiatan pembelajaran, keagamaan, kunjungan industri, dan agenda resmi sekolah.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-ui.button href="{{ route('gallery.photos') }}" variant="outline">Galeri Foto</x-ui.button>
                    <x-ui.button href="{{ route('gallery.videos') }}" variant="outline">Galeri Video</x-ui.button>
                </div>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($latestPhotos as $photo)
                    <a
                        href="{{ route('gallery.photos') }}"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-soft transition hover:-translate-y-1 hover:border-brand-300"
                        data-reveal
                    >
                        <div class="aspect-[4/5] overflow-hidden bg-brand-950/5">
                            <img
                                src="{{ $photo->imageUrl() }}"
                                alt="{{ $photo->image_alt ?? $photo->title }}"
                                class="h-full w-full object-contain transition duration-500 group-hover:scale-[1.02]"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <div class="p-5">
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.14em] text-brand-800">
                                {{ $photo->category ?? 'Foto Sekolah' }}
                            </p>
                            <h3 class="mt-1.5 text-lg font-extrabold tracking-[-0.02em] text-brand-950">
                                {{ $photo->title }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($latestVideos->isNotEmpty())
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    @foreach ($latestVideos as $video)
                        <a
                            href="{{ route('gallery.videos') }}"
                            class="group flex items-center justify-between gap-4 rounded-2xl border border-line bg-white p-5 shadow-soft transition hover:border-brand-300"
                            data-reveal
                        >
                            <div class="flex items-start gap-4">
                                <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-800 text-white transition group-hover:bg-brand-950">
                                    <x-ui.icon name="play" class="h-5 w-5" />
                                </span>
                                <div>
                                    <p class="text-[0.65rem] font-bold uppercase tracking-[0.14em] text-brand-800">
                                        Video &middot; {{ ucfirst($video->video_platform ?? 'Video') }}
                                    </p>
                                    <h3 class="mt-1 text-base font-extrabold text-brand-950">{{ $video->title }}</h3>
                                    <p class="mt-1 line-clamp-2 text-sm text-ink/65">{{ $video->description }}</p>
                                </div>
                            </div>
                            <x-ui.icon name="arrow-right" class="h-4 w-4 shrink-0 text-brand-800" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 9. SPMB --}}
    <section id="spmb" aria-labelledby="spmb-heading" class="relative overflow-hidden bg-sun-400">
        <div class="blueprint-grid-light pointer-events-none absolute inset-0 opacity-45" aria-hidden="true"></div>

        <div class="container-site relative grid gap-8 py-14 lg:grid-cols-12 lg:items-center lg:gap-12 lg:py-16">
            <div class="lg:col-span-7">
                <p class="eyebrow text-brand-950">Penerimaan Murid Baru</p>
                <h2 id="spmb-heading" class="mt-4 max-w-[22ch] text-[clamp(2rem,3.6vw,3.3rem)] leading-[1.06] text-ink">
                    Informasi SPMB melalui portal resmi Jawa Barat.
                </h2>
                <p class="mt-4 max-w-xl text-sm font-medium leading-relaxed text-ink/80 sm:text-base">
                    Website sekolah tidak menerima formulir pendaftaran. Seluruh tahapan dan pendaftaran resmi dilaksanakan melalui portal Pemerintah Provinsi Jawa Barat.
                </p>

                @if ($spmbAnnouncement)
                    <p class="mt-4 text-xs font-semibold text-ink/75">
                        Pengumuman terbaru ({{ $spmbAnnouncement->published_at?->translatedFormat('d M Y') }}):
                        <a href="{{ route('news.show', $spmbAnnouncement) }}" class="underline decoration-ink/40 underline-offset-2 hover:text-brand-950">
                            {{ $spmbAnnouncement->title }}
                        </a>
                    </p>
                @endif
            </div>

            <div class="lg:col-span-5 lg:justify-self-end">
                <div class="flex flex-wrap items-center gap-3">
                    <x-ui.button href="{{ route('spmb') }}" variant="primary">
                        Info &amp; Tahapan SPMB
                    </x-ui.button>
                    <x-ui.button
                        href="{{ config('school.links.spmb') }}"
                        variant="light"
                        icon="arrow-up-right"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Portal SPMB Jabar
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. Kontak dan Lokasi --}}
    <section id="kontak" class="scroll-mt-24 bg-white py-20 lg:py-24">
        <div class="container-site">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div data-reveal>
                    <div class="flex items-center gap-4">
                        <span class="eyebrow text-brand-700">07</span>
                        <span class="h-px w-10 bg-brand-900/20" aria-hidden="true"></span>
                        <span class="eyebrow text-ink/50">Kontak &amp; Lokasi</span>
                    </div>

                    <h2 class="mt-5 max-w-[19ch] text-[clamp(2.2rem,4.2vw,3.75rem)] leading-[1.04] text-brand-950">
                        Mari terhubung dengan sekolah.
                    </h2>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-ink/65">
                        Sampaikan pertanyaan, kunjungan, atau kebutuhan informasi melalui kanal resmi berikut.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-ui.button href="{{ route('contact.index') }}" variant="primary">
                        Kirim Pesan
                    </x-ui.button>
                    <x-ui.button
                        href="{{ config('school.map.link') }}"
                        variant="outline"
                        icon="arrow-up-right"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Buka di Google Maps
                    </x-ui.button>
                </div>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-5" data-reveal>
                    <div class="h-full rounded-[1.5rem] border border-line bg-mist p-6 shadow-soft sm:p-8">
                        <dl class="divide-y divide-line">
                            <div class="flex gap-4 pb-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                    <x-ui.icon name="map-pin" class="h-[18px] w-[18px]" />
                                </span>
                                <div>
                                    <dt class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-ink/50">Alamat</dt>
                                    <dd class="mt-1.5 text-sm leading-relaxed text-ink/80">{{ config('school.address') }}</dd>
                                </div>
                            </div>

                            <div class="flex gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                    <x-ui.icon name="phone" class="h-[18px] w-[18px]" />
                                </span>
                                <div>
                                    <dt class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-ink/50">Telepon</dt>
                                    <dd class="mt-1.5 text-sm font-semibold text-ink/80">
                                        <a href="tel:{{ config('school.phone_href') }}" class="transition hover:text-brand-800">{{ config('school.phone') }}</a>
                                    </dd>
                                </div>
                            </div>

                            <div class="flex gap-4 py-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                    <x-ui.icon name="mail" class="h-[18px] w-[18px]" />
                                </span>
                                <div class="min-w-0">
                                    <dt class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-ink/50">Email</dt>
                                    <dd class="mt-1.5 break-all text-sm font-semibold text-ink/80">
                                        <a href="mailto:{{ config('school.email') }}" class="transition hover:text-brand-800">{{ config('school.email') }}</a>
                                    </dd>
                                </div>
                            </div>

                            <div class="flex gap-4 pt-5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                    <x-ui.icon name="clock" class="h-[18px] w-[18px]" />
                                </span>
                                <div class="flex-1">
                                    <dt class="text-[0.65rem] font-bold uppercase tracking-[0.18em] text-ink/50">Jam Layanan</dt>
                                    <dd class="mt-2 space-y-1 text-xs leading-relaxed text-ink/70">
                                        @foreach (config('school.hours') as $hours)
                                            <p class="flex justify-between gap-4">
                                                <span>{{ $hours['days'] }}</span>
                                                <span class="font-semibold text-ink/85">{{ $hours['time'] }}</span>
                                            </p>
                                        @endforeach
                                    </dd>
                                </div>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="lg:col-span-7" data-reveal>
                    <div class="h-full overflow-hidden rounded-[1.5rem] border border-line bg-white shadow-soft">
                        <iframe
                            src="{{ config('school.map.embed') }}"
                            title="Peta lokasi SMKN 9 Kota Bekasi di Jakamulya, Bekasi Selatan"
                            class="h-[340px] w-full sm:h-[440px] lg:h-full lg:min-h-[440px]"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
