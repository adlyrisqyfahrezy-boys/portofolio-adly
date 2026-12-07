<x-layouts.public
    title="Konsentrasi Keahlian"
    description="Tiga konsentrasi keahlian SMKN 9 Kota Bekasi: Sistem Informasi Jaringan dan Aplikasi (SIJA), Desain Komunikasi Visual (DKV), dan Layanan Perbankan (LPB)."
>
    <x-ui.page-header
        eyebrow="Program Vokasi"
        title="Konsentrasi Keahlian"
        description="Tiga jalur keahlian vokasi di SMKN 9 Kota Bekasi yang memadukan pembelajaran teori, praktik laboratorium, dan kebutuhan dunia usaha serta dunia industri."
        :breadcrumbs="[['label' => 'Konsentrasi Keahlian']]"
    >
        <x-slot:actions>
            <x-ui.button href="{{ route('spmb') }}" variant="sun">Info SPMB</x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="border-b border-line bg-white py-8">
        <div class="container-site grid grid-cols-3 gap-4 text-center sm:text-left">
            <div>
                <p class="text-2xl font-extrabold tracking-[-0.04em] text-brand-950">{{ $majors->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/55">Konsentrasi Aktif</p>
            </div>
            <div>
                <p class="text-2xl font-extrabold tracking-[-0.04em] text-brand-950">{{ $totalClasses }}</p>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/55">Rombongan Belajar</p>
            </div>
            <div>
                <p class="text-2xl font-extrabold tracking-[-0.04em] text-brand-950">917</p>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/55">Siswa (Dapodik 2026/2027)</p>
            </div>
        </div>
    </section>

    <section class="bg-mist py-16 lg:py-24">
        <div class="container-site space-y-10">
            @foreach ($majors as $major)
                <article class="overflow-hidden rounded-[2rem] border border-line bg-white shadow-soft">
                    <div class="grid lg:grid-cols-12">
                        <div @class([
                            'relative min-h-[260px] bg-brand-950 lg:col-span-5',
                            'lg:order-2' => $loop->even,
                        ])>
                            @if ($major->cover_image_path)
                                <img
                                    src="{{ $major->coverImageUrl() }}"
                                    alt="{{ $major->name }} SMKN 9 Kota Bekasi"
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                >
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/75 via-brand-950/20 to-transparent"></div>
                            <div class="absolute left-6 top-6 flex items-center gap-3">
                                @if ($major->logo_path)
                                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-white p-1.5 shadow-soft">
                                        <img src="{{ $major->logoUrl() }}" alt="Logo {{ $major->name }}" class="h-full w-full object-contain">
                                    </span>
                                @endif
                                <span class="rounded-lg bg-sun-400 px-3 py-1 text-xs font-extrabold tracking-[0.14em] text-ink">
                                    {{ $major->short_name }}
                                </span>
                            </div>
                            <div class="absolute bottom-5 left-6 right-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-white">
                                <span class="rounded-lg border border-white/25 bg-brand-950/60 px-3 py-1 backdrop-blur-sm">
                                    Masa belajar {{ $major->study_duration }}
                                </span>
                                <span class="rounded-lg border border-white/25 bg-brand-950/60 px-3 py-1 backdrop-blur-sm">
                                    {{ $major->class_count }} kelas
                                </span>
                            </div>
                        </div>

                        <div @class([
                            'flex flex-col justify-between p-7 sm:p-10 lg:col-span-7',
                            'lg:order-1' => $loop->even,
                        ])>
                            <div>
                                <p class="eyebrow text-brand-700">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} &middot; Konsentrasi Keahlian
                                </p>
                                <h2 class="mt-3 text-2xl font-extrabold tracking-[-0.03em] text-brand-950 sm:text-3xl">
                                    <a href="{{ route('majors.show', $major) }}" class="transition hover:text-brand-800">
                                        {{ $major->name }}
                                    </a>
                                </h2>

                                <p class="mt-4 text-base leading-relaxed text-ink/75">
                                    {{ $major->summary }}
                                </p>

                                @if (! empty($major->competencies))
                                    <div class="mt-6">
                                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Kompetensi Utama</p>
                                        <div class="mt-2.5 flex flex-wrap gap-2">
                                            @foreach (array_slice($major->competencies, 0, 5) as $comp)
                                                <x-ui.badge variant="neutral">{{ $comp }}</x-ui.badge>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-line pt-6">
                                <x-ui.button href="{{ route('majors.show', $major) }}" variant="primary">
                                    Lihat Profil Lengkap
                                </x-ui.button>
                                @if ($major->portal_url)
                                    <x-ui.button
                                        href="{{ $major->portal_url }}"
                                        variant="outline"
                                        icon="arrow-up-right"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    >
                                        Portal {{ $major->short_name }}
                                    </x-ui.button>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
