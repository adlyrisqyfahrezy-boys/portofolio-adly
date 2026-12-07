@php
    $profile = config('school.profile');
    $principal = config('school.principal');
    $accreditation = config('school.accreditation');
    $identity = config('school.identity');
    $statsSource = config('school.stats_source');
@endphp

<x-layouts.public
    title="Profil Sekolah"
    description="Identitas resmi, sejarah singkat, visi, misi, nilai sekolah, dan data sekolah SMKN 9 Kota Bekasi berdasarkan sumber Kemendikdasmen."
>
    <x-ui.page-header
        eyebrow="Profil Sekolah"
        title="Identitas, Arah Mutu &amp; Data Sekolah"
        description="Informasi resmi mengenai identitas satuan pendidikan, sejarah singkat, visi, misi, nilai sekolah, serta data statistik terverifikasi SMKN 9 Kota Bekasi."
        :breadcrumbs="[['label' => 'Profil']]"
    >
        <x-slot:actions>
            <x-ui.button href="{{ route('profile.principal') }}" variant="sun">
                Sambutan Kepala Sekolah
            </x-ui.button>
            <x-ui.button href="{{ route('profile.accreditation') }}" variant="outline-light">
                Akreditasi {{ $accreditation['grade'] }}
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Subnavigasi --}}
    <nav aria-label="Navigasi bagian profil" class="border-b border-line bg-white">
        <div class="container-site flex flex-wrap items-center gap-2 py-3.5 text-sm font-bold">
            <a href="#identitas" class="rounded-lg px-3.5 py-2 text-brand-950 transition hover:bg-brand-50 hover:text-brand-800">Identitas</a>
            <a href="#sejarah" class="rounded-lg px-3.5 py-2 text-brand-950 transition hover:bg-brand-50 hover:text-brand-800">Sejarah</a>
            <a href="#visi-misi" class="rounded-lg px-3.5 py-2 text-brand-950 transition hover:bg-brand-50 hover:text-brand-800">Visi &amp; Misi</a>
            <a href="#data-sekolah" class="rounded-lg px-3.5 py-2 text-brand-950 transition hover:bg-brand-50 hover:text-brand-800">Data Sekolah</a>
        </div>
    </nav>

    {{-- Identitas --}}
    <section id="identitas" class="scroll-mt-24 bg-mist py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12 lg:items-start">
            <div class="lg:col-span-5">
                <p class="eyebrow text-brand-700">01 &middot; Identitas Satuan Pendidikan</p>
                <h2 class="mt-4 text-3xl font-extrabold tracking-[-0.035em] text-brand-950">
                    {{ config('school.legal_name') }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-ink/70">
                    {{ config('school.intro') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($profile['values'] as $value)
                        <x-ui.badge variant="brand">{{ $value }}</x-ui.badge>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                    <dl class="divide-y divide-line">
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">NPSN</dt>
                            <dd class="text-sm font-bold text-brand-950 sm:col-span-2">{{ config('school.npsn') }}</dd>
                        </div>
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Status Sekolah</dt>
                            <dd class="text-sm font-semibold text-brand-950 sm:col-span-2">{{ $identity['status'] }} ({{ config('school.type') }})</dd>
                        </div>
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Tahun Berdiri</dt>
                            <dd class="text-sm font-semibold text-brand-950 sm:col-span-2">{{ config('school.founded') }}</dd>
                        </div>
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Kepala Sekolah</dt>
                            <dd class="text-sm font-semibold text-brand-950 sm:col-span-2">{{ $principal['name'] }}</dd>
                        </div>
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Akreditasi</dt>
                            <dd class="text-sm font-semibold text-brand-950 sm:col-span-2">
                                {{ $accreditation['label'] }} &middot; {{ $accreditation['body'] }} ({{ $accreditation['decree'] }}, berlaku hingga {{ $accreditation['valid_until'] }})
                            </dd>
                        </div>
                        <div class="grid gap-2 px-6 py-4 sm:grid-cols-3">
                            <dt class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Alamat</dt>
                            <dd class="text-sm leading-relaxed text-ink/75 sm:col-span-2">{{ config('school.address') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Sejarah --}}
    <section id="sejarah" class="scroll-mt-24 border-y border-line bg-white py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-6">
                <p class="eyebrow text-brand-700">02 &middot; Sejarah Singkat</p>
                <h2 class="mt-4 text-3xl font-extrabold tracking-[-0.035em] text-brand-950">
                    Melayani pendidikan vokasi sejak {{ config('school.founded') }}
                </h2>
                <div class="mt-6 space-y-4 text-base leading-[1.8] text-ink/75">
                    @foreach (config('school.history') as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <figure class="overflow-hidden rounded-2xl border border-line bg-mist shadow-soft">
                    <img
                        src="{{ asset(config('school.hero.image')) }}"
                        alt="{{ config('school.hero.alt') }}"
                        class="aspect-[16/10] w-full object-cover"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption class="border-t border-line px-5 py-3.5 text-xs font-medium text-ink/60">
                        Lingkungan kampus {{ config('school.name') }} di Jakamulya, Bekasi Selatan.
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section id="visi-misi" class="scroll-mt-24 bg-mist py-16 lg:py-20">
        <div class="container-site">
            <div class="overflow-hidden rounded-[2rem] bg-brand-950 text-white shadow-lift">
                <div class="grid gap-12 px-6 py-10 sm:px-10 lg:grid-cols-12 lg:gap-16 lg:px-14 lg:py-14">
                    <div class="lg:col-span-6">
                        <p class="eyebrow text-sun-300">03 &middot; Visi, Nilai &amp; Motto</p>
                        <h2 class="mt-4 text-3xl font-extrabold tracking-[-0.035em]">Visi Sekolah</h2>
                        <p class="mt-5 text-xl font-semibold leading-[1.55] text-white/90 sm:text-2xl">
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
                            <p class="mt-2 text-sm italic leading-relaxed text-white/75">
                                {{ $profile['motto'] }}
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <h3 class="eyebrow text-sun-300">Misi Sekolah</h3>
                        <ol class="mt-4 divide-y divide-white/10 border-t border-white/10">
                            @foreach ($profile['missions'] as $mission)
                                <li class="flex gap-4 py-4">
                                    <span class="pt-0.5 text-xs font-bold tracking-[0.16em] text-sun-300">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="text-sm leading-[1.7] text-white/80">{{ $mission }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
                <div class="brand-rule h-1"></div>
            </div>
        </div>
    </section>

    {{-- Data Sekolah --}}
    <section id="data-sekolah" class="scroll-mt-24 border-t border-line bg-white py-16 lg:py-20">
        <div class="container-site">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="eyebrow text-brand-700">04 &middot; Data Terverifikasi</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.035em] text-brand-950">
                        Data Sekolah Kemendikdasmen
                    </h2>
                    <p class="mt-2 text-sm text-ink/65">
                        Periode {{ $statsSource['period'] }}, diakses {{ $statsSource['accessed'] }}.
                    </p>
                </div>

                <x-ui.button
                    href="{{ $statsSource['url'] }}"
                    variant="outline"
                    icon="arrow-up-right"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Lihat Profil di Kemendikdasmen
                </x-ui.button>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Peserta Didik</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">917 siswa</p>
                    <p class="mt-1 text-sm text-ink/65">496 laki-laki &amp; 421 perempuan</p>
                </div>
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Rombongan Belajar</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">25 rombel</p>
                    <p class="mt-1 text-sm text-ink/65">Tersebar di 3 konsentrasi keahlian</p>
                </div>
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Pendidik</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">41 guru</p>
                    <p class="mt-1 text-sm text-ink/65">Tenaga pendidik aktif</p>
                </div>
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Ruang Kelas</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">19 ruang</p>
                    <p class="mt-1 text-sm text-ink/65">Ruang kelas pembelajaran</p>
                </div>
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Luas Tanah</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">9.601 m&sup2;</p>
                    <p class="mt-1 text-sm text-ink/65">Data sarana prasarana Kemendikdasmen</p>
                </div>
                <div class="rounded-2xl border border-line bg-mist p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Akreditasi</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-[-0.04em] text-brand-950">Peringkat A</p>
                    <p class="mt-1 text-sm text-ink/65">BAN-PDM {{ $accreditation['year'] }} ({{ $accreditation['decree'] }})</p>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap gap-3">
                <x-ui.button href="{{ route('profile.principal') }}" variant="primary">
                    Sambutan Kepala Sekolah
                </x-ui.button>
                <x-ui.button href="{{ route('profile.accreditation') }}" variant="outline">
                    Detail Akreditasi
                </x-ui.button>
                <x-ui.button href="{{ route('majors.index') }}" variant="outline">
                    Konsentrasi Keahlian
                </x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.public>
