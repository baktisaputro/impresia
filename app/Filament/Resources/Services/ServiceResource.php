<?php

namespace App\Filament\Resources\Services;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Service;
use App\Support\SectionRegistry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedVideoCamera;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'layanan';

    protected static ?string $pluralModelLabel = 'Layanan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama layanan')->required()->maxLength(120)->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
            TextInput::make('slug')->label('Slug (penanda di halaman Layanan)')->required()->alphaDash()->maxLength(120)->unique(ignoreRecord: true),
            Select::make('icon')->label('Ikon')->options(SectionRegistry::icons()),
            Select::make('category_id')->label('Kategori portofolio terkait')->relationship('category', 'name')
                ->helperText('Contoh karya dari kategori ini tampil di bawah layanan.'),
            Textarea::make('summary')->label('Ringkasan')->rows(3)->maxLength(400)->columnSpanFull(),
            RichEditor::make('body')->label('Uraian (opsional)')->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']])->columnSpanFull(),
            Repeater::make('deliverables')->label('Yang klien terima')->simple(TextInput::make('item')->required()->maxLength(160))
                ->addActionLabel('Tambah poin')->reorderable()->columnSpanFull(),
            MediaPicker::make('media_id')->label('Foto / video')->columnSpanFull(),
            Toggle::make('is_visible')->label('Tampil di situs')->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('summary')->label('Ringkasan')->limit(70)->color('gray'),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->recordActions([
                Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')
                    ->url(fn (Service $r) => route('services').'#'.$r->slug, shouldOpenInNewTab: true),
                EditAction::make()->slideOver(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
