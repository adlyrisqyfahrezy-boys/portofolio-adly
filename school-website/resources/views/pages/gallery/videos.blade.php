<x-layouts.public
    title="Galeri Video"
    description="Kumpulan video profil konsentrasi keahlian, kunjungan industri, dan kegiatan resmi SMKN 9 Kota Bekasi."
>
    <x-ui.page-header
        eyebrow="Dokumentasi Audio Visual"
        title="Galeri Video"
        description="Kumpulan video kegiatan, profil program keahlian, dan dokumentasi resmi sekolah. Video YouTube dimuat saat Anda menekan tombol putar."
        :breadcrumbs="[
            ['label' => 'Galeri'],
            ['label' => 'Video'],
        ]"
    >
        <x-slot:actions>
            <x-ui.button href="{{ route('gallery.photos') }}" variant="outline-light">
                Lihat Galeri Foto
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="bg-mist py-16 lg:py-20">
        <div class="container-site">
            @if ($videos->isEmpty())
                <x-ui.empty-state
                    title="Belum ada video tersedia"
                    description="Dokumentasi video sekolah akan tampil di halaman ini setelah dipublikasikan."
                    :action-url="route('home')"
                    action-label="Kembali ke Beranda"
                />
            @else
                <div class="grid gap-6 lg:grid-cols-2">
                    @foreach ($videos as $video)
                        @php
                            $isYoutube = $video->video_platform === 'youtube';
                            $thumb = $video->thumbnailUrl();
                        @endphp

                        <article class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                            @if ($isYoutube && $video->embed_url)
                                {{-- Click-to-load YouTube embed: no iframe created until clicked, no autoplay --}}
                                <div
                                    x-data="{
                                        loaded: false,
                                        mountPlayer() {
                                            if (this.loaded) return;
                                            this.loaded = true;
                                            const iframe = document.createElement('iframe');
                                            iframe.src = @js($video->embed_url . '?rel=0');
                                            iframe.title = @js($video->title);
                                            iframe.className = 'h-full w-full';
                                            iframe.allow = 'accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                                            iframe.allowFullscreen = true;
                                            this.$refs.playerSlot.appendChild(iframe);
                                        }
                                    }"
                                    class="relative aspect-video w-full overflow-hidden bg-brand-950"
                                >
                                    <button
                                        x-show="!loaded"
                                        type="button"
                                        @click="mountPlayer()"
                                        aria-label="Muat dan putar video {{ $video->title }}"
                                        class="group relative flex h-full w-full items-center justify-center text-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500"
                                    >
                                        @if ($thumb)
                                            <img
                                                src="{{ $thumb }}"
                                                alt="Thumbnail {{ $video->title }}"
                                                class="h-full w-full object-cover opacity-80 transition duration-500 group-hover:scale-[1.03]"
                                                loading="lazy"
                                                decoding="async"
                                            >
                                        @endif
                                        <div class="absolute inset-0 bg-brand-950/45 transition group-hover:bg-brand-950/30"></div>
                                        <span class="relative inline-flex items-center gap-3 rounded-2xl bg-sun-400 px-5 py-3 text-sm font-extrabold text-ink shadow-lift transition group-hover:bg-sun-300">
                                            <x-ui.icon name="play" class="h-5 w-5" />
                                            Putar Video YouTube
                                        </span>
                                    </button>

                                    <div x-show="loaded" x-ref="playerSlot" class="h-full w-full"></div>
                                </div>
                            @else
                                {{-- Instagram video opens in a new tab (no heavy third-party embed) --}}
                                <div class="relative flex aspect-video w-full flex-col justify-between overflow-hidden bg-brand-950 p-6 text-white">
                                    <div class="blueprint-grid pointer-events-none absolute inset-0 opacity-35" aria-hidden="true"></div>
                                    <div class="relative flex items-center justify-between gap-3">
                                        <x-ui.badge variant="dark">Instagram Reel</x-ui.badge>
                                        <x-ui.icon name="instagram" class="h-5 w-5 text-sun-300" />
                                    </div>
                                    <div class="relative">
                                        <p class="text-lg font-extrabold leading-snug">{{ $video->title }}</p>
                                        <p class="mt-1 text-xs text-white/65">Ditayangkan melalui akun resmi Instagram {{ config('school.name') }}</p>
                                    </div>
                                    <div class="relative">
                                        <x-ui.button
                                            href="{{ $video->video_url ?? config('school.links.instagram') }}"
                                            variant="sun"
                                            icon="arrow-up-right"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            Tonton di Instagram
                                        </x-ui.button>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.14em] text-brand-800">
                                        {{ $video->category ?? 'Video Sekolah' }}
                                    </p>
                                    <span class="text-xs font-semibold text-ink/50">
                                        {{ ucfirst($video->video_platform ?? 'Video') }}
                                    </span>
                                </div>
                                <h2 class="mt-2 text-xl font-extrabold text-brand-950">{{ $video->title }}</h2>
                                @if ($video->description)
                                    <p class="mt-2.5 text-sm leading-relaxed text-ink/70">
                                        {{ $video->description }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
