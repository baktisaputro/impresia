<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Enums\ProjectStatus;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),
            ...collect(ProjectStatus::cases())->mapWithKeys(fn (ProjectStatus $s) => [
                $s->value => Tab::make($s->label())->modifyQueryUsing(fn (Builder $query) => $query->where('status', $s)),
            ])->all(),
        ];
    }
}
