@if ($testimonials->isNotEmpty())
    {{-- Hanya testimoni nyata dari admin; section tidak ada sama sekali bila kosong. --}}
    <section class="container-site pb-20 sm:pb-28" aria-labelledby="testi-title">
        <x-section-label>{{ __('Testimoni') }}</x-section-label>
        <h2 id="testi-title" class="mt-4 font-display text-[clamp(1.9rem,3.5vw,2.75rem)] font-semibold tracking-tight">{{ $section->title }}</h2>
        <div class="mt-10 grid gap-4 md:grid-cols-2">
            @foreach ($testimonials as $t)
                <figure class="rounded-card bg-surface p-7 {{ $loop->first && $testimonials->count() % 2 === 1 ? 'md:col-span-2' : '' }}" data-reveal>
                    <blockquote class="font-display text-xl leading-snug font-medium">&ldquo;{{ $t->quote }}&rdquo;</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        @if ($t->photo && $t->photo->previewUrl())
                            <x-media :media="$t->photo" :alt="$t->name" sizes="48px" class="size-12 rounded-full" :width="400" />
                        @else
                            <span class="flex size-12 items-center justify-center rounded-full bg-brand-blue font-display font-semibold text-white" aria-hidden="true">{{ mb_substr($t->name, 0, 1) }}</span>
                        @endif
                        <span><span class="block font-semibold">{{ $t->name }}</span><span class="text-sm text-muted">{{ collect([$t->position, $t->company])->filter()->implode(', ') }}</span></span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>
@endif
