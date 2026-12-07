@props([
    'title' => 'Belum ada data tersedia',
    'description' => 'Silakan coba filter lain atau kembali ke halaman utama.',
    'actionUrl' => null,
    'actionLabel' => 'Kembali',
])

<div class="rounded-2xl border border-line bg-white px-6 py-12 text-center shadow-soft">
    <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
        <x-ui.icon name="info" class="h-6 w-6" />
    </div>
    <h2 class="mt-4 text-xl font-extrabold text-brand-950">{{ $title }}</h2>
    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink/65">{{ $description }}</p>
    @if ($actionUrl)
        <x-ui.button :href="$actionUrl" variant="outline" class="mt-6">
            {{ $actionLabel }}
        </x-ui.button>
    @endif
</div>
