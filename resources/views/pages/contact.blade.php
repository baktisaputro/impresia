@php
    $form = $sections->get('form');
    $info = $sections->get('info');
    $prefill = old('service', request()->query('layanan'));
    $turnstile = config('impresia.turnstile.site_key') && config('impresia.turnstile.secret_key') ? config('impresia.turnstile.site_key') : null;
    $field = 'mt-2 block min-h-12 w-full rounded-xl border border-[#8a909c] bg-white px-4 py-3 text-base text-ink placeholder:text-muted focus:border-brand-blue';
    $wa = \App\Support\Links::whatsapp();
@endphp
<x-layouts.site :title="$page?->meta_title ?: __('Kontak')" :description="$page?->meta_description">
    @if ($turnstile)
        <x-slot:head><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script></x-slot:head>
    @endif
    <x-page-hero :section="$sections->get('hero')" :fallback-title="__('Hubungi kami')" :compact="true" />

    <main class="container-site grid gap-12 py-14 sm:py-20 lg:grid-cols-[1.25fr_0.75fr] lg:gap-16">
        <section aria-labelledby="form-title">
            <h2 id="form-title" class="font-display text-[clamp(1.75rem,3vw,2.25rem)] font-semibold tracking-tight">{{ $form?->title ?? __('Kirim pesan') }}</h2>
            @if ($form?->subtitle)<p class="mt-2 text-muted">{{ $form->subtitle }}</p>@endif

            @if (session('sent'))
                <div class="mt-6 flex gap-3 rounded-2xl border-2 border-brand-blue bg-white p-5" role="status">
                    <x-glyph name="calendar" class="size-6 text-brand-blue" />
                    <div>
                        <p class="font-display text-lg font-semibold">{{ __('Pesan terkirim. Terima kasih!') }}</p>
                        <p class="text-muted">{{ __('Tim kami akan membalas ke email atau WhatsApp yang Anda tulis.') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-2xl border-2 border-[#b42318] bg-white p-5" role="alert" tabindex="-1" x-data x-init="$el.focus()">
                    <p class="flex items-center gap-2 font-semibold text-[#b42318]"><span aria-hidden="true">&#9888;</span> {{ __('Periksa kembali kolom berikut:') }}</p>
                    <ul class="mt-2 list-disc pl-6 text-ink">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2" novalidate>
                @csrf
                {{-- Honeypot anti-spam: tersembunyi dari pengguna dan pembaca layar. --}}
                <div class="absolute -left-[9999px]" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label for="name" class="font-medium">{{ __('Nama') }} <span class="text-[#b42318]" aria-hidden="true">*</span></label>
                    <input id="name" name="name" type="text" required maxlength="120" autocomplete="name" value="{{ old('name') }}" class="{{ $field }}"
                        @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p id="name-error" class="mt-1 text-sm text-[#b42318]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="company" class="font-medium">{{ __('Instansi / perusahaan') }}</label>
                    <input id="company" name="company" type="text" maxlength="160" autocomplete="organization" value="{{ old('company') }}" class="{{ $field }}">
                </div>
                <div>
                    <label for="email" class="font-medium">{{ __('Email') }} <span class="text-[#b42318]" aria-hidden="true">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="160" autocomplete="email" inputmode="email" placeholder="email@example.com" value="{{ old('email') }}" class="{{ $field }}"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p id="email-error" class="mt-1 text-sm text-[#b42318]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="phone" class="font-medium">{{ __('Nomor WhatsApp') }}</label>
                    <input id="phone" name="phone" type="tel" maxlength="40" autocomplete="tel" inputmode="tel" placeholder="08xx xxxx xxxx" value="{{ old('phone') }}" class="{{ $field }}"
                        @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                    @error('phone')<p id="phone-error" class="mt-1 text-sm text-[#b42318]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="service" class="font-medium">{{ __('Jenis layanan') }}</label>
                    <select id="service" name="service" class="{{ $field }}">
                        <option value="">{{ __('Pilih layanan') }}</option>
                        @foreach ($services as $s)
                            <option value="{{ $s }}" @selected($prefill === $s)>{{ $s }}</option>
                        @endforeach
                        <option value="Lainnya" @selected($prefill === 'Lainnya')>{{ __('Lainnya') }}</option>
                    </select>
                </div>
                <div>
                    <label for="budget" class="font-medium">{{ __('Perkiraan anggaran') }} <span class="font-normal text-muted">({{ __('opsional') }})</span></label>
                    <select id="budget" name="budget" class="{{ $field }}">
                        <option value="">{{ __('Pilih kisaran') }}</option>
                        @foreach ($budgets as $b)
                            <option value="{{ $b }}" @selected(old('budget') === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="body" class="font-medium">{{ __('Pesan') }} <span class="text-[#b42318]" aria-hidden="true">*</span></label>
                    <textarea id="body" name="body" required minlength="10" maxlength="5000" rows="6" class="{{ $field }}" placeholder="{{ __('Ceritakan tujuan video, jadwal, dan lokasi produksi.') }}"
                        @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body') }}</textarea>
                    @error('body')<p id="body-error" class="mt-1 text-sm text-[#b42318]">{{ $message }}</p>@enderror
                </div>
                @if ($turnstile)
                    <div class="sm:col-span-2"><div class="cf-turnstile" data-sitekey="{{ $turnstile }}" data-action="contact" data-language="id"></div></div>
                @endif
                <div class="flex flex-wrap items-center gap-4 sm:col-span-2" x-data="{ busy: false }">
                    <button type="submit" class="btn-primary" @click="setTimeout(() => busy = true)" :disabled="busy">
                        <span x-show="!busy">{{ __('Kirim pesan') }}</span>
                        <span x-show="busy" x-cloak>{{ __('Mengirim…') }}</span>
                    </button>
                    <p class="text-sm text-muted">{{ __('Data Anda hanya dipakai untuk membalas pesan ini.') }} <a href="{{ route('privacy') }}" class="underline underline-offset-2 hover:text-brand-blue">{{ __('Kebijakan Privasi') }}</a></p>
                </div>
            </form>
        </section>

        <aside aria-labelledby="info-title" class="lg:pt-2">
            <div class="on-dark rounded-card bg-brand-blue p-7 text-white sm:p-8">
                <h2 id="info-title" class="font-display text-2xl font-semibold">{{ $info?->title ?? __('Kontak') }}</h2>
                <ul class="mt-6 grid gap-4">
                    @if ($wa)
                        <li><a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-accent w-full"><x-glyph name="whatsapp" class="size-5" /> {{ __('Chat WhatsApp') }}</a></li>
                    @endif
                    @if ($e = setting('contact.email'))
                        <li><a href="mailto:{{ $e }}" class="flex min-h-11 items-center gap-3 break-all hover:underline"><x-glyph name="mail" class="size-5 text-orange-soft" />{{ $e }}</a></li>
                    @endif
                    @if ($p = setting('contact.phone'))
                        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $p) }}" class="flex min-h-11 items-center gap-3 hover:underline"><x-glyph name="phone" class="size-5 text-orange-soft" />{{ $p }}</a></li>
                    @endif
                    @if ($a = setting('contact.address'))
                        <li class="flex gap-3"><x-glyph name="map-pin" class="mt-0.5 size-5 text-orange-soft" /><span>{{ $a }}</span></li>
                    @endif
                    @if ($h = setting('contact.hours'))
                        <li class="flex gap-3"><x-glyph name="clock" class="mt-0.5 size-5 text-orange-soft" /><span>{{ $h }}</span></li>
                    @endif
                </ul>
                @if ($socials = \App\Support\Links::socials())
                    <ul class="mt-6 flex flex-wrap gap-2 border-t border-white/20 pt-6">
                        @foreach ($socials as $key => $s)
                            <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener" class="flex size-11 items-center justify-center rounded-full bg-white/12 hover:bg-white/20" aria-label="{{ $s['label'] }}"><x-glyph :name="$key" class="size-5" /></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @php $map = setting('contact.map_embed'); $mapSrc = $map && preg_match('~^https://(www\.)?google\.com/maps/embed\?~', $map) ? $map : null; @endphp
            @if ($mapSrc)
                <div class="mt-4 overflow-hidden rounded-card" style="aspect-ratio: 4 / 3">
                    <iframe src="{{ $mapSrc }}" title="{{ __('Peta lokasi Impresia') }}" class="size-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" width="600" height="450"></iframe>
                </div>
            @elseif ($mapsLink = \App\Support\Links::mapsSearch(setting('contact.address')))
                <a href="{{ $mapsLink }}" target="_blank" rel="noopener" class="btn-outline mt-4 w-full"><x-glyph name="map-pin" class="size-5" /> {{ __('Buka lokasi di Google Maps') }}</a>
            @endif
        </aside>
    </main>
</x-layouts.site>
