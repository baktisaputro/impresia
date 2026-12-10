@if ($clients->isNotEmpty())
    {{-- Klien nyata (dari company profile). Lebih dari 5 klien: marquee bergerak dengan tombol jeda (gerak > 5 detik wajib bisa dijeda). --}}
    @php $moving = $clients->count() > 5; @endphp
    <section id="klien" class="pb-20 sm:pb-28" aria-labelledby="clients-title" @if ($moving) x-data="marquee" @endif>
        <div class="container-site flex flex-wrap items-center justify-between gap-4">
            <h2 id="clients-title" class="font-display text-xl font-semibold sm:text-2xl">{{ $section->title }}</h2>
            @if ($moving)
                <button type="button" @click="paused = !paused" class="btn-outline min-h-11 text-sm motion-reduce:hidden" :aria-pressed="paused.toString()">
                    <x-glyph name="pause" class="size-4" x-show="!paused" />
                    <x-glyph name="play" class="size-4" x-show="paused" x-cloak />
                    <span x-text="paused ? '{{ __('Jalankan') }}' : '{{ __('Jeda') }}'">{{ __('Jeda') }}</span>
                </button>
            @endif
        </div>
        <div class="mt-8 overflow-hidden {{ $moving ? '[mask-image:linear-gradient(90deg,transparent,#000_6%,#000_94%,transparent)]' : '' }}">
            <ul class="{{ $moving ? 'marquee-track flex w-max gap-4' : 'container-site flex flex-wrap gap-4' }}" :class="paused && 'is-paused'">
                @foreach ($moving ? [$clients, $clients] : [$clients] as $loopIndex => $list)
                    @foreach ($list as $client)
                        <li class="flex h-20 min-w-48 items-center justify-center rounded-2xl border border-line px-6" @if ($loopIndex === 1) aria-hidden="true" @endif>
                            @if ($client->logo && $client->logo->previewUrl())
                                <x-media :media="$client->logo" :alt="$client->name" sizes="160px" class="max-h-12 w-auto object-contain" :width="400" />
                            @else
                                <span class="text-center font-display font-semibold text-ink/80">{{ $client->name }}</span>
                            @endif
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    </section>
@endif
