<?php

namespace App\Filament\Widgets;

use App\Enums\MessageStatus;
use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Pesan terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Message::query()->latest()->limit(5))
            ->paginated(false)
            ->emptyStateHeading('Belum ada pesan')
            ->columns([
                TextColumn::make('created_at')->label('Masuk')->since(),
                TextColumn::make('name')->label('Nama')->description(fn (Message $r) => $r->company),
                TextColumn::make('service')->label('Layanan')->placeholder('-'),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (MessageStatus $state) => $state->label())
                    ->color(fn (MessageStatus $state) => $state->color()),
            ])
            ->recordUrl(fn (Message $r) => MessageResource::getUrl('view', ['record' => $r]));
    }
}
