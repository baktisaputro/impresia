<x-layouts.site :title="$page->meta_title ?: $page->title" :description="$page->meta_description" :og-image="$page->ogImage?->urlFor(1600)">
    <x-page-hero :section="$sections->get('hero')" :fallback-title="$page->title">
        @if ($services->count() > 1)
            <nav class="mt-8" aria-label="{{ __('Lompat ke layanan') }}">
                <ul class="flex flex-wrap gap-2">
                    @foreach ($services as $service)
                        <li><a href="#{{ $service->slug }}" class="inline-flex min-h-11 items-center rounded-full bg-white/12 px-4 text-sm font-medium hover:bg-white/20">{{ $service->name }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </x-page-hero>

    <main>
        @if ($services->isNotEmpty())
            <section class="container-site py-20 sm:py-28" aria-labelledby="list-title">
                <h2 id="list-title" class="sr-only">{{ $sections->get('list')?->title ?? __('Layanan') }}</h2>
                <div class="grid gap-20 sm:gap-24">
                    @foreach ($services as $i => $service)
                        @php $works = $related->get($service->category_id) ?? collect(); @endphp
                        {{-- Layanan bergantian kiri/kanan bila ada media; tanpa media tampil sebagai baris teks penuh. --}}
                        <article id="{{ $service->slug }}" class="scroll-mt-8 grid gap-8 {{ $service->media ? 'lg:grid-cols-2 lg:items-center' : '' }}" data-reveal>
                            @if ($service->media)
                                <div class="viewfinder overflow-hidden rounded-card {{ $i % 2 ? 'lg:order-2' : '' }}">
                                    <x-media :media="$service->media" mode="inline" sizes="(min-width: 1024px) 600px, 100vw" class="w-full" />
                                </div>
                            @endif
                            <div class="{{ $service->media ? '' : 'grid gap-6 lg:grid-cols-[0.9fr_1.1fr]' }}">
                                <div>
                                    <span class="flex size-14 items-center justify-center rounded-2xl bg-brand-blue text-white"><x-glyph :name="$service->icon ?: 'camera'" class="size-7" /></span>
                                    <h3 class="mt-5 font-display text-[clamp(1.75rem,3vw,2.5rem)] leading-tight font-semibold tracking-tight">{{ $service->name }}</h3>
                                </div>
                                <div>
                                    <p class="text-lg text-muted {{ $service->media ? 'mt-4' : '' }}">{{ $service->summary }}</p>
                                    @if ($service->body)<div class="prose-impresia mt-4">{!! $service->body !!}</div>@endif
                                    @if ($service->deliverables)
                                        <h4 class="mt-6 font-display font-semibold">{{ __('Yang Anda terima') }}</h4>
                                        <ul class="mt-2 grid gap-2">
                                            @foreach ($service->deliverables as $d)
                                                <li class="flex gap-2"><x-glyph name="calendar" class="mt-0.5 size-5 text-brand-blue" />{{ is_array($d) ? ($d['item'] ?? '') : $d }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    @if ($works->isNotEmpty())
                                        <h4 class="mt-6 font-display font-semibold">{{ __('Contoh karya') }}</h4>
                                        <ul class="mt-2 grid gap-1">
                                            @foreach ($works as $w)
                                                <li><a href="{{ route('portfolio.show', $w->slug) }}" class="inline-flex min-h-11 items-center gap-2 font-medium text-brand-blue underline-offset-2 hover:underline">{{ $w->title }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    <a href="{{ route('contact', ['layanan' => $service->name]) }}" class="btn-outline mt-6">{{ __('Tanya soal :name', ['name' => $service->name]) }}</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @else
            <section class="container-site py-20"><p class="text-lg text-muted">{{ __('Daftar layanan sedang diperbarui. Hubungi kami untuk informasi layanan.') }}</p></section>
        @endif

        @if (($s = $sections->get('workflow')) && $s->items->isNotEmpty())
            {{-- Alur kerja apa adanya (5 tahap), sebagai garis waktu horizontal di layar lebar. --}}
            <section class="container-site pb-20 sm:pb-28" aria-labelledby="flow-title">
                <x-section-label>{{ __('Cara kami bekerja') }}</x-section-label>
                <h2 id="flow-title" class="mt-4 font-display text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold tracking-tight">{{ $s->title }}</h2>
                @if ($s->subtitle)<p class="mt-3 max-w-2xl text-lg text-muted">{{ $s->subtitle }}</p>@endif
                <ol class="mt-10 grid gap-6 md:grid-cols-2 {{ [1 => 'lg:grid-cols-1', 2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4', 5 => 'lg:grid-cols-5'][min(5, $s->items->count())] }} lg:gap-0">
                    @foreach ($s->items as $i => $item)
                        <li class="relative lg:border-t-2 lg:border-brand-blue lg:pt-6 lg:pr-6" data-reveal>
                            <span class="absolute -top-2 left-0 hidden size-3.5 rounded-full bg-brand-orange lg:block" aria-hidden="true"></span>
                            <p class="font-display text-sm font-semibold text-orange-ink">{{ __('Tahap :n', ['n' => $i + 1]) }}</p>
                            <h3 class="mt-1 font-display text-xl font-semibold">{{ $item->title }}</h3>
                            @if ($item->description)<p class="mt-2 text-muted">{{ $item->description }}</p>@endif
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if ($s = $sections->get('cta'))
            @include('home.cta', ['section' => $s])
        @endif
    </main>
</x-layouts.site>
