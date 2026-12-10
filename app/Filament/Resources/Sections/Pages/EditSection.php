<?php

namespace App\Filament\Resources\Sections\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Sections\SectionResource;
use App\Filament\Support\PublicUrl;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditSection extends EditRecord
{
    protected static string $resource = SectionResource::class;

    public function getTitle(): string
    {
        return (SectionResource::definition($this->record)['label'] ?? $this->record->key).' · '.$this->record->page->title;
    }

    public function getBreadcrumbs(): array
    {
        return [
            PageResource::getUrl('index') => 'Halaman',
            PageResource::getUrl('edit', ['record' => $this->record->page]) => $this->record->page->title,
            'Ubah section',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')
                ->url(fn () => PublicUrl::page($this->record->page->slug), shouldOpenInNewTab: true),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return PageResource::getUrl('edit', ['record' => $this->record->page]);
    }
}
