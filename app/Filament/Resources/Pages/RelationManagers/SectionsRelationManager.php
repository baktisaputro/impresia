<?php

namespace App\Filament\Resources\Pages\RelationManagers;

use App\Filament\Resources\Sections\SectionResource;
use App\Models\Section;
use App\Support\SectionRegistry;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

/** Daftar section satu halaman: seret untuk mengurutkan, toggle untuk menampilkan/menyembunyikan, Ubah untuk isi. */
class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Section';

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')->defaultSort('sort_order')->paginated(false)
            ->description('Seret untuk mengubah urutan tampil. Section tersembunyi tidak muncul di situs.')
            ->columns([
                TextColumn::make('key')->label('Section')->weight('medium')
                    ->formatStateUsing(fn (string $state, Section $r) => SectionRegistry::definition($this->getOwnerRecord()->slug, $state)['label'] ?? $state),
                TextColumn::make('title')->label('Judul')->limit(60)->color('gray')->formatStateUsing(fn (?string $state) => str_replace('*', '', (string) $state)),
                TextColumn::make('items_count')->counts('items')->label('Item'),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->recordActions([
                Action::make('edit')->label('Ubah isi')->icon(Heroicon::OutlinedPencilSquare)
                    ->url(fn (Section $r) => SectionResource::getUrl('edit', ['record' => $r])),
            ])
            ->recordUrl(fn (Section $r) => SectionResource::getUrl('edit', ['record' => $r]));
    }
}
