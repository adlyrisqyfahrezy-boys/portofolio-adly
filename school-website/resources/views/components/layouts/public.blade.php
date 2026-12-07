@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'imageAlt' => null,
    'type' => 'website',
    'publishedTime' => null,
    'canonical' => null,
    'noindex' => false,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">

    <x-seo
        :title="$title"
        :description="$description"
        :image="$image"
        :image-alt="$imageAlt"
        :type="$type"
        :published-time="$publishedTime"
        :canonical="$canonical"
        :noindex="$noindex"
    />

    <link rel="icon" href="{{ asset(config('school.logo_small')) }}" type="image/png">
    <link rel="preload" as="image" href="{{ asset(config('school.logo_small')) }}" type="image/png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-svh bg-mist font-sans text-ink antialiased">
    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    <x-site.header />

    <main id="main" tabindex="-1" class="outline-none">
        {{ $slot }}
    </main>

    <x-site.footer />

    @stack('scripts')
</body>
</html>
