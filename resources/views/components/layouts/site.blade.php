@props([
    'title' => null,
    'description' => null,
    'ogImage' => null,
    'schema' => [],
    'noindex' => false,
])
@php
    $siteName = setting('site.name', 'Impresia');
    $fullTitle = $title ? $title.' | '.$siteName : setting('seo.default_title', $siteName);
    $desc = $description ?: setting('seo.default_description');
    $og = $ogImage ?: app(\App\Support\SettingsRepository::class)->media('seo.og_image')?->urlFor(1600);
    $favicon = app(\App\Support\SettingsRepository::class)->media('site.favicon')?->url();
    $org = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => setting('site.legal_name', $siteName),
        'alternateName' => $siteName,
        'url' => url('/'),
        'logo' => app(\App\Support\SettingsRepository::class)->logoUrl(),
        'email' => setting('contact.email'),
        'telephone' => setting('contact.phone'),
        'address' => setting('contact.address') ? ['@type' => 'PostalAddress', 'streetAddress' => setting('contact.address'), 'addressRegion' => 'D.I. Yogyakarta', 'addressCountry' => 'ID'] : null,
        'sameAs' => array_values(array_column(\App\Support\Links::socials(), 'url')) ?: null,
    ]);
    $ga = setting('analytics.ga_id');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    @if ($desc)<meta name="description" content="{{ $desc }}">@endif
    <link rel="canonical" href="{{ url()->current() }}">
    @if ($noindex)<meta name="robots" content="noindex">@endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    @if ($desc)<meta property="og:description" content="{{ $desc }}">@endif
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    @if ($og)<meta property="og:image" content="{{ $og }}"><meta name="twitter:card" content="summary_large_image">@endif
    <meta name="theme-color" content="#003399">
    @if ($favicon)
        <link rel="icon" href="{{ $favicon }}">
    @else
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    @endif
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    {{-- Konten [data-reveal] hanya disembunyikan bila JS aktif; bila app.js gagal dimuat dalam 3 dtk, semuanya ditampilkan. --}}
    <script>document.documentElement.classList.add('js');window.__revealFallback=setTimeout(function(){document.documentElement.classList.add('no-reveal')},3000)</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @foreach ($schema as $item)
        <script type="application/ld+json">{!! json_encode($item, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
    @if ($ga && preg_match('/^G-[A-Z0-9]+$/', $ga))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ $ga }}');</script>
    @endif
    {{ $head ?? '' }}
</head>
<body class="min-h-dvh" x-data="player" @open-player.window="open($event.detail)">
    <a href="#konten" class="sr-only z-50 rounded-full bg-white px-5 font-semibold text-brand-blue focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:inline-flex focus:min-h-11 focus:items-center">
        {{ __('Lewati ke konten') }}
    </a>

    {{ $slot }}

    <x-site-footer />
    <x-whatsapp-float />

    {{-- Pemutar video bersama (showreel, galeri). <dialog> bawaan: Escape menutup, fokus terkunci di dalam. --}}
    <dialog x-ref="dialog" @close="onClose()" @click.self="close()" aria-label="{{ __('Pemutar video') }}"
        class="m-auto w-[min(100vw-2rem,72rem)] overflow-visible bg-transparent p-0 backdrop:bg-ink/85">
        <div class="on-dark relative">
            <button type="button" @click="close()" class="absolute -top-14 right-0 inline-flex min-h-11 items-center gap-2 rounded-full bg-white px-4 font-semibold text-ink hover:bg-surface">
                <x-glyph name="close" class="size-5" /> {{ __('Tutup') }}
            </button>
            <p class="sr-only" x-text="title"></p>
            <div class="overflow-hidden rounded-card bg-ink" style="aspect-ratio: 16 / 9">
                <template x-if="kind === 'embed'">
                    <iframe class="size-full" :src="src + (src.includes('?') ? '&' : '?') + 'autoplay=1'" :title="title"
                        allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                </template>
                <template x-if="kind === 'video'">
                    <video class="size-full" :src="src" controls autoplay playsinline></video>
                </template>
                <template x-if="kind === 'image'">
                    <img class="size-full object-contain" :src="src" :alt="title">
                </template>
            </div>
        </div>
    </dialog>
</body>
</html>
