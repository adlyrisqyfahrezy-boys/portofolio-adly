@php
    $statsSource = config('school.stats_source');
@endphp

<x-layouts.public
    title="Akreditasi Sekolah"
    description="Status akreditasi A SMKN 9 Kota Bekasi berdasarkan Keputusan Ketua BAN-PDM Nomor {{ $accreditation['decree'] }}."
>
    <x-ui.page-header
        eyebrow="Penjaminan Mutu"
        title="Akreditasi Sekolah"
        description="Status akreditasi dan dokumen resmi pengakuan mutu pendidikan SMKN 9 Kota Bekasi oleh {{ $accreditation['body'] }}."
        :breadcrumbs="[
            ['label' => 'Profil', 'url' => route('profile.index')],
            ['label' => 'Akreditasi'],
        ]"
    >
        @if ($hasCertificatePdf)
            <x-slot:actions>
                <x-ui.button
                    href="{{ asset($accreditation['certificate_pdf']) }}"
                    variant="sun"
                    icon="download"
                    download="{{ $accreditation['certificate_filename'] }}"
                >
                    Unduh Sertifikat PDF
                </x-ui.button>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    <section class="bg-mist py-16 lg:py-24">
        <div class="container-site grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-[1.75rem] border border-line bg-brand-950 p-8 text-white shadow-lift">
                    <p class="eyebrow text-sun-300">Predikat Terkini</p>
                    <div class="mt-6 flex items-baseline gap-4">
                        <span class="text-7xl font-extrabold leading-none tracking-[-0.06em] text-sun-300">
                            {{ $accreditation['grade'] }}
                        </span>
                        <div>
                            <p class="text-xl font-extrabold">{{ $accreditation['label'] }}</p>
                            <p class="mt-1 text-sm text-white/70">{{ $accreditation['body'] }} &middot; Tahun {{ $accreditation['year'] }}</p>
                        </div>
                    </div>

                    <dl class="mt-8 space-y-4 border-t border-white/15 pt-6 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/55">Lembaga Penerbit</dt>
                            <dd class="font-bold">{{ $accreditation['body'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/55">Nomor SK</dt>
                            <dd class="font-bold">{{ $accreditation['decree'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/55">Nomor Sertifikat</dt>
                            <dd class="font-bold">{{ $accreditation['certificate_number'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/55">Ditetapkan</dt>
                            <dd class="font-bold">{{ $accreditation['issued_date'] }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-white/55">Berlaku Sampai</dt>
                            <dd class="font-bold text-sun-300">{{ $accreditation['valid_until'] }}</dd>
                        </div>
                    </dl>

                    @if ($hasCertificatePdf)
                        <x-ui.button
                            href="{{ asset($accreditation['certificate_pdf']) }}"
                            variant="sun"
                            icon="download"
                            class="mt-8 w-full"
                            download="{{ $accreditation['certificate_filename'] }}"
                        >
                            Unduh Sertifikat Akreditasi (PDF)
                        </x-ui.button>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-[1.75rem] border border-line bg-white p-6 shadow-soft sm:p-10">
                    <p class="eyebrow text-brand-700">Keterangan Resmi</p>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-[-0.03em] text-brand-950 sm:text-3xl">
                        Pengakuan Mutu Penyelenggaraan Pendidikan
                    </h2>

                    <div class="mt-6 space-y-4 text-base leading-[1.85] text-ink/75">
                        <p>
                            Sertifikat akreditasi ini merupakan dokumen resmi yang diterbitkan oleh {{ $accreditation['body_full'] }} sebagai bentuk pengakuan terhadap mutu penyelenggaraan pendidikan pada satuan pendidikan. Sertifikat ini menyatakan bahwa {{ config('school.name') }} dengan NPSN {{ config('school.npsn') }} telah memperoleh peringkat akreditasi <strong>{{ $accreditation['grade'] }}</strong>.
                        </p>
                        <p>
                            Penerbitan sertifikat didasarkan pada Keputusan Ketua BAN-PDM Nomor <strong>{{ $accreditation['decree'] }}</strong>, yang menegaskan hasil penilaian akreditasi berdasarkan analisis data sekunder atas kinerja satuan pendidikan.
                        </p>
                        <p>
                            Sertifikat bernomor <strong>{{ $accreditation['certificate_number'] }}</strong> ini berlaku sampai dengan <strong>{{ $accreditation['valid_until'] }}</strong>, ditetapkan di Jakarta pada {{ $accreditation['issued_date'] }} serta ditandatangani secara elektronik oleh Ketua BAN-PDM, {{ $accreditation['signed_by'] }}.
                        </p>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3 border-t border-line pt-6">
                        <x-ui.button
                            href="{{ $statsSource['url'] }}"
                            variant="outline"
                            icon="arrow-up-right"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Sumber Data Kemendikdasmen
                        </x-ui.button>
                        <x-ui.button href="{{ route('profile.index') }}" variant="ghost" icon="arrow-left">
                            Kembali ke Profil Sekolah
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
