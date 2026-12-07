@php
    $isProfileActive = request()->routeIs('profile.*');
    $isMajorsActive = request()->routeIs('majors.*');
    $isFacilitiesActive = request()->routeIs('facilities.*');
    $isNewsActive = request()->routeIs('news.*');
    $isGalleryActive = request()->routeIs('gallery.*');
    $isContactActive = request()->routeIs('contact.*');
    $isSpmbActive = request()->routeIs('spmb');
@endphp

<div
    x-data="{ open: false, scrolled: false }"
    class="sticky top-0 z-50"
    @keydown.escape.window="open = false"
    @resize.window="if (window.innerWidth >= 1200) open = false"
    @scroll.window.passive="scrolled = window.scrollY > 12"
>
    <div class="brand-rule h-1" aria-hidden="true"></div>

    <header
        class="border-b border-line/90 bg-white/95 backdrop-blur-xl transition-shadow duration-300"
        :class="scrolled ? 'shadow-[0_14px_40px_-30px_rgba(6,47,74,0.45)]' : ''"
    >
        <div class="container-site flex h-[4.75rem] items-center justify-between gap-4 xl:h-[5.25rem]">
            <x-site.brand class="max-w-[14rem] sm:max-w-none" />

            <nav class="hidden items-center gap-6 min-[1200px]:flex 2xl:gap-7" aria-label="Navigasi utama">
                <a
                    href="{{ route('home') }}"
                    class="nav-link"
                    @if (request()->routeIs('home')) aria-current="page" @endif
                >Beranda</a>

                <div
                    x-data="{ dropdown: false }"
                    class="relative"
                    @mouseenter="dropdown = true"
                    @mouseleave="dropdown = false"
                    @keydown.escape.stop="dropdown = false"
                >
                    <button
                        type="button"
                        @click="dropdown = !dropdown"
                        :aria-expanded="dropdown.toString()"
                        aria-haspopup="true"
                        class="nav-link"
                        @if ($isProfileActive) aria-current="page" @endif
                    >
                        <span>Profil</span>
                        <x-ui.icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="dropdown ? 'rotate-180' : ''" />
                    </button>

                    <div
                        x-cloak
                        x-show="dropdown"
                        x-transition:enter="transition duration-150 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition duration-100 ease-in"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        @click.outside="dropdown = false"
                        class="absolute left-0 top-full z-40 mt-2 w-64 rounded-2xl border border-line bg-white p-2 shadow-lift"
                    >
                        <a href="{{ route('profile.index') }}" class="flex flex-col rounded-xl px-3.5 py-2.5 text-sm transition hover:bg-brand-50">
                            <span class="font-bold text-brand-950">Profil Sekolah</span>
                            <span class="mt-0.5 text-xs text-ink/55">Identitas, sejarah, visi &amp; misi</span>
                        </a>
                        <a href="{{ route('profile.principal') }}" class="flex flex-col rounded-xl px-3.5 py-2.5 text-sm transition hover:bg-brand-50">
                            <span class="font-bold text-brand-950">Sambutan Kepala Sekolah</span>
                            <span class="mt-0.5 text-xs text-ink/55">{{ config('school.principal.name') }}</span>
                        </a>
                        <a href="{{ route('profile.accreditation') }}" class="flex flex-col rounded-xl px-3.5 py-2.5 text-sm transition hover:bg-brand-50">
                            <span class="font-bold text-brand-950">Akreditasi</span>
                            <span class="mt-0.5 text-xs text-ink/55">Terakreditasi A &middot; BAN-PDM 2024</span>
                        </a>
                    </div>
                </div>

                <a
                    href="{{ route('majors.index') }}"
                    class="nav-link"
                    @if ($isMajorsActive) aria-current="page" @endif
                >Konsentrasi Keahlian</a>

                <a
                    href="{{ route('facilities.index') }}"
                    class="nav-link"
                    @if ($isFacilitiesActive) aria-current="page" @endif
                >Fasilitas</a>

                <a
                    href="{{ route('news.index') }}"
                    class="nav-link"
                    @if ($isNewsActive) aria-current="page" @endif
                >Berita</a>

                <div
                    x-data="{ dropdown: false }"
                    class="relative"
                    @mouseenter="dropdown = true"
                    @mouseleave="dropdown = false"
                    @keydown.escape.stop="dropdown = false"
                >
                    <button
                        type="button"
                        @click="dropdown = !dropdown"
                        :aria-expanded="dropdown.toString()"
                        aria-haspopup="true"
                        class="nav-link"
                        @if ($isGalleryActive) aria-current="page" @endif
                    >
                        <span>Galeri</span>
                        <x-ui.icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="dropdown ? 'rotate-180' : ''" />
                    </button>

                    <div
                        x-cloak
                        x-show="dropdown"
                        x-transition:enter="transition duration-150 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition duration-100 ease-in"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        @click.outside="dropdown = false"
                        class="absolute left-0 top-full z-40 mt-2 w-56 rounded-2xl border border-line bg-white p-2 shadow-lift"
                    >
                        <a href="{{ route('gallery.photos') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold text-brand-950 transition hover:bg-brand-50">
                            <x-ui.icon name="image" class="h-4 w-4 text-brand-700" />
                            <span>Galeri Foto</span>
                        </a>
                        <a href="{{ route('gallery.videos') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-bold text-brand-950 transition hover:bg-brand-50">
                            <x-ui.icon name="video" class="h-4 w-4 text-brand-700" />
                            <span>Galeri Video</span>
                        </a>
                    </div>
                </div>

                <a
                    href="{{ route('contact.index') }}"
                    class="nav-link"
                    @if ($isContactActive) aria-current="page" @endif
                >Kontak</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2.5">
                <a
                    href="{{ route('spmb') }}"
                    @if ($isSpmbActive) aria-current="page" @endif
                    class="hidden items-center gap-2 rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-bold text-white transition duration-300 hover:bg-brand-900 sm:inline-flex"
                >
                    Info SPMB
                    <x-ui.icon name="arrow-right" class="h-4 w-4" />
                </a>

                <button
                    type="button"
                    @click="open = true"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-brand-900/15 bg-white text-brand-950 transition hover:border-brand-800 hover:bg-brand-50 active:scale-[0.97] min-[1200px]:hidden"
                >
                    <x-ui.icon name="menu" class="h-5 w-5" />
                </button>
            </div>
        </div>
    </header>

    <div
        id="mobile-menu"
        x-cloak
        x-show="open"
        x-trap.noscroll="open"
        x-transition:enter="transition duration-300 ease-brand"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-200 ease-brand"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        role="dialog"
        aria-modal="true"
        aria-labelledby="mobile-menu-title"
        class="fixed inset-0 z-[70] overflow-y-auto bg-brand-950 text-white min-[1200px]:hidden"
    >
        <div class="blueprint-grid pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="relative flex min-h-svh flex-col">
            <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-4">
                <x-site.brand theme="dark" loading="lazy" />

                <button
                    type="button"
                    @click="open = false"
                    aria-label="Tutup menu"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/20 text-white transition hover:bg-white/10 active:scale-[0.97]"
                >
                    <x-ui.icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <div class="container-site flex flex-1 flex-col py-8">
                <p id="mobile-menu-title" class="eyebrow text-white/45">Menu utama</p>

                <nav class="mt-4 divide-y divide-white/10" aria-label="Navigasi mobile">
                    <a href="{{ route('home') }}" @click="open = false" class="group flex items-baseline justify-between py-3.5">
                        <span class="text-2xl font-extrabold tracking-[-0.03em] transition group-hover:translate-x-1 group-hover:text-sun-300">Beranda</span>
                        <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">01</span>
                    </a>

                    <div class="py-3.5">
                        <div class="flex items-baseline justify-between">
                            <a href="{{ route('profile.index') }}" @click="open = false" class="text-2xl font-extrabold tracking-[-0.03em] transition hover:text-sun-300">Profil</a>
                            <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">02</span>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('profile.index') }}" @click="open = false" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-white/80 hover:border-sun-300 hover:text-sun-300">Profil Sekolah</a>
                            <a href="{{ route('profile.principal') }}" @click="open = false" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-white/80 hover:border-sun-300 hover:text-sun-300">Sambutan Kepala Sekolah</a>
                            <a href="{{ route('profile.accreditation') }}" @click="open = false" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-white/80 hover:border-sun-300 hover:text-sun-300">Akreditasi</a>
                        </div>
                    </div>

                    <a href="{{ route('majors.index') }}" @click="open = false" class="group flex items-baseline justify-between py-3.5">
                        <span class="text-2xl font-extrabold tracking-[-0.03em] transition group-hover:translate-x-1 group-hover:text-sun-300">Konsentrasi Keahlian</span>
                        <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">03</span>
                    </a>

                    <a href="{{ route('facilities.index') }}" @click="open = false" class="group flex items-baseline justify-between py-3.5">
                        <span class="text-2xl font-extrabold tracking-[-0.03em] transition group-hover:translate-x-1 group-hover:text-sun-300">Fasilitas</span>
                        <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">04</span>
                    </a>

                    <a href="{{ route('news.index') }}" @click="open = false" class="group flex items-baseline justify-between py-3.5">
                        <span class="text-2xl font-extrabold tracking-[-0.03em] transition group-hover:translate-x-1 group-hover:text-sun-300">Berita</span>
                        <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">05</span>
                    </a>

                    <div class="py-3.5">
                        <div class="flex items-baseline justify-between">
                            <span class="text-2xl font-extrabold tracking-[-0.03em]">Galeri</span>
                            <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">06</span>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a href="{{ route('gallery.photos') }}" @click="open = false" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-white/80 hover:border-sun-300 hover:text-sun-300">Galeri Foto</a>
                            <a href="{{ route('gallery.videos') }}" @click="open = false" class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-white/80 hover:border-sun-300 hover:text-sun-300">Galeri Video</a>
                        </div>
                    </div>

                    <a href="{{ route('contact.index') }}" @click="open = false" class="group flex items-baseline justify-between py-3.5">
                        <span class="text-2xl font-extrabold tracking-[-0.03em] transition group-hover:translate-x-1 group-hover:text-sun-300">Kontak</span>
                        <span class="text-[0.6rem] font-bold tracking-[0.2em] text-white/35">07</span>
                    </a>
                </nav>

                <div class="mt-8 rounded-2xl border border-white/10 bg-white/[0.045] p-5">
                    <p class="eyebrow text-sun-300">SPMB Jawa Barat</p>
                    <p class="mt-3 text-sm leading-relaxed text-white/65">
                        Informasi pendaftaran murid baru melalui portal resmi Pemerintah Provinsi Jawa Barat.
                    </p>
                    <x-ui.button
                        href="{{ route('spmb') }}"
                        @click="open = false"
                        variant="sun"
                        class="mt-5 w-full"
                    >
                        Halaman Info SPMB
                    </x-ui.button>
                </div>

                <div class="mt-auto space-y-4 pt-10">
                    <div class="space-y-3 text-sm text-white/65">
                        <a href="tel:{{ config('school.phone_href') }}" class="flex items-center gap-3 transition hover:text-white">
                            <x-ui.icon name="phone" class="h-4 w-4 shrink-0 text-sun-300" />
                            {{ config('school.phone') }}
                        </a>
                        <a href="mailto:{{ config('school.email') }}" class="flex items-start gap-3 break-all transition hover:text-white">
                            <x-ui.icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-sun-300" />
                            {{ config('school.email') }}
                        </a>
                    </div>

                    <div class="flex items-center gap-3">
                        @foreach (config('school.socials') as $social)
                            <a
                                href="{{ $social['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="{{ $social['label'] }} {{ config('school.name') }}"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 text-white/75 transition hover:border-sun-300 hover:text-sun-300"
                            >
                                <x-ui.icon :name="$social['icon']" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
