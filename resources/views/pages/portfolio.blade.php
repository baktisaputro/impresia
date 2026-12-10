@php
    $filterUrl = fn (array $q) => route('portfolio.index', array_filter([...request()->only(['kategori', 'status']), ...$q]));
    $chip = 'inline-flex min-h-11 items-center rounded-full border px-4 text-sm font-medium transition-colors';
    $on = 'border-brand-blue bg-brand-blue text-white';
    $off = 'border-line bg-white text-ink hover:border-brand-blue';
@endphp
<x-layouts.site :title="$page?->meta_title ?: __('Portofolio')" :description="$page?->meta_description" :og-image="$page?->ogImage?->urlFor(1600)" :noindex="request()->hasAny(['kategori', 'status', 'page'])">
    <x-page-hero :section="$sections->get('hero')" :fallback-title="__('Portofolio')" :compact="true" />

    <main class="container-site py-14 sm:py-20">
        {{-- Filter lewat query string (tanpa SPA): bisa dibagikan, tombol Kembali bekerja. --}}
        @if ($categories->count() > 1 || $hasOngoing)
            <nav aria-label="{{ __('Saring portofolio') }}" class="grid gap-4 border-b border-line pb-8">
                @if ($categories->count() > 1)
                    <div>
                        <h2 class="text-sm font-semibold text-muted">{{ __('Kategori') }}</h2>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            <li><a href="{{ $filterUrl(['kategori' => null]) }}" class="{{ $chip }} {{ $category ? $off : $on }}" @unless ($category) aria-current="true" @endunless>{{ __('Semua') }}</a></li>
                            @foreach ($categories as $c)
                                <li><a href="{{ $filterUrl(['kategori' => $c->slug]) }}" class="{{ $chip }} {{ $category?->id === $c->id ? $on : $off }}" @if ($category?->id === $c->id) aria-current="true" @endif>{{ $c->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($hasOngoing)
                    <div>
                        <h2 class="text-sm font-semibold text-muted">{{ __('Status') }}</h2>
                        <ul class="mt-2 flex flex-wrap gap-2">
                            @foreach ([null => __('Semua'), 'selesai' => __('Selesai'), 'berjalan' => __('Sedang Berjalan')] as $value => $label)
                                <li><a href="{{ $filterUrl(['status' => $value ?: null]) }}" class="{{ $chip }} {{ ($status ?? '') === ($value ?: '') ? $on : $off }}" @if (($status ?? '') === ($value ?: '')) aria-current="true" @endif>{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </nav>
        @endif

        @if ($projects->isEmpty())
            <div class="mx-auto max-w-xl py-16 text-center">
                <span class="mx-auto flex size-16 items-center justify-center rounded-2xl bg-surface text-brand-blue"><x-glyph name="clapper" class="size-8" /></span>
                @if ($category || $status)
                    <h2 class="mt-5 font-display text-2xl font-semibold">{{ __('Belum ada karya untuk pilihan ini') }}</h2>
                    <p class="mt-2 text-muted">{{ __('Coba kategori atau status lain.') }}</p>
                    <a href="{{ route('portfolio.index') }}" class="btn-primary mt-6">{{ __('Tampilkan semua karya') }}</a>
                @else
                    <h2 class="mt-5 font-display text-2xl font-semibold">{{ __('Portofolio sedang kami siapkan') }}</h2>
                    <p class="mt-2 text-muted">{{ __('Karya kami sedang diunggah. Minta contoh karya sesuai kebutuhan Anda melalui halaman Kontak.') }}</p>
                    <a href="{{ route('contact') }}" class="btn-primary mt-6">{{ __('Minta contoh karya') }}</a>
                @endif
            </div>
        @else
            <p class="mt-8 text-sm text-muted" aria-live="polite">{{ trans_choice(':count karya', $projects->total(), ['count' => $projects->total()]) }}</p>
            <div class="mt-4 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" heading-level="h2" />
                @endforeach
            </div>
            @if ($projects->hasPages())
                <nav class="mt-14 flex items-center justify-between gap-4" aria-label="{{ __('Halaman portofolio') }}">
                    @if ($projects->onFirstPage())
                        <span></span>
                    @else
                        <a href="{{ $projects->previousPageUrl() }}" class="btn-outline" rel="prev"><x-glyph name="arrow-left" class="size-5" /> {{ __('Sebelumnya') }}</a>
                    @endif
                    <span class="text-sm text-muted">{{ __('Halaman :a dari :b', ['a' => $projects->currentPage(), 'b' => $projects->lastPage()]) }}</span>
                    @if ($projects->hasMorePages())
                        <a href="{{ $projects->nextPageUrl() }}" class="btn-outline" rel="next">{{ __('Berikutnya') }} <x-glyph name="arrow-right" class="size-5" /></a>
                    @else
                        <span></span>
                    @endif
                </nav>
            @endif
        @endif
    </main>
</x-layouts.site>
