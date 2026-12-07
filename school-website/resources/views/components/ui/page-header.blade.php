@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<section class="relative isolate overflow-hidden bg-brand-950 text-white">
    <div class="blueprint-grid pointer-events-none absolute inset-0 opacity-35" aria-hidden="true"></div>
    <div class="absolute -right-24 -top-28 h-[24rem] w-[24rem] rounded-full border border-brand-400/20" aria-hidden="true"></div>

    <div class="container-site relative py-12 sm:py-16 lg:py-20">
        @if (! empty($breadcrumbs))
            <x-ui.breadcrumb :items="$breadcrumbs" theme="dark" class="mb-6" />
        @endif

        @if ($eyebrow)
            <p class="eyebrow text-sun-300">
                <span class="h-px w-8 bg-sun-400" aria-hidden="true"></span>
                {{ $eyebrow }}
            </p>
        @endif

        <h1 class="mt-4 max-w-4xl text-[clamp(2.25rem,4.6vw,3.85rem)] font-extrabold leading-[1.04] tracking-[-0.045em]">
            {{ $title }}
        </h1>

        @if ($description)
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/75 sm:text-lg">
                {{ $description }}
            </p>
        @endif

        @if (isset($actions))
            <div class="mt-8 flex flex-wrap items-center gap-3">
                {{ $actions }}
            </div>
        @endif
    </div>

    <div class="brand-rule h-1"></div>
</section>
