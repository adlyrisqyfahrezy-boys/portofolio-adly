<x-layouts.public
    :title="$facility->name"
    :description="$facility->summary ?? $facility->description"
    :image="$facility->image_path"
    :image-alt="$facility->image_alt"
>
    <x-ui.page-header
        :eyebrow="$facility->category"
        :title="$facility->name"
        :description="$facility->summary"
        :breadcrumbs="[
            ['label' => 'Fasilitas', 'url' => route('facilities.index')],
            ['label' => $facility->name],
        ]"
    >
        <x-slot:actions>
            <x-ui.button href="{{ route('facilities.index') }}" variant="outline-light" icon="arrow-left">
                Semua Fasilitas
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="bg-mist py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                <figure class="overflow-hidden rounded-[1.75rem] border border-line bg-white shadow-soft">
                    <img
                        src="{{ $facility->imageUrl() }}"
                        alt="{{ $facility->image_alt }}"
                        class="aspect-[16/10] w-full object-cover"
                    >
                    <figcaption class="border-t border-line px-6 py-4 text-sm font-medium text-ink/70">
                        {{ $facility->image_alt }}
                    </figcaption>
                </figure>

                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <p class="eyebrow text-brand-700">Informasi Fasilitas</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-brand-950">{{ $facility->name }}</h2>

                    @if ($facility->description)
                        <p class="mt-4 text-base leading-[1.85] text-ink/75">
                            {{ $facility->description }}
                        </p>
                    @endif

                    @if ($facility->function_note)
                        <div class="mt-6 rounded-xl border border-brand-200 bg-brand-50/70 p-4">
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-800">Fungsi Umum</p>
                            <p class="mt-1.5 text-sm leading-relaxed text-brand-950">{{ $facility->function_note }}</p>
                        </div>
                    @endif
                </div>

                @if (! empty($facility->gallery) && count($facility->gallery) > 1)
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                        <p class="eyebrow text-brand-700">Galeri Terverifikasi</p>
                        <h2 class="mt-2 text-2xl font-extrabold text-brand-950">Dokumentasi {{ $facility->name }}</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            @foreach ($facility->gallery as $photo)
                                <figure class="overflow-hidden rounded-xl border border-line bg-mist">
                                    <img
                                        src="{{ \App\Support\MediaUrl::resolve($photo['path']) }}"
                                        alt="{{ $photo['alt'] ?? $facility->name }}"
                                        class="aspect-[4/3] w-full object-cover"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    @if (! empty($photo['caption']))
                                        <figcaption class="px-4 py-3 text-xs font-medium text-ink/70">
                                            {{ $photo['caption'] }}
                                        </figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-4">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft">
                    <p class="eyebrow text-brand-700">Program Terkait</p>
                    <div class="mt-4 space-y-3">
                        @foreach ($relatedMajors as $major)
                            <a href="{{ route('majors.show', $major) }}" class="group flex items-center justify-between gap-3 rounded-xl border border-line p-3.5 transition hover:border-brand-300 hover:bg-mist">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-brand-800">{{ $major->short_name }}</p>
                                    <p class="mt-0.5 text-sm font-bold text-brand-950 group-hover:text-brand-800">{{ $major->name }}</p>
                                </div>
                                <x-ui.icon name="arrow-right" class="h-4 w-4 shrink-0 text-brand-800" />
                            </a>
                        @endforeach
                    </div>
                </div>

                @if ($otherFacilities->isNotEmpty())
                    <div class="rounded-2xl border border-line bg-white p-6 shadow-soft">
                        <p class="eyebrow text-brand-700">Fasilitas Lainnya</p>
                        <div class="mt-4 space-y-3">
                            @foreach ($otherFacilities as $other)
                                <a href="{{ route('facilities.show', $other) }}" class="group flex items-center gap-3 rounded-xl border border-line p-2.5 transition hover:border-brand-300 hover:bg-mist">
                                    <img src="{{ $other->imageUrl() }}" alt="{{ $other->image_alt }}" class="h-14 w-16 shrink-0 rounded-lg object-cover" loading="lazy">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-brand-950 group-hover:text-brand-800">{{ $other->name }}</p>
                                        <p class="text-xs text-ink/55">{{ $other->category }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.public>
