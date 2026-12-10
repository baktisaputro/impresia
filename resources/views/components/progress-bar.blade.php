@props(['percent' => 0, 'stage' => null, 'hidePercent' => false, 'dark' => false])
{{-- Bar progres proyek berjalan: isi oranye, label persen + tahap dalam teks (bukan warna saja). --}}
@php $p = max(0, min(100, (int) $percent)); @endphp
<div {{ $attributes }}>
    <div class="flex items-baseline justify-between gap-3 text-sm">
        <span class="font-medium {{ $dark ? 'text-on-blue' : 'text-muted' }}">{{ $stage ?? __('Progres') }}</span>
        @unless ($hidePercent)
            <span class="font-display font-semibold {{ $dark ? 'text-white' : 'text-ink' }}">{{ $p }}%</span>
        @endunless
    </div>
    @unless ($hidePercent)
        <div class="mt-2 h-2 overflow-hidden rounded-full {{ $dark ? 'bg-white/20' : 'bg-line' }}" role="progressbar" aria-valuenow="{{ $p }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ __('Progres proyek') }}">
            <div class="h-full rounded-full bg-brand-orange" style="width: {{ $p }}%"></div>
        </div>
    @endunless
</div>
