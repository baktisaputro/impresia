@php
    /** @var \App\Models\Project $project */
    $main = $project->mainMedia;
    $cover = $project->cover;
    $client = $project->publicClientName();
    $progress = $project->progress;
    $og = $project->ogImage?->urlFor(1600) ?? $cover?->previewUrl(1600) ?? $main?->previewUrl(1600);
    $schema = [];
    if ($main && ! $main->isImage()) {
        $schema[] = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'VideoObject',
            'name' => $project->title,
            'description' => $project->summary ?: $project->title,
            'thumbnailUrl' => $main->previewUrl(1600) ?? $og,
            'uploadDate' => ($project->published_at ?? $project->created_at)?->toAtomString(),
            'contentUrl' => $main->isVideo() ? $main->url() : null,
            'embedUrl' => $main->isEmbed() ? $main->embed_url : null,
            'duration' => $main->duration ? 'PT'.intdiv($main->duration, 60).'M'.($main->duration % 60).'S' : null,
        ]);
    }
    $facts = array_filter([
        __('Klien') => $client,
        __('Kategori') => $project->category?->name,
        __('Tahun') => $project->year,
        __('Status') => $project->status->label(),
    ]);
@endphp
<x-layouts.site :title="$project->meta_title ?: $project->title" :description="$project->meta_description ?: $project->summary" :og-image="$og" :schema="$schema">
    <section class="px-2 pt-2 sm:px-3 sm:pt-3">
        <div class="on-dark relative overflow-hidden rounded-card bg-brand-blue-dark text-white">
            <x-site-header />
            <div id="konten" class="container-site pt-10 pb-12 sm:pt-14">
                <nav aria-label="{{ __('Remah roti') }}" class="text-sm text-on-blue">
                    <ol class="flex flex-wrap items-center gap-2">
                        <li><a href="{{ route('portfolio.index') }}" class="inline-flex min-h-11 items-center hover:text-white hover:underline">{{ __('Portofolio') }}</a></li>
                        @if ($project->category)
                            <li aria-hidden="true">/</li>
                            <li><a href="{{ route('portfolio.index', ['kategori' => $project->category->slug]) }}" class="inline-flex min-h-11 items-center hover:text-white hover:underline">{{ $project->category->name }}</a></li>
                        @endif
                    </ol>
                </nav>
                <div class="mt-4 flex flex-wrap items-center gap-3">
                    @if ($project->isOngoing())
                        <span class="rounded-full bg-brand-orange px-3 py-1 text-sm font-semibold text-ink">{{ __('Sedang Berjalan') }}</span>
                    @endif
                </div>
                <h1 class="mt-3 max-w-4xl font-display text-[clamp(2.2rem,5.5vw,4.25rem)] leading-[1.04] font-semibold tracking-tight">{{ $project->title }}</h1>
                @if ($project->summary)<p class="mt-4 max-w-2xl text-lg text-on-blue sm:text-xl">{{ $project->summary }}</p>@endif
            </div>
        </div>
    </section>

    <main class="container-site">
        @php $hero = $main ?? $cover; @endphp
        @if ($hero && ($hero->previewUrl() || $hero->isVideo()))
            <div class="viewfinder mt-6 overflow-hidden rounded-card bg-ink sm:mt-8">
                <x-media :media="$hero" mode="inline" :priority="$hero->isImage()" sizes="(min-width: 1280px) 1232px, 100vw" class="w-full" :width="1600" />
            </div>
        @endif

        <div class="mt-14 grid gap-12 lg:grid-cols-[1fr_20rem] lg:gap-16">
            <div class="min-w-0">
                @if ($project->body)
                    <div class="prose-impresia text-lg">{!! $project->body !!}</div>
                @endif
                @if ($project->scope)
                    <h2 class="mt-10 font-display text-2xl font-semibold">{{ __('Lingkup pekerjaan') }}</h2>
                    <div class="prose-impresia mt-3">{!! $project->scope !!}</div>
                @endif

                @if ($project->gallery->isNotEmpty())
                    <h2 class="mt-12 font-display text-2xl font-semibold">{{ __('Galeri') }}</h2>
                    <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach ($project->gallery as $g)
                            <li class="{{ $loop->first && $project->gallery->count() % 2 === 1 ? 'sm:col-span-2' : '' }}">
                                @if ($g->isImage())
                                    <button type="button" @click="open($el)" data-kind="image" data-src="{{ $g->urlFor(1600) }}" data-title="{{ $g->alt ?: $project->title }}"
                                        class="media-zoom block w-full overflow-hidden rounded-2xl" style="aspect-ratio: {{ $g->aspectRatio() }}">
                                        <x-media :media="$g" sizes="(min-width: 1024px) 460px, 100vw" class="size-full" />
                                        <span class="sr-only">{{ __('Perbesar gambar') }}</span>
                                    </button>
                                @else
                                    <div class="overflow-hidden rounded-2xl"><x-media :media="$g" mode="inline" sizes="(min-width: 1024px) 460px, 100vw" class="w-full" /></div>
                                @endif
                                @if ($g->caption)<p class="mt-2 text-sm text-muted">{{ $g->caption }}</p>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($project->isOngoing() && $project->updates->isNotEmpty())
                    <h2 class="mt-12 font-display text-2xl font-semibold">{{ __('Linimasa progres') }}</h2>
                    <ol class="mt-6 border-l-2 border-line pl-6">
                        @foreach ($project->updates as $u)
                            <li class="relative pb-8 last:pb-0">
                                <span class="absolute top-1.5 -left-[1.95rem] size-3.5 rounded-full border-2 border-white bg-brand-orange" aria-hidden="true"></span>
                                <p class="text-sm font-medium text-muted">
                                    <time datetime="{{ $u->date->toDateString() }}">{{ $u->date->translatedFormat('j F Y') }}</time>
                                    @if ($u->percent !== null && ! $progress?->hide_percent) · {{ $u->percent }}% @endif
                                </p>
                                @if ($u->note)<p class="mt-1">{{ $u->note }}</p>@endif
                                @if ($u->media && $u->media->previewUrl())
                                    <div class="mt-3 max-w-md overflow-hidden rounded-2xl"><x-media :media="$u->media" mode="inline" sizes="448px" class="w-full" /></div>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <aside class="lg:sticky lg:top-6 lg:self-start" aria-label="{{ __('Ringkasan proyek') }}">
                @if ($facts)
                    <dl class="grid gap-4 rounded-card bg-surface p-6">
                        @foreach ($facts as $label => $value)
                            <div><dt class="text-sm text-muted">{{ $label }}</dt><dd class="font-display text-lg font-semibold">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                @endif
                @if ($project->isOngoing() && $progress)
                    <div class="mt-4 rounded-card border border-line p-6">
                        <x-progress-bar :percent="$progress->percent" :stage="$progress->stage?->label()" :hide-percent="$progress->hide_percent" />
                        @if ($progress->target_at)
                            <p class="mt-4 text-sm text-muted">{{ __('Target selesai') }}: <span class="font-medium text-ink">{{ $progress->target_at->translatedFormat('j F Y') }}</span></p>
                        @endif
                    </div>
                @endif
                @if ($project->credits)
                    <div class="mt-4 rounded-card border border-line p-6">
                        <h2 class="font-display text-lg font-semibold">{{ __('Kredit') }}</h2>
                        <div class="prose-impresia mt-2 text-base">{!! $project->credits !!}</div>
                    </div>
                @endif
                <a href="{{ route('contact', ['layanan' => $project->category?->name]) }}" class="btn-primary mt-4 w-full">{{ __('Diskusikan proyek serupa') }}</a>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-24" aria-labelledby="related-title">
                <h2 id="related-title" class="font-display text-[clamp(1.75rem,3vw,2.25rem)] font-semibold tracking-tight">{{ __('Proyek terkait') }}</h2>
                <div class="mt-8 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $r)
                        <x-project-card :project="$r" />
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</x-layouts.site>
