@if ($ongoing->isNotEmpty())
    {{-- Proyek berjalan: daftar baris (bukan kartu media) karena fokusnya progres, tahap, dan tenggat. --}}
    <section class="container-site pb-20 sm:pb-28" aria-labelledby="ongoing-title">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
            <div data-reveal>
                <x-section-label>{{ __('Proyek berjalan') }}</x-section-label>
                <h2 id="ongoing-title" class="mt-4 font-display text-[clamp(1.9rem,3.5vw,2.75rem)] leading-tight font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
                @if ($section->subtitle)<p class="mt-4 text-lg text-muted">{{ $section->subtitle }}</p>@endif
                <a href="{{ route('portfolio.index', ['status' => 'berjalan']) }}" class="btn-outline mt-6">{{ __('Semua proyek berjalan') }}</a>
            </div>
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($ongoing as $project)
                    <li class="relative grid gap-4 py-6 sm:grid-cols-[1fr_14rem] sm:items-center" data-reveal>
                        <div>
                            <p class="text-sm font-medium text-muted">{{ collect([$project->category?->name, $project->publicClientName()])->filter()->implode(' · ') }}</p>
                            <h3 class="mt-1 font-display text-xl font-semibold">
                                <a href="{{ route('portfolio.show', $project->slug) }}" class="after:absolute after:inset-0 hover:text-brand-blue">{{ $project->title }}</a>
                            </h3>
                            @if ($project->progress?->target_at)
                                <p class="mt-1 text-sm text-muted">{{ __('Target selesai') }}: {{ $project->progress->target_at->translatedFormat('F Y') }}</p>
                            @endif
                        </div>
                        @if ($project->progress)
                            <x-progress-bar :percent="$project->progress->percent" :stage="$project->progress->stage?->label()" :hide-percent="$project->progress->hide_percent" />
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
