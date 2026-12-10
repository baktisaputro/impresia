<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use App\Filament\Forms\MediaPicker;
use App\Models\ProgressUpdate;
use App\Models\Project;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Linimasa progres proyek berjalan. Persen terbaru juga memperbarui progres utama proyek. */
class UpdatesRelationManager extends RelationManager
{
    protected static string $relationship = 'updates';

    protected static ?string $title = 'Pembaruan progres';

    protected static ?string $modelLabel = 'pembaruan';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        /** @var Project $ownerRecord */
        return $ownerRecord->isOngoing() || $ownerRecord->updates()->exists();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('date')->label('Tanggal')->required()->default(now())->native(false),
            TextInput::make('percent')->label('Progres (%)')->numeric()->minValue(0)->maxValue(100)->suffix('%')
                ->helperText('Bila diisi, progres utama proyek ikut diperbarui.'),
            Textarea::make('note')->label('Catatan')->rows(3)->maxLength(1000)->columnSpanFull(),
            MediaPicker::make('media_id')->label('Foto / video (opsional)')->columnSpanFull(),
            Toggle::make('is_visible')->label('Tampil di situs')->default(true),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        $sync = function (ProgressUpdate $record): void {
            if ($record->percent !== null && $record->project->updates()->latest('date')->latest('id')->first()?->is($record)) {
                $record->project->progress()->updateOrCreate([], ['percent' => $record->percent]);
            }
        };

        return $table
            ->defaultSort('date', 'desc')
            ->columns([
                TextColumn::make('date')->label('Tanggal')->date('j M Y'),
                TextColumn::make('percent')->label('Progres')->suffix('%'),
                TextColumn::make('note')->label('Catatan')->limit(80)->wrap(),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->headerActions([CreateAction::make()->after($sync)])
            ->recordActions([EditAction::make()->after($sync), DeleteAction::make()]);
    }
}
