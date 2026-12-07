<x-layouts.public
    title="Fasilitas Sekolah"
    description="Dokumentasi fasilitas belajar, laboratorium keahlian, ruang praktik siswa, lapangan olahraga, dan taman lingkungan SMKN 9 Kota Bekasi."
>
    <x-ui.page-header
        eyebrow="Sarana &amp; Prasarana"
        title="Fasilitas Sekolah"
        description="Sarana dan prasarana penunjang pembelajaran teori, praktik kejuruan, kegiatan olahraga, dan kenyamanan lingkungan sekolah."
        :breadcrumbs="[['label' => 'Fasilitas']]"
    />

    <section class="bg-mist py-16 lg:py-24">
        <div class="container-site">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-12">
                @foreach ($facilities as $facility)
                    @php
                        $colSpan = $loop->first || $loop->last ? 'lg:col-span-7' : 'lg:col-span-5';
                    @endphp
                    <article class="group flex flex-col overflow-hidden rounded-[1.75rem] border border-line bg-white shadow-soft transition duration-300 hover:-translate-y-1 hover:border-brand-300 {{ $colSpan }}">
                        <a href="{{ route('facilities.show', $facility) }}" class="relative block aspect-[16/10] overflow-hidden bg-brand-950">
                            <img
                                src="{{ $facility->imageUrl() }}"
                                alt="{{ $facility->image_alt }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-950/75 via-brand-950/10 to-transparent"></div>
                            <span class="absolute left-5 top-5 rounded-lg border border-white/25 bg-brand-950/60 px-3 py-1 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-sun-300 backdrop-blur-sm">
                                {{ $facility->category }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col p-6 sm:p-8">
                            <h2 class="text-2xl font-extrabold tracking-[-0.03em] text-brand-950">
                                <a href="{{ route('facilities.show', $facility) }}" class="transition group-hover:text-brand-800">
                                    {{ $facility->name }}
                                </a>
                            </h2>

                            @if ($facility->summary)
                                <p class="mt-3 text-sm leading-relaxed text-ink/70 sm:text-base">
                                    {{ $facility->summary }}
                                </p>
                            @endif

                            <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t border-line pt-5">
                                <a href="{{ route('facilities.show', $facility) }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-800 transition hover:text-brand-950">
                                    Lihat detail fasilitas
                                    <x-ui.icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-0.5" />
                                </a>

                                @if ($facility->major)
                                    <a href="{{ route('majors.show', $facility->major) }}" class="text-xs font-bold uppercase tracking-[0.12em] text-ink/55 hover:text-brand-800">
                                        {{ $facility->major->short_name }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
