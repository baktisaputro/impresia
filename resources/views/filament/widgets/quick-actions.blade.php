@php
    $links = [
        ['Tambah portofolio', \App\Filament\Resources\Projects\ProjectResource::getUrl('create'), 'heroicon-o-film'],
        ['Unggah media', \App\Filament\Resources\Media\MediaResource::getUrl('create'), 'heroicon-o-arrow-up-tray'],
        ['Ubah Beranda', \App\Filament\Resources\Pages\PageResource::getUrl('edit', ['record' => \App\Models\Page::bySlug('home') ?? 1]), 'heroicon-o-home'],
        ['Lihat situs', url('/'), 'heroicon-o-arrow-top-right-on-square'],
    ];
@endphp
<x-filament-widgets::widget>
    <div style="display:flex;flex-wrap:wrap;gap:.75rem">
        @foreach ($links as [$label, $url, $icon])
            <x-filament::button tag="a" :href="$url" :icon="$icon" color="gray" :target="str_starts_with($url, url('/admin')) ? null : '_blank'">
                {{ $label }}
            </x-filament::button>
        @endforeach
    </div>
</x-filament-widgets::widget>
