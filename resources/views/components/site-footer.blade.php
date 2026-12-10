@php
    $repo = app(\App\Support\SettingsRepository::class);
    $socials = \App\Support\Links::socials();
    $wa = \App\Support\Links::whatsapp();
@endphp
<footer class="on-dark mt-24 bg-brand-blue-dark text-white sm:mt-32">
    <div class="container-site grid gap-12 py-14 lg:grid-cols-[1.3fr_1fr_1fr] lg:py-20">
        <div class="max-w-md">
            <img src="{{ $repo->logoUrl(true) }}" alt="{{ setting('site.name', 'Impresia') }}" width="176" height="38" class="h-9 w-auto" loading="lazy">
            <p class="mt-5 text-on-blue">{{ setting('site.legal_name') }}. {{ setting('site.tagline') }}.</p>
            @if ($wa)
                <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-accent mt-6"><x-glyph name="whatsapp" class="size-5" /> {{ __('Konsultasi via WhatsApp') }}</a>
            @endif
        </div>

        <div>
            <h2 class="font-display text-base font-semibold">{{ __('Kontak') }}</h2>
            <ul class="mt-4 grid gap-3 text-on-blue">
                @if ($a = setting('contact.address'))
                    <li class="flex gap-3"><x-glyph name="map-pin" class="mt-0.5 size-5 text-orange-soft" /><span>{{ $a }}</span></li>
                @endif
                @if ($e = setting('contact.email'))
                    <li><a href="mailto:{{ $e }}" class="flex min-h-11 items-center gap-3 break-all hover:text-white hover:underline"><x-glyph name="mail" class="size-5 text-orange-soft" />{{ $e }}</a></li>
                @endif
                @if ($p = setting('contact.phone'))
                    <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $p) }}" class="flex min-h-11 items-center gap-3 hover:text-white hover:underline"><x-glyph name="phone" class="size-5 text-orange-soft" />{{ $p }}</a></li>
                @endif
                @if ($hrs = setting('contact.hours'))
                    <li class="flex gap-3"><x-glyph name="clock" class="mt-0.5 size-5 text-orange-soft" /><span>{{ $hrs }}</span></li>
                @endif
            </ul>
        </div>

        <div class="grid content-start gap-8 sm:grid-cols-2 lg:grid-cols-1">
            <nav aria-label="{{ __('Menu bawah') }}">
                <h2 class="font-display text-base font-semibold">{{ __('Halaman') }}</h2>
                <ul class="mt-3 grid grid-cols-2 gap-x-4 text-on-blue">
                    @foreach (\App\Support\Links::nav() as $item)
                        <li><a href="{{ route($item['route']) }}" class="inline-flex min-h-11 items-center hover:text-white hover:underline">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ route('privacy') }}" class="inline-flex min-h-11 items-center hover:text-white hover:underline">{{ __('Kebijakan Privasi') }}</a></li>
                </ul>
            </nav>
            @if ($socials)
                <div>
                    <h2 class="font-display text-base font-semibold">{{ __('Media sosial') }}</h2>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($socials as $key => $s)
                            <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener" class="flex size-11 items-center justify-center rounded-full bg-white/10 hover:bg-white/20" aria-label="{{ $s['label'] }}"><x-glyph :name="$key" class="size-5" /></a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <div class="border-t border-white/15">
        <p class="container-site py-6 text-sm text-on-blue">&copy; {{ now()->year }} {{ setting('site.legal_name', 'Impresia') }}</p>
    </div>
</footer>
