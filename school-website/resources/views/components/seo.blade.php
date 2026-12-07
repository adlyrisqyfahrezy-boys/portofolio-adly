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

@php
    $siteName = config('school.name');
    $pageTitle = $title ? $title.' — '.$siteName : $siteName.' — '.config('school.tagline');
    $metaDescription = $description ?? config('school.description');
    $canonicalUrl = $canonical ?? url()->current();
    $socialImage = $image ?? config('school.hero.image');
    $socialImageAlt = $imageAlt ?? config('school.hero.alt');
    $resolvedImage = \App\Support\MediaUrl::resolve($socialImage);
    $hasSocialImage = filled($resolvedImage);
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">
@if ($noindex)
    <meta name="robots" content="noindex, nofollow">
@endif

<meta property="og:type" content="{{ $type }}">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
@if ($publishedTime)
    <meta property="article:published_time" content="{{ $publishedTime }}">
@endif
@if ($hasSocialImage)
    <meta property="og:image" content="{{ $resolvedImage }}">
    <meta property="og:image:alt" content="{{ $socialImageAlt }}">
@endif

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if ($hasSocialImage)
    <meta name="twitter:image" content="{{ $resolvedImage }}">
@endif

<meta name="theme-color" content="#005A8C">
