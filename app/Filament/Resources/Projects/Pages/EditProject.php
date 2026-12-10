<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ProjectResource::markCompletedAction()->record($this->record)->after(fn () => $this->refreshFormData(['status'])),
            Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')
                ->url(fn () => route('portfolio.show', $this->record->slug), shouldOpenInNewTab: true)
                ->tooltip('Proyek draf atau tersembunyi menampilkan 404 untuk pengunjung.'),
            DeleteAction::make(),
        ];
    }
}
