<footer class="relative overflow-hidden bg-brand-950 text-white">
    <div class="blueprint-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="brand-rule h-1"></div>

    <div class="container-site relative py-16 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-4">
                <x-site.brand theme="dark" loading="lazy" />

                <p class="eyebrow mt-7 text-sun-300">{{ config('school.tagline') }}</p>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-white/65">
                    {{ config('school.intro') }}
                </p>

                <div class="mt-8 flex items-center gap-3">
                    @foreach (config('school.socials') as $social)
                        <a
                            href="{{ $social['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social['label'] }} {{ config('school.name') }}"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/15 text-white/70 transition duration-300 hover:border-sun-300 hover:text-sun-300"
                        >
                            <x-ui.icon :name="$social['icon']" class="h-4 w-4" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/45">Profil</h2>
                <ul class="mt-5 space-y-3 text-sm font-medium text-white/75">
                    <li><a href="{{ route('profile.index') }}" class="transition hover:text-sun-300">Profil Sekolah</a></li>
                    <li><a href="{{ route('profile.principal') }}" class="transition hover:text-sun-300">Sambutan Kepala Sekolah</a></li>
                    <li><a href="{{ route('profile.accreditation') }}" class="transition hover:text-sun-300">Akreditasi</a></li>
                    <li><a href="{{ route('majors.index') }}" class="transition hover:text-sun-300">Konsentrasi Keahlian</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="transition hover:text-sun-300">Fasilitas</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/45">Publikasi &amp; Informasi</h2>
                <ul class="mt-5 space-y-3 text-sm font-medium text-white/75">
                    <li><a href="{{ route('news.index') }}" class="transition hover:text-sun-300">Berita &amp; Prestasi</a></li>
                    <li><a href="{{ route('gallery.photos') }}" class="transition hover:text-sun-300">Galeri Foto</a></li>
                    <li><a href="{{ route('gallery.videos') }}" class="transition hover:text-sun-300">Galeri Video</a></li>
                    <li><a href="{{ route('spmb') }}" class="transition hover:text-sun-300">Info SPMB</a></li>
                    <li><a href="{{ route('contact.index') }}" class="transition hover:text-sun-300">Kontak Kami</a></li>
                    <li>
                        <a
                            href="{{ config('school.links.sija') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 transition hover:text-sun-300"
                        >
                            Portal SIJA
                            <x-ui.icon name="arrow-up-right" class="h-3.5 w-3.5" />
                        </a>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-[0.65rem] font-bold uppercase tracking-[0.2em] text-white/45">Kunjungi</h2>
                <address class="mt-5 space-y-4 text-sm not-italic leading-relaxed text-white/75">
                    <p class="flex items-start gap-3">
                        <x-ui.icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-sun-300" />
                        <span>{{ config('school.address') }}</span>
                    </p>
                    <p class="flex items-center gap-3">
                        <x-ui.icon name="phone" class="h-4 w-4 shrink-0 text-sun-300" />
                        <a href="tel:{{ config('school.phone_href') }}" class="transition hover:text-sun-300">
                            {{ config('school.phone') }}
                        </a>
                    </p>
                    <p class="flex items-start gap-3">
                        <x-ui.icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-sun-300" />
                        <a href="mailto:{{ config('school.email') }}" class="break-all transition hover:text-sun-300">
                            {{ config('school.email') }}
                        </a>
                    </p>
                </address>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-7 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ config('school.name') }}. Hak cipta dilindungi.</p>
            <p class="flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-sun-400" aria-hidden="true"></span>
                NPSN {{ config('school.npsn') }} &middot; Terakreditasi {{ config('school.accreditation.grade') }}
            </p>
        </div>
    </div>
</footer>
