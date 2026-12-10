<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Pages\RelationManagers\SectionsRelationManager;
use App\Filament\Support\PublicUrl;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Halaman tetap (Beranda, Tentang, ...). Tidak bisa ditambah/dihapus; isinya dikelola per section. */
class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'halaman';

    protected static ?string $pluralModelLabel = 'Halaman';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Judul & SEO')->description('Judul tab browser dan cuplikan di hasil pencarian Google.')->schema([
                TextInput::make('title')->label('Nama halaman')->required()->maxLength(255),
                TextInput::make('meta_title')->label('Judul SEO')->maxLength(70)->helperText('Kosongkan untuk memakai nama halaman. Ideal ≤ 60 karakter.'),
                Textarea::make('meta_description')->label('Deskripsi SEO')->rows(2)->maxLength(300)->helperText('Ideal 120–160 karakter.'),
                MediaPicker::make('og_image_id', 'image')->label('Gambar saat dibagikan (Open Graph)'),
            ])->columns(1)->collapsible(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->columns([
                TextColumn::make('title')->label('Halaman')->weight('medium'),
                TextColumn::make('slug')->label('Alamat')->formatStateUsing(fn (string $state) => parse_url(PublicUrl::page($state), PHP_URL_PATH) ?: '/')->color('gray'),
                TextColumn::make('sections_count')->counts('sections')->label('Section'),
                TextColumn::make('updated_at')->label('Diubah')->since(),
            ])
            ->recordActions([
                Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (Page $r) => PublicUrl::page($r->slug), shouldOpenInNewTab: true),
                EditAction::make()->label('Kelola'),
            ]);
    }

    public static function getRelations(): array
    {
        return [SectionsRelationManager::class];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ListPages::route('/'), 'edit' => EditPage::route('/{record}/edit')];
    }
}
