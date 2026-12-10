@if ($featured->isNotEmpty())
    {{-- Portofolio unggulan: pita biru brand (pengganti section hitam referensi). Slider = scroll-snap, geser sentuh bawaan. --}}
    <section class="px-2 pb-20 sm:px-3 sm:pb-28" aria-labelledby="featured-title">
        <div class="on-dark overflow-hidden rounded-card bg-brand-blue text-white" x-data="snapSlider">
            <div class="container-site grid gap-10 py-14 lg:grid-cols-[0.85fr_1.15fr] lg:items-center lg:py-20">
                <div data-reveal>
                    <x-section-label>{{ __('Portofolio') }}</x-section-label>
                    <h2 id="featured-title" class="mt-4 font-display text-[clamp(2rem,4vw,3.25rem)] leading-[1.05] font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
                    @if ($section->subtitle)<p class="mt-4 max-w-md text-lg text-on-blue">{{ $section->subtitle }}</p>@endif
                    <x-buttons class="mt-7" :buttons="$section->validButtons()" :dark="true" />
                </div>

                <div class="flex items-center gap-4">
                    <ul x-ref="track" class="flex min-w-0 flex-1 snap-x snap-mandatory overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="{{ __('Portofolio unggulan') }}">
                        @foreach ($featured as $i => $project)
                            @php $m = $project->cardMedia(); $video = $project->mainMedia; @endphp
                            <li class="w-full shrink-0 snap-start" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ $featured->count() }}">
                                <article class="viewfinder media-zoom relative overflow-hidden rounded-card bg-brand-blue-dark" style="aspect-ratio: 16 / 11">
                                    @if ($m && $m->previewUrl())
                                        <x-media :media="$m" sizes="(min-width: 1024px) 640px, 100vw" class="absolute inset-0 size-full" />
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent" aria-hidden="true"></div>
                                    <div class="absolute inset-x-5 bottom-5 flex items-end justify-between gap-4 sm:inset-x-6 sm:bottom-6">
                                        <div class="min-w-0">
                                            <h3 class="font-display text-xl font-semibold sm:text-2xl">
                                                <a href="{{ route('portfolio.show', $project->slug) }}" class="after:absolute after:inset-0">{{ $project->title }}</a>
                                            </h3>
                                            @if ($project->summary)<p class="mt-1 line-clamp-2 text-white/85">{{ $project->summary }}</p>@endif
                                        </div>
                                        @if ($video?->durationLabel())
                                            <span class="shrink-0 font-display text-lg font-semibold">{{ $video->durationLabel() }}</span>
                                        @endif
                                    </div>
                                </article>
                            </li>
                        @endforeach
                    </ul>

                    @if ($featured->count() > 1)
                        <div class="hidden flex-col items-center gap-3 sm:flex">
                            <button type="button" @click="go(index - 1)" :disabled="index === 0" class="flex size-11 items-center justify-center rounded-full bg-white/12 hover:bg-white/20 disabled:opacity-40" aria-label="{{ __('Sebelumnya') }}"><x-glyph name="arrow-left" class="size-5 rotate-90" /></button>
                            <ol class="flex flex-col items-center gap-2" aria-label="{{ __('Pilih slide') }}">
                                @foreach ($featured as $i => $project)
                                    <li><button type="button" @click="go({{ $i }})" class="flex size-6 items-center justify-center" :aria-current="index === {{ $i }} ? 'true' : 'false'" aria-label="{{ __('Slide :n', ['n' => $i + 1]) }}">
                                        <span class="block w-1.5 rounded-full transition-all" :class="index === {{ $i }} ? 'h-6 bg-brand-orange' : 'h-1.5 bg-white/50'"></span>
                                    </button></li>
                                @endforeach
                            </ol>
                            <button type="button" @click="go(index + 1)" :disabled="index >= count - 1" class="flex size-11 items-center justify-center rounded-full bg-brand-orange text-ink hover:bg-orange-soft disabled:opacity-40" aria-label="{{ __('Berikutnya') }}"><x-glyph name="arrow-right" class="size-5 rotate-90" /></button>
                        </div>
                    @endif
                </div>
                @if ($featured->count() > 1)
                    <div class="flex items-center justify-between sm:hidden">
                        <p class="font-display font-semibold" aria-live="polite"><span x-text="index + 1">1</span> / {{ $featured->count() }}</p>
                        <div class="flex gap-2">
                            <button type="button" @click="go(index - 1)" :disabled="index === 0" class="flex size-11 items-center justify-center rounded-full bg-white/12 disabled:opacity-40" aria-label="{{ __('Sebelumnya') }}"><x-glyph name="arrow-left" class="size-5" /></button>
                            <button type="button" @click="go(index + 1)" :disabled="index >= count - 1" class="flex size-11 items-center justify-center rounded-full bg-brand-orange text-ink disabled:opacity-40" aria-label="{{ __('Berikutnya') }}"><x-glyph name="arrow-right" class="size-5" /></button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
