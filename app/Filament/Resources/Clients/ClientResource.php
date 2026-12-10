<?php

namespace App\Filament\Resources\Clients;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Clients\Pages\ManageClients;
use App\Models\Client;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'klien';

    protected static ?string $pluralModelLabel = 'Klien';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama instansi / perusahaan')->required()->maxLength(120),
            MediaPicker::make('logo_media_id', 'image', allowSvg: true)->label('Logo')
                ->helperText('Opsional. Tanpa logo, nama klien tampil sebagai teks di Beranda.'),
            TextInput::make('url')->label('Situs web')->url()->maxLength(255),
            Toggle::make('is_visible')->label('Tampil di situs')->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('logo')->label('Logo')->getStateUsing(fn (Client $r) => $r->logo?->previewUrl(400))->height(32),
                TextColumn::make('name')->label('Nama')->searchable(),
                TextColumn::make('projects_count')->counts('projects')->label('Portofolio'),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageClients::route('/')];
    }
}
