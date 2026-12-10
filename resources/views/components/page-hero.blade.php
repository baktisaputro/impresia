@props(['section' => null, 'fallbackTitle' => '', 'compact' => false])
{{-- Hero halaman dalam: kartu biru membulat berisi navbar; latar foto/video opsional dengan lapisan gelap agar teks terbaca. --}}
@php
    /** @var \App\Models\Section|null $section */
    $media = $section?->media;
@endphp
<section class="px-2 pt-2 sm:px-3 sm:pt-3">
    <div class="on-dark relative isolate overflow-hidden rounded-card bg-brand-blue-dark text-white">
        @if ($media && $media->previewUrl())
            <x-media :media="$media" mode="background" :priority="true" class="absolute inset-0 -z-10 size-full" />
            <div class="absolute inset-0 -z-10 bg-ink/65" aria-hidden="true"></div>
        @endif
        <x-site-header />
        <div id="konten" class="container-site pt-14 pb-14 sm:pt-20 {{ $compact ? 'sm:pb-16' : 'sm:pb-24' }}">
            {{ $before ?? '' }}
            <h1 class="max-w-4xl font-display text-[clamp(2.4rem,6vw,4.75rem)] leading-[1.02] font-semibold tracking-tight">{!! \App\Support\Links::accent($section?->title ?: $fallbackTitle) !!}</h1>
            @if ($section?->subtitle)
                <p class="mt-5 max-w-2xl text-lg text-on-blue sm:text-xl">{{ $section->subtitle }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</section>
