<x-layouts.site :title="$page->meta_title ?: $page->title" :description="$page->meta_description" :og-image="$page->ogImage?->urlFor(1600)">
    <x-page-hero :section="$sections->get('hero')" :fallback-title="$page->title" />

    <main>
        @if ($s = $sections->get('story'))
            <section class="container-site grid gap-12 py-20 sm:py-28 {{ $s->media ? 'lg:grid-cols-[1fr_0.9fr] lg:items-center' : '' }}" aria-labelledby="story-title">
                <div class="max-w-3xl" data-reveal>
                    <x-section-label>{{ __('Profil') }}</x-section-label>
                    <h2 id="story-title" class="mt-4 font-display text-[clamp(2rem,4vw,3rem)] font-semibold tracking-tight">{!! \App\Support\Links::accent($s->title) !!}</h2>
                    <div class="prose-impresia mt-6 text-lg">{!! $s->body !!}</div>
                </div>
                @if ($s->media)
                    <div class="viewfinder overflow-hidden rounded-card" data-reveal><x-media :media="$s->media" mode="inline" sizes="(min-width: 1024px) 560px, 100vw" class="w-full" /></div>
                @endif
            </section>
        @endif

        @php $vision = $sections->get('vision'); $mission = $sections->get('mission'); @endphp
        @if ($vision || $mission)
            {{-- Visi sebagai pernyataan besar di pita biru, misi sebagai daftar bernomor: dua bentuk berbeda untuk dua jenis isi. --}}
            <section class="px-2 pb-20 sm:px-3 sm:pb-28" aria-label="{{ __('Visi dan misi') }}">
                <div class="on-dark grid overflow-hidden rounded-card bg-brand-blue text-white lg:grid-cols-[1fr_1.1fr]">
                    @if ($vision)
                        <div class="p-8 sm:p-12 lg:p-16" data-reveal>
                            <x-section-label>{{ $vision->title }}</x-section-label>
                            <div class="mt-5 font-display text-[clamp(1.5rem,2.8vw,2.25rem)] leading-snug font-medium [&_p]:mb-0">{!! $vision->body !!}</div>
                        </div>
                    @endif
                    @if ($mission && $mission->items->isNotEmpty())
                        <div class="bg-brand-blue-dark p-8 sm:p-12 lg:p-16">
                            <h2 class="font-display text-2xl font-semibold">{{ $mission->title }}</h2>
                            <ol class="mt-6 grid gap-6">
                                @foreach ($mission->items as $i => $item)
                                    <li class="grid grid-cols-[2.5rem_1fr] gap-3" data-reveal>
                                        <span class="font-display text-lg font-semibold text-orange-soft">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <div>
                                            <h3 class="font-display text-lg font-semibold">{{ $item->title }}</h3>
                                            @if ($item->description)<p class="mt-1 text-on-blue">{{ $item->description }}</p>@endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if ($s = $sections->get('values'))
            <section class="container-site pb-20 sm:pb-28" aria-labelledby="values-title">
                <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                    <div data-reveal>
                        <h2 id="values-title" class="font-display text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold tracking-tight">{!! \App\Support\Links::accent($s->title) !!}</h2>
                        @if ($s->body)<div class="prose-impresia mt-4 text-lg text-muted">{!! $s->body !!}</div>@endif
                    </div>
                    <ul class="flex flex-wrap gap-3">
                        @foreach ($s->items as $item)
                            <li class="inline-flex min-h-14 items-center gap-3 rounded-2xl bg-surface px-5 font-display text-lg font-semibold" data-reveal>
                                @if ($item->icon)<x-glyph :name="$item->icon" class="size-6 text-brand-blue" />@endif
                                {{ $item->title }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif

        @if (($s = $sections->get('team')) && $s->items->isNotEmpty())
            <section class="container-site pb-20 sm:pb-28" aria-labelledby="team-title">
                <x-section-label>{{ __('Tim') }}</x-section-label>
                <h2 id="team-title" class="mt-4 font-display text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold tracking-tight">{{ $s->title }}</h2>
                @if ($s->subtitle)<p class="mt-3 max-w-2xl text-lg text-muted">{{ $s->subtitle }}</p>@endif
                <ul class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($s->items as $item)
                        <li class="flex items-center gap-4 rounded-2xl border border-line p-4" data-reveal>
                            @if ($item->media && $item->media->previewUrl())
                                <x-media :media="$item->media" :alt="$item->description ?: $item->title" sizes="64px" class="size-16 rounded-xl" :width="400" />
                            @else
                                <span class="flex size-16 items-center justify-center rounded-xl bg-surface text-brand-blue" aria-hidden="true"><x-glyph name="people" class="size-7" /></span>
                            @endif
                            <span>
                                <span class="block font-display text-lg font-semibold">{{ $item->title }}</span>
                                @if ($item->description)<span class="text-muted">{{ $item->description }}</span>@endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if (($s = $sections->get('experience')) && $s->items->isNotEmpty())
            <section class="container-site pb-20 sm:pb-28" aria-labelledby="exp-title">
                <div class="grid gap-10 lg:grid-cols-[0.7fr_1.3fr]">
                    <div data-reveal>
                        <x-section-label>{{ __('Pengalaman') }}</x-section-label>
                        <h2 id="exp-title" class="mt-4 font-display text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold tracking-tight">{{ $s->title }}</h2>
                        @if ($s->subtitle)<p class="mt-3 text-lg text-muted">{{ $s->subtitle }}</p>@endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[32rem] text-left">
                            <caption class="sr-only">{{ $s->title }}</caption>
                            <thead class="border-b-2 border-ink text-sm text-muted">
                                <tr><th scope="col" class="py-3 pr-4 font-medium">{{ __('Pekerjaan') }}</th><th scope="col" class="py-3 pr-4 font-medium">{{ __('Klien') }}</th><th scope="col" class="py-3 font-medium">{{ __('Tahun') }}</th></tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($s->items as $item)
                                    <tr><td class="py-4 pr-4 font-display font-semibold">{{ $item->title }}</td><td class="py-4 pr-4 text-muted">{{ $item->description }}</td><td class="py-4 text-muted">{{ $item->value }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        @if ($s = $sections->get('cta'))
            @include('home.cta', ['section' => $s])
        @endif
    </main>
</x-layouts.site>
