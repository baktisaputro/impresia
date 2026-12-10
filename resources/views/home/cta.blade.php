{{-- Ajakan penutup: satu-satunya tombol oranye di halaman (WhatsApp), aksen di momen kunci. --}}
<section class="px-2 sm:px-3" aria-labelledby="cta-title">
    <div class="on-dark viewfinder relative isolate overflow-hidden rounded-card bg-brand-blue-dark text-white">
        @if ($section->media && $section->media->previewUrl())
            <x-media :media="$section->media" sizes="100vw" class="absolute inset-0 -z-10 size-full" />
            <div class="absolute inset-0 -z-10 bg-ink/70" aria-hidden="true"></div>
        @endif
        <div class="container-site flex flex-col gap-8 py-16 sm:py-20 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl" data-reveal>
                <h2 id="cta-title" class="font-display text-[clamp(2.2rem,5vw,4rem)] leading-[1.02] font-semibold tracking-tight">{!! \App\Support\Links::accent($section->title) !!}</h2>
                @if ($section->subtitle)<p class="mt-4 text-xl text-on-blue">{{ $section->subtitle }}</p>@endif
            </div>
            <x-buttons :buttons="$section->validButtons()" :dark="true" data-reveal />
        </div>
    </div>
</section>
