<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Testimonials\Pages\ManageTestimonials;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'testimoni';

    protected static ?string $pluralModelLabel = 'Testimoni';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Text::make('Masukkan hanya testimoni asli yang sudah diizinkan klien untuk dipublikasikan. Section testimoni di Beranda muncul otomatis bila ada minimal satu yang tampil.')
                ->color('warning'),
            TextInput::make('name')->label('Nama')->required()->maxLength(120),
            TextInput::make('position')->label('Jabatan')->maxLength(120),
            TextInput::make('company')->label('Instansi / perusahaan')->maxLength(120),
            Textarea::make('quote')->label('Kutipan')->required()->rows(4)->maxLength(1000),
            Select::make('rating')->label('Rating (opsional)')->options([5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']),
            MediaPicker::make('photo_media_id', 'image')->label('Foto (opsional)'),
            Toggle::make('is_visible')->label('Tampil di situs')->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->emptyStateHeading('Belum ada testimoni')
            ->emptyStateDescription('Section testimoni tidak tampil di situs sampai ada testimoni asli.')
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->description(fn (Testimonial $r) => trim($r->position.' '.$r->company)),
                TextColumn::make('quote')->label('Kutipan')->limit(80)->wrap(),
                ToggleColumn::make('is_visible')->label('Tampil'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTestimonials::route('/')];
    }
}
