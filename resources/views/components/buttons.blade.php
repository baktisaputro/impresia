@props(['buttons' => [], 'dark' => false, 'arrowFirst' => true])
{{-- Tombol dari admin. Tombol pertama = utama (dengan panah, satu-satunya panah di section); berikutnya garis. --}}
@php $list = collect($buttons)->map(fn ($b) => [...$b, 'href' => \App\Support\Links::resolve($b['url'] ?? null)])->filter(fn ($b) => $b['href'])->values(); @endphp
@if ($list->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3']) }}>
        @foreach ($list as $i => $b)
            @php
                $external = \App\Support\Links::isExternal($b['href']);
                $wa = str_starts_with($b['href'], 'https://wa.me/');
                $class = $i === 0 ? ($wa ? 'btn-accent' : ($dark ? 'btn-light' : 'btn-primary')) : 'btn-outline';
            @endphp
            <a href="{{ $b['href'] }}" class="{{ $class }} {{ $i === 0 && $arrowFirst && ! $wa ? 'pr-2' : '' }}" @if ($external) target="_blank" rel="noopener" @endif>
                @if ($wa)<x-glyph name="whatsapp" class="size-5" />@endif
                {{ $b['label'] }}
                @if ($i === 0 && $arrowFirst && ! $wa)
                    <span class="flex size-8 items-center justify-center rounded-full {{ $dark ? 'bg-brand-blue text-white' : 'bg-white text-brand-blue' }}"><x-glyph name="arrow-right" class="size-4" /></span>
                @endif
            </a>
        @endforeach
    </div>
@endif
