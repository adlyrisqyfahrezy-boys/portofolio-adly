<x-layouts.public
    title="Informasi SPMB"
    description="Informasi resmi Seleksi Penerimaan Murid Baru (SPMB) SMKN 9 Kota Bekasi melalui portal resmi Pemerintah Provinsi Jawa Barat."
>
    <x-ui.page-header
        eyebrow="Informasi Penerimaan Murid Baru"
        title="SPMB SMKN 9 Kota Bekasi"
        description="Pendaftaran Seleksi Penerimaan Murid Baru (SPMB) dilaksanakan melalui portal resmi Pemerintah Provinsi Jawa Barat, bukan melalui website sekolah."
        :breadcrumbs="[['label' => 'Info SPMB']]"
    >
        <x-slot:actions>
            <x-ui.button
                href="{{ config('school.links.spmb') }}"
                variant="sun"
                icon="arrow-up-right"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka Portal SPMB Jawa Barat
            </x-ui.button>
            <x-ui.button
                href="{{ config('school.links.spmb_steps') }}"
                variant="outline-light"
                icon="arrow-up-right"
                target="_blank"
                rel="noopener noreferrer"
            >
                Lihat Tahapan SPMB
            </x-ui.button>
        </x-slot:actions>
    </x-ui.page-header>

    <section class="bg-mist py-16 lg:py-20">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-7">
                <div class="rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-10">
                    <p class="eyebrow text-brand-700">Ketentuan Pendaftaran</p>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-[-0.03em] text-brand-950 sm:text-3xl">
                        Pendaftaran Resmi Melalui Portal Provinsi Jawa Barat
                    </h2>

                    <div class="mt-5 space-y-4 text-base leading-[1.85] text-ink/75">
                        <p>
                            Halaman ini bersifat informatif. <strong>{{ config('school.name') }} tidak menerima pendaftaran atau pengisian formulir pendaftaran melalui website sekolah.</strong>
                        </p>
                        <p>
                            Calon peserta didik baru dan orang tua/wali dapat memantau persyaratan, jadwal, jalur pendaftaran, serta melakukan pendaftaran secara daring melalui portal resmi SPMB Dinas Pendidikan Provinsi Jawa Barat.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-ui.button
                            href="{{ config('school.links.spmb') }}"
                            variant="primary"
                            icon="arrow-up-right"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Portal SPMB Jawa Barat
                        </x-ui.button>
                        <x-ui.button
                            href="{{ config('school.links.spmb_steps') }}"
                            variant="outline"
                            icon="arrow-up-right"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Tahapan SPMB
                        </x-ui.button>
                    </div>
                </div>

                @if ($announcement)
                    <div class="rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-8">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-ui.badge variant="brand">Pengumuman Sekolah</x-ui.badge>
                            <span class="text-xs font-medium text-ink/60">
                                Diterbitkan {{ $announcement->published_at?->translatedFormat('d F Y') }}
                            </span>
                        </div>

                        <h2 class="mt-4 text-xl font-extrabold text-brand-950 sm:text-2xl">
                            {{ $announcement->title }}
                        </h2>

                        @if ($announcement->summary)
                            <p class="mt-3 text-sm leading-relaxed text-ink/70 sm:text-base">
                                {{ $announcement->summary }}
                            </p>
                        @endif

                        <x-ui.button href="{{ route('news.show', $announcement) }}" variant="outline" class="mt-6">
                            Baca Pengumuman Lengkap
                        </x-ui.button>
                    </div>
                @endif
            </div>

            <aside class="space-y-6 lg:col-span-5">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <p class="eyebrow text-brand-700">Pilihan Program</p>
                    <h2 class="mt-2 text-xl font-extrabold text-brand-950">Konsentrasi Keahlian</h2>
                    <p class="mt-2 text-sm text-ink/65">
                        Kenali tiga konsentrasi keahlian yang tersedia di {{ config('school.name') }} sebelum memilih jurusan pada portal SPMB.
                    </p>

                    <div class="mt-5 space-y-3">
                        @foreach ($majors as $major)
                            <a href="{{ route('majors.show', $major) }}" class="group block rounded-xl border border-line bg-mist p-4 transition hover:border-brand-300 hover:bg-brand-50/50">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-xs font-extrabold uppercase tracking-[0.14em] text-brand-800">{{ $major->short_name }} &middot; {{ $major->study_duration }}</span>
                                    <x-ui.icon name="arrow-right" class="h-4 w-4 text-brand-800 transition-transform group-hover:translate-x-0.5" />
                                </div>
                                <p class="mt-1 text-base font-extrabold text-brand-950">{{ $major->name }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl bg-brand-950 p-6 text-white shadow-soft sm:p-8">
                    <p class="eyebrow text-sun-300">Layanan Informasi Sekolah</p>
                    <p class="mt-3 text-sm leading-relaxed text-white/75">
                        Memiliki pertanyaan seputar lingkungan sekolah atau konsentrasi keahlian? Hubungi kami pada jam layanan resmi sekolah.
                    </p>
                    <div class="mt-5 space-y-2 text-sm text-white/85">
                        <p>Telepon: <a href="tel:{{ config('school.phone_href') }}" class="font-bold underline decoration-sun-300 underline-offset-2">{{ config('school.phone') }}</a></p>
                        <p>Email: <a href="mailto:{{ config('school.email') }}" class="font-bold underline decoration-sun-300 underline-offset-2">{{ config('school.email') }}</a></p>
                    </div>
                    <x-ui.button href="{{ route('contact.index') }}" variant="sun" class="mt-6 w-full">
                        Halaman Kontak Sekolah
                    </x-ui.button>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
