{{-- Tentang singkat: item ber-media = foto bertumpuk (kiri), item tanpa media = 4 kartu keunggulan setara
     (empat klaim berbobot sama, jadi kartu sama ukuran disengaja). --}}
@php
    $photos = $section->items->filter(fn ($i) => $i->media)->take(3);
    $points = $section->items->reject(fn ($i) => $i->media);
    $clientCount = \App\Models\Client::query()->visible()->count();
@endphp
<section class="container-site py-20 sm:py-28" aria-labelledby="about-title">
    <div class="grid gap-12 {{ $photos->isNotEmpty() ? 'lg:grid-cols-[0.9fr_1.1fr]' : '' }} lg:gap-16">
        @if ($photos->isNotEmpty())
            <div class="grid gap-3" data-reveal>
                @foreach ($photos as $item)
                    <div class="media-zoom overflow-hidden rounded-card" style="aspect-ratio: 16 / 7">
                        <x-media :media="$item->media" sizes="(min-width: 1024px) 520px, 100vw" class="size-full" />
                    </div>
                @endforeach
            </div>
        @endif

        <div class="{{ $photos->isEmpty() ? 'grid gap-12 lg:grid-cols-[1.1fr_1fr] lg:items-start' : '' }}">
            <div data-reveal>
                <x-section-label>{{ __('Tentang :name', ['name' => setting('site.name', 'Impresia')]) }}</x-section-label>
                <h2 id="about-title" class="mt-4 font-display text-[clamp(2rem,4vw,3.25rem)] leading-[1.08] font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
                @if ($section->body)
                    <div class="prose-impresia mt-5 text-lg text-muted">{!! $section->body !!}</div>
                @endif
                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-4">
                    <x-buttons :buttons="$section->validButtons()" />
                    @if ($clientCount > 0)
                        <a href="#klien" class="inline-flex min-h-11 items-center gap-2 font-medium text-ink hover:text-brand-blue">
                            <span class="font-display text-2xl font-semibold text-brand-blue">{{ $clientCount }}</span>
                            {{ __('klien instansi & swasta') }}
                        </a>
                    @endif
                </div>
            </div>

            @if ($points->isNotEmpty())
                <ul class="{{ $photos->isNotEmpty() ? 'mt-10' : '' }} grid gap-3 sm:grid-cols-2">
                    @foreach ($points as $item)
                        <li class="flex gap-4 rounded-2xl bg-surface p-5 sm:block sm:p-6" data-reveal>
                            @if ($item->icon)<x-glyph :name="$item->icon" class="size-7 text-brand-blue" />@endif
                            <div>
                                <h3 class="font-display text-lg font-semibold sm:mt-4">{{ $item->title }}</h3>
                                @if ($item->description)<p class="mt-1 text-muted">{{ $item->description }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
