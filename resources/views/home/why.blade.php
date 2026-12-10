{{-- Mengapa memilih kami: kolase asimetris (item ber-media) + teks kanan + poin kepercayaan (item tanpa media). --}}
@php
    $photos = $section->items->filter(fn ($i) => $i->media)->take(3)->values();
    $points = $section->items->reject(fn ($i) => $i->media);
@endphp
<section class="container-site pb-20 sm:pb-28" aria-labelledby="why-title">
    <div class="grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-16">
        @if ($photos->isNotEmpty())
            <div class="grid grid-cols-[0.8fr_1.2fr] gap-3" data-reveal>
                <div class="grid gap-3">
                    @foreach ($photos->slice(1) as $item)
                        <div class="media-zoom overflow-hidden rounded-card" style="aspect-ratio: 1 / 1"><x-media :media="$item->media" sizes="240px" class="size-full" /></div>
                    @endforeach
                </div>
                <div class="media-zoom viewfinder overflow-hidden rounded-card" style="aspect-ratio: 3 / 4"><x-media :media="$photos[0]->media" sizes="(min-width: 1024px) 360px, 60vw" class="size-full" /></div>
            </div>
        @else
            <div class="on-dark viewfinder relative flex aspect-[4/3] items-end overflow-hidden rounded-card bg-brand-blue p-8 text-white sm:p-10" data-reveal>
                <p class="font-display text-[clamp(1.75rem,3.5vw,2.75rem)] leading-tight font-semibold">{{ setting('site.tagline') }}</p>
            </div>
        @endif

        <div data-reveal>
            <x-section-label>{{ __('Mengapa Impresia') }}</x-section-label>
            <h2 id="why-title" class="mt-4 font-display text-[clamp(2rem,4vw,3.25rem)] leading-[1.05] font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
            @if ($section->body)<div class="prose-impresia mt-5 text-lg text-muted">{!! $section->body !!}</div>@endif
            @if ($points->isNotEmpty())
                <ul class="mt-8 grid gap-5">
                    @foreach ($points as $item)
                        <li class="flex gap-4">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-brand-blue-dark text-white">
                                <x-glyph :name="$item->icon ?: 'quality'" class="size-6" />
                            </span>
                            <div>
                                <h3 class="font-display text-lg font-semibold">{{ $item->title }}</h3>
                                @if ($item->description)<p class="mt-0.5 text-muted">{{ $item->description }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>
