@php
    $lightboxItems = $photos->map(fn ($p) => [
        'title' => $p->title,
        'category' => $p->category ?? 'Galeri Foto',
        'description' => $p->description,
        'src' => $p->imageUrl(),
        'alt' => $p->image_alt ?? $p->title,
    ])->values();
@endphp

<x-layouts.public
    title="Galeri Foto"
    description="Dokumentasi foto kegiatan resmi, akademik, dan hari besar keagamaan di SMKN 9 Kota Bekasi."
>
    <x-ui.page-header
        eyebrow="Dokumentasi Visual"
        title="Galeri Foto"
        description="Dokumentasi foto kegiatan sekolah, agenda akademik, dan momen kebersamaan warga SMKN 9 Kota Bekasi."
        :breadcrumbs="[
            ['label' => 'Galeri'],
            ['label' => 'Foto'],
        ]"
    >
        <x-slot:actions>
            <x-ui.button href="{{ route('gallery.videos') }}" variant="outline-light">
                Lihat Galeri Video
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section
        class="bg-mist py-16 lg:py-20"
        x-data="{
            items: @js($lightboxItems),
            activeIndex: null,
            lastFocused: null,
            touchStartX: 0,
            open(index, el) {
                this.lastFocused = el;
                this.activeIndex = index;
            },
            close() {
                this.activeIndex = null;
                this.$nextTick(() => this.lastFocused?.focus());
            },
            prev() {
                if (this.activeIndex === null) return;
                this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
            },
            next() {
                if (this.activeIndex === null) return;
                this.activeIndex = (this.activeIndex + 1) % this.items.length;
            },
            onTouchStart(e) {
                this.touchStartX = e.changedTouches[0].screenX;
            },
            onTouchEnd(e) {
                const diff = e.changedTouches[0].screenX - this.touchStartX;
                if (Math.abs(diff) > 45) {
                    diff > 0 ? this.prev() : this.next();
                }
            }
        }"
        @keydown.escape.window="if (activeIndex !== null) close()"
        @keydown.arrow-left.window="if (activeIndex !== null) prev()"
        @keydown.arrow-right.window="if (activeIndex !== null) next()"
    >
        <div class="container-site">
            @if ($photos->isEmpty())
                <x-ui.empty-state
                    title="Belum ada foto tersedia"
                    description="Dokumentasi foto sekolah akan tampil di halaman ini setelah dipublikasikan."
                    :action-url="route('home')"
                    action-label="Kembali ke Beranda"
                />
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($photos as $photo)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-soft transition hover:-translate-y-1 hover:border-brand-300">
                            <button
                                type="button"
                                @click="open({{ $loop->index }}, $el)"
                                aria-label="Perbesar foto {{ $photo->title }}"
                                class="relative aspect-[4/5] w-full overflow-hidden bg-brand-950/5 text-left focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500"
                            >
                                <img
                                    src="{{ $photo->imageUrl() }}"
                                    alt="{{ $photo->image_alt ?? $photo->title }}"
                                    class="h-full w-full object-contain transition duration-500 group-hover:scale-[1.02]"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </button>

                            <div class="flex flex-1 flex-col p-6">
                                @if ($photo->category)
                                    <p class="text-[0.68rem] font-bold uppercase tracking-[0.14em] text-brand-800">
                                        {{ $photo->category }}
                                    </p>
                                @endif
                                <h2 class="mt-2 text-xl font-extrabold text-brand-950">{{ $photo->title }}</h2>
                                @if ($photo->description)
                                    <p class="mt-2.5 text-sm leading-relaxed text-ink/70">
                                        {{ $photo->description }}
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Accessible Lightbox --}}
        <div
            x-cloak
            x-show="activeIndex !== null"
            x-trap.noscroll="activeIndex !== null"
            role="dialog"
            aria-modal="true"
            aria-label="Penampil foto galeri"
            @touchstart.passive="onTouchStart($event)"
            @touchend.passive="onTouchEnd($event)"
            class="fixed inset-0 z-[80] flex items-center justify-center bg-brand-950/95 p-4 text-white backdrop-blur-sm sm:p-8"
        >
            <template x-if="activeIndex !== null">
                <div class="relative flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-white/15 bg-brand-950 shadow-lift">
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-3.5">
                        <div>
                            <p class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-sun-300" x-text="items[activeIndex].category"></p>
                            <h3 class="text-base font-extrabold" x-text="items[activeIndex].title"></h3>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="prev()"
                                aria-label="Foto sebelumnya"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 text-white transition hover:bg-white/10"
                            >
                                <x-ui.icon name="chevron-left" class="h-5 w-5" />
                            </button>
                            <button
                                type="button"
                                @click="next()"
                                aria-label="Foto berikutnya"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 text-white transition hover:bg-white/10"
                            >
                                <x-ui.icon name="chevron-right" class="h-5 w-5" />
                            </button>
                            <button
                                type="button"
                                @click="close()"
                                aria-label="Tutup penampil foto"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 text-white transition hover:bg-white/10"
                            >
                                <x-ui.icon name="close" class="h-5 w-5" />
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-1 items-center justify-center overflow-hidden bg-black/40 p-4">
                        <img
                            :src="items[activeIndex].src"
                            :alt="items[activeIndex].alt"
                            class="max-h-[65vh] w-auto max-w-full rounded-lg object-contain"
                        >
                    </div>

                    <div class="border-t border-white/10 px-5 py-4 text-sm leading-relaxed text-white/80" x-show="items[activeIndex].description">
                        <p x-text="items[activeIndex].description"></p>
                    </div>
                </div>
            </template>
        </div>
    </section>
</x-layouts.public>
