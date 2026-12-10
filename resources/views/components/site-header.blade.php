@props(['dark' => true])
{{-- Navbar di dalam kartu hero. Desktop: menu dalam pil; ponsel: tombol "Menu" membuka <dialog> (Escape menutup). --}}
@php
    $repo = app(\App\Support\SettingsRepository::class);
    $logo = $repo->logoUrl($dark);
    $name = setting('site.name', 'Impresia');
@endphp
<header class="relative z-20" x-data="{ open() { $refs.menu.showModal() }, close() { $refs.menu.close() } }">
    <div class="flex items-center justify-between gap-4 px-4 pt-4 sm:px-6 sm:pt-5 lg:px-8">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center" aria-label="{{ $name }}, {{ __('ke beranda') }}">
            <img src="{{ $logo }}" alt="{{ $name }}" width="176" height="38" class="h-8 w-auto sm:h-9">
        </a>

        <nav aria-label="{{ __('Menu utama') }}" class="hidden lg:block">
            <ul class="flex items-center gap-1 rounded-full {{ $dark ? 'bg-white/12' : 'bg-surface' }} p-1">
                @foreach (\App\Support\Links::nav() as $item)
                    @php $active = request()->routeIs($item['route']) || ($item['route'] === 'portfolio.index' && request()->routeIs('portfolio.*')); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                            class="inline-flex min-h-10 items-center rounded-full px-4 text-sm font-medium transition-colors
                                {{ $active ? ($dark ? 'bg-white text-brand-blue' : 'bg-brand-blue text-white') : ($dark ? 'text-white hover:bg-white/15' : 'text-ink hover:bg-white') }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('contact') }}" class="{{ $dark ? 'btn-light' : 'btn-primary' }} hidden sm:inline-flex">{{ __('Hubungi Kami') }}</a>
            <button type="button" @click="open()" class="btn {{ $dark ? 'bg-white/12 text-white hover:bg-white/20' : 'bg-surface text-ink hover:bg-line' }} lg:hidden" aria-haspopup="dialog">
                <x-glyph name="menu" class="size-5" /> {{ __('Menu') }}
            </button>
        </div>
    </div>

    <dialog x-ref="menu" @click.self="close()" aria-label="{{ __('Menu utama') }}"
        class="m-0 ml-auto h-dvh max-h-none w-[min(100vw,24rem)] max-w-none bg-white p-0 text-ink backdrop:bg-ink/60 lg:hidden">
        <div class="flex h-full flex-col p-5">
            <div class="flex items-center justify-between">
                <img src="{{ $repo->logoUrl(false) }}" alt="{{ $name }}" width="176" height="38" class="h-8 w-auto">
                <button type="button" @click="close()" class="btn bg-surface text-ink hover:bg-line">
                    <x-glyph name="close" class="size-5" /> {{ __('Tutup') }}
                </button>
            </div>
            <nav aria-label="{{ __('Menu utama') }}" class="mt-8">
                <ul class="grid gap-1">
                    @foreach (\App\Support\Links::nav() as $item)
                        @php $active = request()->routeIs($item['route']) || ($item['route'] === 'portfolio.index' && request()->routeIs('portfolio.*')); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                                class="flex min-h-12 items-center rounded-xl px-4 font-display text-xl font-semibold {{ $active ? 'bg-brand-blue text-white' : 'hover:bg-surface' }}">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
            <div class="mt-auto grid gap-2">
                @if ($wa = \App\Support\Links::whatsapp())
                    <a href="{{ $wa }}" class="btn-accent" rel="noopener" target="_blank"><x-glyph name="whatsapp" class="size-5" /> {{ __('Chat WhatsApp') }}</a>
                @endif
                <a href="{{ route('contact') }}" class="btn-primary">{{ __('Hubungi Kami') }}</a>
            </div>
        </div>
    </dialog>
</header>
