@props([
    'media' => null,
    'mode' => 'image', // image | inline | background
    'sizes' => '100vw',
    'priority' => false,
    'alt' => null,
    'width' => 800,
])
{{--
    Satu komponen untuk semua slot media (gambar, video unggahan, embed YouTube/Vimeo).
    - image: gambar/poster saja (srcset WebP, lebar & tinggi tetap agar tidak bergeser).
    - inline: video bisa diputar di tempat; embed baru dimuat saat tombol putar ditekan (hemat data, privasi).
    - background: video latar hero, src dipasang oleh JS setelah halaman termuat, hanya di layar >= 768 px.
--}}
@php
    /** @var \App\Models\Media|null $media */
    $w = $media?->width ?: ($media?->poster?->width ?: 1600);
    $h = $media?->height ?: ($media?->poster?->height ?: 900);
    $altText = $alt ?? ($media?->alt ?: ($media?->title ?: ''));
    $preview = $media?->previewUrl($width);
    $previewSrcset = $media?->isImage() ? $media->srcset() : ($media?->poster?->srcset() ?? '');
@endphp

@if ($media)
    @if ($mode === 'background' && $media->isVideo())
        @if ($preview)
            <img src="{{ $preview }}" @if ($previewSrcset) srcset="{{ $previewSrcset }}" sizes="{{ $sizes }}" @endif width="{{ $w }}" height="{{ $h }}"
                alt="" @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async" {{ $attributes->merge(['class' => 'object-cover']) }}>
        @endif
        <video data-hero-video data-src="{{ $media->url() }}" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"
            width="{{ $w }}" height="{{ $h }}" {{ $attributes->merge(['class' => 'object-cover']) }} style="opacity:0;transition:opacity .6s"></video>
    @elseif ($mode === 'inline' && $media->isVideo())
        <video controls preload="none" playsinline width="{{ $w }}" height="{{ $h }}" @if ($preview) poster="{{ $preview }}" @endif
            {{ $attributes->merge(['class' => 'h-auto w-full bg-ink object-cover']) }} style="aspect-ratio: {{ $media->aspectRatio() }}">
            <source src="{{ $media->url() }}" type="{{ $media->mime }}">
            {{ __('Browser Anda tidak dapat memutar video ini.') }} <a href="{{ $media->url() }}">{{ __('Unduh video') }}</a>
        </video>
    @elseif ($mode === 'inline' && $media->isEmbed())
        <div x-data="{ on: false }" {{ $attributes->merge(['class' => 'relative overflow-hidden bg-ink']) }} style="aspect-ratio: 16 / 9">
            <template x-if="on">
                <iframe class="absolute inset-0 size-full" src="{{ $media->embed_url }}{{ str_contains($media->embed_url, '?') ? '&' : '?' }}autoplay=1"
                    title="{{ $media->title ?: __('Video') }}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen loading="lazy"></iframe>
            </template>
            <button type="button" x-show="!on" @click="on = true" class="group absolute inset-0 flex size-full items-center justify-center">
                @if ($preview)
                    <img src="{{ $preview }}" alt="" width="{{ $w }}" height="{{ $h }}" loading="lazy" decoding="async" class="absolute inset-0 size-full object-cover opacity-90">
                @endif
                <span class="relative flex size-18 items-center justify-center rounded-full bg-white text-brand-blue shadow-lg transition-transform group-hover:scale-105 group-active:scale-95">
                    <x-glyph name="play" class="size-8 translate-x-0.5" />
                </span>
                <span class="sr-only">{{ __('Putar video') }}: {{ $media->title ?: $altText }}</span>
            </button>
        </div>
    @elseif ($preview)
        <img src="{{ $preview }}" @if ($previewSrcset && ! $media->isSvg()) srcset="{{ $previewSrcset }}" sizes="{{ $sizes }}" @endif
            width="{{ $w }}" height="{{ $h }}" alt="{{ $altText }}" @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async"
            {{ $attributes->merge(['class' => 'object-cover']) }}>
    @endif
@endif
