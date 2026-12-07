@php
    $principal = config('school.principal');
@endphp

<x-layouts.public
    title="Sambutan Kepala Sekolah"
    description="Sambutan resmi Kepala SMKN 9 Kota Bekasi, {{ $principal['name'] }}."
    :image="$principal['photo']"
    :image-alt="$principal['photo_alt']"
>
    <x-ui.page-header
        eyebrow="Sambutan Resmi"
        title="Sambutan Kepala Sekolah"
        description="{{ $principal['name'] }} — {{ $principal['role'] }}."
        :breadcrumbs="[
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Sambutan Kepala Sekolah'],
        ]"
    />

    <section class="bg-mist py-16 lg:py-24">
        <div class="container-site">
            <div class="grid items-start gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <figure class="sticky top-28 overflow-hidden rounded-[1.75rem] border border-line bg-white shadow-lift">
                        <img
                            src="{{ asset($principal['photo']) }}"
                            alt="{{ $principal['photo_alt'] }}"
                            width="1024"
                            height="1536"
                            class="aspect-[2/3] w-full object-cover object-top"
                        >
                        <figcaption class="border-t border-line bg-white p-6">
                            <p class="text-lg font-extrabold text-brand-950">{{ $principal['name'] }}</p>
                            <p class="mt-1 text-xs font-bold uppercase tracking-[0.15em] text-brand-800">{{ $principal['role'] }}</p>
                            <p class="mt-3 text-xs text-ink/55">
                                Ditampilkan pada <time datetime="2026-02-23">{{ $principal['date'] }}</time>
                            </p>
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-10">
                        <blockquote class="border-l-4 border-sun-400 pl-5 text-lg font-semibold leading-relaxed text-brand-950 sm:text-xl">
                            &ldquo;{{ $principal['quote'] }}&rdquo;
                        </blockquote>

                        <div class="mt-8 space-y-5 text-base leading-[1.85] text-ink/80">
                            @foreach ($principal['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        <div class="mt-10 border-t border-line pt-6">
                            <p class="text-sm text-ink/60">Hormat kami,</p>
                            <p class="mt-2 text-lg font-extrabold text-brand-950">{{ $principal['name'] }}</p>
                            <p class="text-sm font-medium text-ink/60">{{ $principal['role'] }}</p>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-ui.button href="{{ route('profile.index') }}" variant="outline" icon="arrow-left">
                            Kembali ke Profil Sekolah
                        </x-ui.button>
                        <x-ui.button href="{{ route('majors.index') }}" variant="primary">
                            Lihat Konsentrasi Keahlian
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
