<x-layouts.public title="Halaman Tidak Ditemukan" description="Halaman yang Anda cari tidak tersedia atau telah dipindahkan." :noindex="true">
    <section class="relative overflow-hidden bg-mist py-20 lg:py-28">
        <div class="blueprint-grid-light pointer-events-none absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="container-site relative">
            <div class="mx-auto max-w-2xl rounded-3xl border border-line bg-white p-8 text-center shadow-soft sm:p-12">
                <p class="eyebrow justify-center text-brand-700">Kesalahan 404</p>
                <h1 class="mt-4 text-[clamp(2.5rem,5vw,4rem)] font-extrabold tracking-[-0.045em] text-brand-950">
                    Halaman tidak ditemukan
                </h1>
                <p class="mt-4 text-base leading-relaxed text-ink/65">
                    Maaf, halaman yang Anda tuju tidak tersedia atau alamat URL sudah berubah. Silakan kembali ke beranda atau telusuri informasi resmi sekolah melalui tautan di bawah ini.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <x-ui.button href="{{ route('home') }}" variant="primary">
                        Kembali ke Beranda
                    </x-ui.button>
                    <x-ui.button href="{{ route('news.index') }}" variant="outline">
                        Lihat Berita Sekolah
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
