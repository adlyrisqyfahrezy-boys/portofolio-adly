<x-layouts.public
    :title="$major->name"
    :description="$major->summary"
    :image="$major->cover_image_path"
    :image-alt="$major->name . ' SMKN 9 Kota Bekasi'"
>
    <x-ui.page-header
        eyebrow="Konsentrasi Keahlian &middot; {{ $major->short_name }}"
        :title="$major->name"
        :description="$major->summary"
        :breadcrumbs="[
            ['label' => 'Konsentrasi Keahlian', 'url' => route('majors.index')],
            ['label' => $major->short_name],
        ]"
    >
        <x-slot:actions>
            @if ($major->portal_url)
                <x-ui.button
                    href="{{ $major->portal_url }}"
                    variant="sun"
                    icon="arrow-up-right"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Kunjungi Portal {{ $major->short_name }}
                </x-ui.button>
            @endif
            <x-ui.button href="{{ route('contact.index') }}" variant="outline-light">
                Hubungi Sekolah
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="border-b border-line bg-white py-8">
        <div class="container-site grid grid-cols-2 gap-6 sm:grid-cols-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Masa Belajar</p>
                <p class="mt-1 text-xl font-extrabold text-brand-950">{{ $major->study_duration }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Jumlah Kelas</p>
                <p class="mt-1 text-xl font-extrabold text-brand-950">{{ $major->class_count }} kelas</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Kapasitas Rombel</p>
                <p class="mt-1 text-xl font-extrabold text-brand-950">{{ $major->total_capacity }} siswa</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Mapel Khusus</p>
                <p class="mt-1 text-xl font-extrabold text-brand-950">{{ count($major->special_subjects ?? []) }} mapel</p>
            </div>
        </div>
    </section>

    <section class="bg-mist py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <div class="flex items-center gap-4">
                        @if ($major->logo_path)
                            <img src="{{ $major->logoUrl() }}" alt="Logo {{ $major->name }}" class="h-14 w-14 rounded-xl border border-line object-contain p-1.5">
                        @endif
                        <div>
                            <p class="eyebrow text-brand-700">Deskripsi Program</p>
                            <h2 class="mt-1 text-2xl font-extrabold text-brand-950">Tentang {{ $major->name }}</h2>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4 text-base leading-[1.85] text-ink/75">
                        @foreach (explode("\n\n", $major->description) as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                @if (! empty($major->competencies))
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                        <p class="eyebrow text-brand-700">Kurikulum &amp; Praktik</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-brand-950">Kompetensi yang Dipelajari</h2>
                        <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                            @foreach ($major->competencies as $competency)
                                <li class="flex items-start gap-3 rounded-xl border border-line bg-mist px-4 py-3 text-sm font-semibold text-brand-950">
                                    <x-ui.icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-700" />
                                    <span>{{ $competency }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($major->career_prospects))
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                        <p class="eyebrow text-brand-700">Prospek Lulusan</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-brand-950">Peluang Karier</h2>
                        <div class="mt-6 flex flex-wrap gap-2.5">
                            @foreach ($major->career_prospects as $career)
                                <span class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-2 text-sm font-bold text-brand-900">
                                    {{ $career }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (! empty($major->special_subjects))
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                        <p class="eyebrow text-brand-700">Struktur Mata Pelajaran</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-brand-950">Mata Pelajaran Kejuruan</h2>
                        <div class="mt-5 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-line text-xs uppercase tracking-[0.12em] text-ink/50">
                                        <th class="py-3 pr-4">Kode</th>
                                        <th class="py-3 pr-4">Mata Pelajaran</th>
                                        <th class="py-3 text-right">Jam/SKS</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line">
                                    @foreach ($major->special_subjects as $subject)
                                        <tr>
                                            <td class="py-3 pr-4 font-mono text-xs font-bold text-brand-800">{{ $subject['code'] }}</td>
                                            <td class="py-3 pr-4 font-semibold text-brand-950">{{ $subject['name'] }}</td>
                                            <td class="py-3 text-right font-bold text-ink/70">{{ $subject['hours'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-4">
                @if ($major->cover_image_path)
                    <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                        <img
                            src="{{ $major->coverImageUrl() }}"
                            alt="Kegiatan belajar {{ $major->name }}"
                            class="aspect-[4/3] w-full object-cover"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                @endif

                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft">
                    <p class="eyebrow text-brand-700">Ringkasan Akademik</p>
                    <dl class="mt-5 space-y-4 text-sm">
                        @if ($major->learning_focus)
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.12em] text-ink/50">Fokus Pembelajaran</dt>
                                <dd class="mt-1 leading-relaxed text-ink/75">{{ $major->learning_focus }}</dd>
                            </div>
                        @endif
                        @if ($major->graduate_output)
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-[0.12em] text-ink/50">Output Lulusan</dt>
                                <dd class="mt-1 leading-relaxed text-ink/75">{{ $major->graduate_output }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if (! empty($major->class_distribution))
                        <div class="mt-6 border-t border-line pt-5">
                            <p class="text-xs font-bold uppercase tracking-[0.12em] text-ink/50">Distribusi Kelas</p>
                            <ul class="mt-3 space-y-2 text-sm">
                                @foreach ($major->class_distribution as $row)
                                    <li class="flex items-center justify-between rounded-lg bg-mist px-3 py-2">
                                        <span class="font-bold text-brand-950">{{ $row['grade'] }}</span>
                                        <span class="text-ink/70">{{ $row['classes'] }} kelas &middot; {{ $row['capacity'] }} kursi</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                @if (! empty($major->supporting_facilities))
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft">
                        <p class="eyebrow text-brand-700">Sarana Pendukung</p>
                        <ul class="mt-4 space-y-2.5 text-sm text-ink/75">
                            @foreach ($major->supporting_facilities as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600" aria-hidden="true"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($facilities->isNotEmpty())
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft">
                        <p class="eyebrow text-brand-700">Fasilitas Terkait</p>
                        <div class="mt-4 space-y-3">
                            @foreach ($facilities as $facility)
                                <a href="{{ route('facilities.show', $facility) }}" class="group flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:border-brand-300 hover:bg-mist">
                                    <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->image_alt }}" class="h-14 w-16 shrink-0 rounded-lg object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-brand-950 group-hover:text-brand-800">{{ $facility->name }}</p>
                                        <p class="text-xs text-ink/55">{{ $facility->category }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rounded-2xl bg-brand-950 p-6 text-white shadow-soft">
                    <p class="eyebrow text-sun-300">Informasi &amp; Konsultasi</p>
                    <h3 class="mt-3 text-xl font-extrabold">Ingin bertanya tentang {{ $major->short_name }}?</h3>
                    <p class="mt-2 text-sm text-white/75">Hubungi sekolah atau kunjungi halaman informasi SPMB resmi Jawa Barat.</p>
                    <div class="mt-5 flex flex-col gap-2.5">
                        @if ($major->portal_url)
                            <x-ui.button
                                href="{{ $major->portal_url }}"
                                variant="sun"
                                icon="arrow-up-right"
                                class="w-full"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Portal {{ $major->short_name }}
                            </x-ui.button>
                        @endif
                        <x-ui.button href="{{ route('contact.index') }}" variant="light" class="w-full">
                            Hubungi Sekolah
                        </x-ui.button>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @if ($relatedNews->isNotEmpty())
        <section class="border-t border-line bg-white py-16 lg:py-20">
            <div class="container-site">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow text-brand-700">Publikasi Terkait</p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-[-0.03em] text-brand-950 sm:text-3xl">
                            Berita &amp; Prestasi Terkait
                        </h2>
                    </div>
                    <x-ui.button href="{{ route('news.index') }}" variant="outline">Semua Berita</x-ui.button>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedNews as $article)
                        <x-ui.news-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
