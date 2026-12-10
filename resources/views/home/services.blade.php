@if ($services->isNotEmpty())
    {{-- Layanan sebagai daftar bernomor bergaya editorial (variasi ritme: bukan grid kartu seperti section lain). --}}
    <section class="container-site pb-20 sm:pb-28" aria-labelledby="services-title">
        <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
            <div class="max-w-2xl">
                <x-section-label>{{ __('Layanan') }}</x-section-label>
                <h2 id="services-title" class="mt-4 font-display text-[clamp(2rem,4vw,3.25rem)] leading-[1.05] font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
                @if ($section->subtitle)<p class="mt-4 text-lg text-muted">{{ $section->subtitle }}</p>@endif
            </div>
            <x-buttons :buttons="$section->validButtons()" :arrow-first="false" />
        </div>
        <ol class="mt-10 border-t border-line">
            @foreach ($services as $i => $service)
                <li class="group relative grid gap-2 border-b border-line py-6 sm:grid-cols-[4rem_minmax(0,1fr)_minmax(0,1.3fr)_2.75rem] sm:items-center sm:gap-6" data-reveal>
                    <span class="font-display text-sm font-semibold text-orange-ink">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="font-display text-2xl font-semibold sm:text-[1.75rem]">
                        <a href="{{ route('services') }}#{{ $service->slug }}" class="after:absolute after:inset-0 group-hover:text-brand-blue">{{ $service->name }}</a>
                    </h3>
                    <p class="text-muted sm:line-clamp-2">{{ $service->summary }}</p>
                    <span class="hidden size-11 items-center justify-center rounded-full bg-surface text-brand-blue transition-colors group-hover:bg-brand-blue group-hover:text-white sm:flex" aria-hidden="true"><x-glyph name="arrow-right" class="size-5" /></span>
                </li>
            @endforeach
        </ol>
    </section>
@endif
