<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Filament\Support\PublicUrl;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')
                ->url(fn () => PublicUrl::page($this->record->slug), shouldOpenInNewTab: true),
        ];
    }
}
