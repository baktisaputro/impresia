<?php

namespace App\Filament\Widgets;

use App\Enums\ProjectStatus;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class OngoingProjects extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Proyek berjalan';

    public function table(Table $table): Table
    {
        return $table
            ->query(Project::query()->where('status', ProjectStatus::Ongoing)->with(['progress', 'client'])->orderBy('sort_order'))
            ->paginated(false)
            ->emptyStateHeading('Tidak ada proyek berjalan')
            ->columns([
                TextColumn::make('title')->label('Proyek')->weight('medium')->description(fn (Project $r) => $r->client?->name),
                TextColumn::make('progress.percent')->label('Progres')->suffix('%')->placeholder('0%'),
                TextColumn::make('progress.stage')->label('Tahap')->formatStateUsing(fn ($state) => $state?->label()),
                TextColumn::make('progress.target_at')->label('Target')->date('j M Y')->placeholder('-'),
            ])
            ->recordUrl(fn (Project $r) => ProjectResource::getUrl('edit', ['record' => $r, 'tab' => 'progres::data::tab']));
    }
}
