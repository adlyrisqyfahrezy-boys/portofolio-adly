<x-layouts.public
    title="Kontak Sekolah"
    description="Alamat, nomor telepon, email resmi, jam layanan, peta lokasi, dan formulir pesan untuk menghubungi SMKN 9 Kota Bekasi."
>
    <x-ui.page-header
        eyebrow="Hubungi Kami"
        title="Kontak &amp; Lokasi Sekolah"
        description="Sampaikan pertanyaan, informasi kunjungan, atau kebutuhan komunikasi resmi sekolah melalui kanal kontak di bawah ini."
        :breadcrumbs="[['label' => 'Kontak']]"
    >
        <x-slot:actions>
            <x-ui.button
                href="{{ config('school.map.link') }}"
                variant="sun"
                icon="arrow-up-right"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka di Google Maps
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="bg-mist py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            {{-- Contact Info + Map --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <p class="eyebrow text-brand-700">Informasi Resmi</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-brand-950">{{ config('school.name') }}</h2>

                    <dl class="mt-6 divide-y divide-line">
                        <div class="flex gap-4 pb-5">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                <x-ui.icon name="map-pin" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <dt class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink/50">Alamat</dt>
                                <dd class="mt-1 text-sm leading-relaxed text-ink/80">{{ config('school.address') }}</dd>
                            </div>
                        </div>

                        <div class="flex gap-4 py-5">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                <x-ui.icon name="phone" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <dt class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink/50">Telepon</dt>
                                <dd class="mt-1 text-sm font-semibold text-brand-950">
                                    <a href="tel:{{ config('school.phone_href') }}" class="hover:text-brand-800">{{ config('school.phone') }}</a>
                                </dd>
                            </div>
                        </div>

                        <div class="flex gap-4 py-5">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                <x-ui.icon name="mail" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="min-w-0">
                                <dt class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink/50">Email</dt>
                                <dd class="mt-1 break-all text-sm font-semibold text-brand-950">
                                    <a href="mailto:{{ config('school.email') }}" class="hover:text-brand-800">{{ config('school.email') }}</a>
                                </dd>
                            </div>
                        </div>

                        <div class="flex gap-4 py-5">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                <x-ui.icon name="clock" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="flex-1">
                                <dt class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink/50">Jam Layanan</dt>
                                <dd class="mt-2 space-y-1.5 text-xs text-ink/75">
                                    @foreach (config('school.hours') as $hours)
                                        <p class="flex justify-between gap-4">
                                            <span>{{ $hours['days'] }}</span>
                                            <span class="font-bold text-brand-950">{{ $hours['time'] }}</span>
                                        </p>
                                    @endforeach
                                </dd>
                            </div>
                        </div>

                        <div class="pt-5">
                            <dt class="text-[0.65rem] font-bold uppercase tracking-[0.16em] text-ink/50">Media Sosial Resmi</dt>
                            <dd class="mt-3 flex flex-wrap gap-2.5">
                                @foreach (config('school.socials') as $social)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 rounded-xl border border-line bg-mist px-3.5 py-2 text-xs font-bold text-brand-950 transition hover:border-brand-300 hover:bg-brand-50"
                                    >
                                        <x-ui.icon :name="$social['icon']" class="h-4 w-4 text-brand-800" />
                                        {{ $social['label'] }}
                                    </a>
                                @endforeach
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="overflow-hidden rounded-2xl border border-line bg-white shadow-soft">
                    <iframe
                        src="{{ config('school.map.embed') }}"
                        title="Peta lokasi SMKN 9 Kota Bekasi di Jakamulya, Bekasi Selatan"
                        class="h-[300px] w-full"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-7">
                <div class="rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-10">
                    <p class="eyebrow text-brand-700">Formulir Layanan</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-brand-950 sm:text-3xl">Kirim Pesan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink/65">
                        Isi formulir berikut dengan lengkap. Pesan Anda akan tersimpan dan diteruskan kepada admin sekolah untuk ditindaklanjuti.
                    </p>

                    @if (session('contact_success'))
                        <div role="status" class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-900">
                            <x-ui.icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" />
                            <span>{{ session('contact_success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="mt-7 space-y-5" novalidate>
                        @csrf

                        {{-- Anti-spam honeypot --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="contact-website">Website</label>
                            <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="block text-sm font-bold text-brand-950">
                                    Nama Lengkap <span class="text-red-600" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="contact-name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    autocomplete="name"
                                    class="mt-2 w-full rounded-xl border border-line bg-mist px-4 py-3 text-sm text-brand-950 transition focus:border-brand-700 focus:bg-white focus:outline-none"
                                >
                                @error('name')
                                    <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-email" class="block text-sm font-bold text-brand-950">
                                    Alamat Email <span class="text-red-600" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="contact-email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    class="mt-2 w-full rounded-xl border border-line bg-mist px-4 py-3 text-sm text-brand-950 transition focus:border-brand-700 focus:bg-white focus:outline-none"
                                >
                                @error('email')
                                    <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-phone" class="block text-sm font-bold text-brand-950">
                                    No. Telepon / WhatsApp
                                </label>
                                <input
                                    type="tel"
                                    id="contact-phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel"
                                    class="mt-2 w-full rounded-xl border border-line bg-mist px-4 py-3 text-sm text-brand-950 transition focus:border-brand-700 focus:bg-white focus:outline-none"
                                >
                                @error('phone')
                                    <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact-subject" class="block text-sm font-bold text-brand-950">
                                    Subjek
                                </label>
                                <input
                                    type="text"
                                    id="contact-subject"
                                    name="subject"
                                    value="{{ old('subject') }}"
                                    class="mt-2 w-full rounded-xl border border-line bg-mist px-4 py-3 text-sm text-brand-950 transition focus:border-brand-700 focus:bg-white focus:outline-none"
                                >
                                @error('subject')
                                    <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="block text-sm font-bold text-brand-950">
                                Pesan <span class="text-red-600" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                class="mt-2 w-full rounded-xl border border-line bg-mist px-4 py-3 text-sm text-brand-950 transition focus:border-brand-700 focus:bg-white focus:outline-none"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1.5 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <p class="text-xs leading-relaxed text-ink/55">
                            Dengan mengirim formulir ini, data Anda disimpan untuk keperluan tindak lanjut layanan informasi sekolah.
                        </p>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-brand-800 px-6 py-3.5 text-sm font-bold text-white shadow-soft transition hover:bg-brand-900"
                        >
                            <span>Kirim Pesan</span>
                            <x-ui.icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
