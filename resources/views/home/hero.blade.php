{{--
    Hero Beranda (referensi: kartu membulat penuh dengan judul raksasa kiri bawah). Tanpa media: biru brand tua.
    Dengan media: lapisan gelap ink/60 + gradasi ke bawah ink/90 (tujuan: teks putih tetap >= 4.5:1 di area foto terang).
--}}
@php
    $media = $section?->media;
    $lines = preg_split('/\r?\n/', trim((string) $section?->subtitle));
    $reel = $showreel?->media;
    $statItems = $stats?->items ?? collect();
@endphp
<section class="px-2 pt-2 sm:px-3 sm:pt-3">
    <div class="on-dark relative isolate flex min-h-[40rem] flex-col overflow-hidden rounded-card bg-brand-blue-dark text-white lg:min-h-[46rem]">
        @if ($media && $media->previewUrl())
            <x-media :media="$media" mode="background" :priority="true" class="absolute inset-0 -z-10 size-full" sizes="100vw" />
            <div class="absolute inset-0 -z-10 bg-ink/60" aria-hidden="true"></div>
            <div class="absolute inset-x-0 bottom-0 -z-10 h-2/3 bg-gradient-to-t from-ink/90 to-transparent" aria-hidden="true"></div>
        @endif

        <x-site-header />

        <div id="konten" class="container-site mt-auto grid gap-10 pt-16 pb-10 sm:pb-14 lg:grid-cols-[1fr_17rem] lg:items-end lg:gap-12">
            <div data-reveal>
                <h1 class="font-display text-[clamp(3.5rem,10vw,9rem)] leading-[0.9] font-semibold tracking-[-0.03em] break-words">
                    {!! \App\Support\Links::accent($section?->title ?: setting('site.name', 'Impresia')) !!}
                </h1>
                @if ($section?->subtitle)
                    <p class="mt-6 max-w-2xl font-display text-[clamp(1.4rem,2.6vw,2.25rem)] leading-tight font-medium">
                        @foreach ($lines as $i => $line)
                            <span class="block {{ $i > 0 ? 'text-white/75' : '' }}">{{ $line }}</span>
                        @endforeach
                    </p>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-buttons :buttons="$section?->validButtons() ?? []" :dark="true" />
                    @if ($reel)
                        <button type="button" @click="open($el)" data-kind="{{ $reel->isEmbed() ? 'embed' : 'video' }}" data-src="{{ $reel->url() }}" data-title="{{ $showreel->title ?: __('Showreel') }}"
                            class="btn-outline">
                            <span class="flex size-8 items-center justify-center rounded-full border-2 border-current"><x-glyph name="play" class="size-3.5 translate-x-px" /></span>
                            {{ __('Tonton Showreel') }}
                        </button>
                    @endif
                </div>
            </div>

            @if ($statItems->isNotEmpty() || $reel)
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-1" data-reveal>
                    @foreach ($statItems as $item)
                        {{-- Glass hanya di sini: satu-satunya kartu yang duduk di atas foto (dosis R-10). --}}
                        <div class="flex items-start justify-between gap-3 rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-md lg:items-center">
                            <div>
                                <p class="font-display text-3xl font-semibold" x-data="countUp(@js($item->value))" x-text="shown">{{ $item->value }}</p>
                                <p class="text-sm text-white/85">{{ $item->title }}</p>
                            </div>
                            @if ($item->icon)<x-glyph :name="$item->icon" class="size-7 text-orange-soft" />@endif
                        </div>
                    @endforeach

                    @if ($reel && $reel->previewUrl())
                        <button type="button" @click="open($el)" data-kind="{{ $reel->isEmbed() ? 'embed' : 'video' }}" data-src="{{ $reel->url() }}" data-title="{{ $showreel->title ?: __('Showreel') }}"
                            class="group relative col-span-2 overflow-hidden rounded-2xl border border-white/20 text-left lg:col-span-1" style="aspect-ratio: 16 / 10">
                            <x-media :media="$reel" sizes="(min-width: 1024px) 272px, 100vw" class="absolute inset-0 size-full transition-transform duration-500 group-hover:scale-105" />
                            <span class="absolute inset-0 bg-gradient-to-t from-ink/85 to-ink/10" aria-hidden="true"></span>
                            <span class="absolute inset-x-4 bottom-4 flex items-center gap-3">
                                <span class="flex size-11 items-center justify-center rounded-full bg-white text-brand-blue"><x-glyph name="play" class="size-4 translate-x-px" /></span>
                                <span class="font-display font-semibold">{{ $showreel->title ?: __('Showreel') }}</span>
                            </span>
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </div>
</section>
