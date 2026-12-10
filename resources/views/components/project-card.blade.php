@props(['project', 'headingLevel' => 'h3'])
{{-- Kartu portofolio: seluruh kartu satu tautan ke detail; badge status hanya untuk proyek berjalan (status nyata). --}}
@php
    /** @var \App\Models\Project $project */
    $media = $project->cardMedia();
    $isVideo = $media && ! $media->isImage();
@endphp
<article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}>
    <div class="media-zoom relative overflow-hidden rounded-card bg-surface" style="aspect-ratio: 4 / 3">
        @if ($media && $media->previewUrl())
            <x-media :media="$media" sizes="(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw" class="absolute inset-0 size-full" />
        @else
            <div class="absolute inset-0 flex items-center justify-center bg-brand-blue text-white/85">
                <x-glyph :name="$project->category ? match ($project->category->slug) { 'film' => 'film', 'dokumenter' => 'film', 'media-sosial' => 'phone-social', 'edukasi-tutorial' => 'book', 'promosi-iklan' => 'clapper', default => 'camera' } : 'camera'" class="size-14" />
            </div>
        @endif
        @if ($project->isOngoing())
            <span class="absolute top-3 left-3 rounded-full bg-white px-3 py-1 text-xs font-semibold text-orange-ink">{{ __('Sedang Berjalan') }}</span>
        @endif
        @if ($isVideo && $media->durationLabel())
            <span class="absolute right-3 bottom-3 rounded-md bg-ink/80 px-2 py-0.5 font-display text-xs font-semibold text-white">{{ $media->durationLabel() }}</span>
        @endif
    </div>
    <div class="mt-4 flex flex-1 flex-col">
        <p class="text-sm font-medium text-muted">{{ collect([$project->category?->name, $project->year])->filter()->implode(' · ') }}</p>
        <{{ $headingLevel }} class="mt-1 font-display text-lg leading-snug font-semibold">
            <a href="{{ route('portfolio.show', $project->slug) }}" class="after:absolute after:inset-0 hover:text-brand-blue">{{ $project->title }}</a>
        </{{ $headingLevel }}>
        @if ($client = $project->publicClientName())
            <p class="mt-1 text-sm text-muted">{{ $client }}</p>
        @endif
        @if ($project->isOngoing() && $project->progress)
            <x-progress-bar class="mt-4" :percent="$project->progress->percent" :stage="$project->progress->stage?->label()" :hide-percent="$project->progress->hide_percent" />
        @endif
    </div>
</article>
