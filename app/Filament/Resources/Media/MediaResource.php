<?php

namespace App\Filament\Resources\Media;

use App\Enums\MediaType;
use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Media\Pages\CreateMedia;
use App\Filament\Resources\Media\Pages\EditMedia;
use App\Filament\Resources\Media\Pages\ListMedia;
use App\Models\Media;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use UnitEnum;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Media';

    protected static ?string $modelLabel = 'media';

    protected static ?string $pluralModelLabel = 'Pustaka Media';

    protected static ?string $slug = 'media';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Html::make(fn (?Media $record) => $record ? view('filament.media-preview', ['media' => $record])->render() : ''),
                Text::make(fn (?Media $record) => $record ? 'Dipakai di: '.$record->usageLabel() : ''),
            ])->columnSpan(1),
            Section::make()->schema([
                TextInput::make('title')->label('Judul')->maxLength(255),
                TextInput::make('alt')->label('Teks alternatif')->maxLength(255)
                    ->required(fn (?Media $record) => $record?->isImage())
                    ->helperText('Wajib untuk gambar. Jelaskan isi gambar, bukan nama berkas.'),
                TextInput::make('caption')->label('Keterangan (opsional)')->maxLength(255),
                MediaPicker::make('poster_id', 'image')->label('Poster video')
                    ->helperText('Gambar yang tampil sebelum video diputar dan di ponsel. Wajib untuk video latar hero.')
                    ->visible(fn (?Media $record) => $record?->isVideo()),
                TextInput::make('duration')->label('Durasi (detik)')->numeric()->minValue(1)->maxValue(36000)
                    ->visible(fn (?Media $record) => ! $record?->isImage()),
            ])->columnSpan(1),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->contentGrid(['sm' => 2, 'lg' => 3, 'xl' => 4])
            ->paginated([12, 24, 48])
            ->columns([
                Stack::make([
                    ImageColumn::make('preview')->getStateUsing(fn (Media $r) => $r->previewUrl(400))
                        ->defaultImageUrl(asset('images/brand/impresia-icon.svg'))
                        ->imageHeight(150)->extraImgAttributes(['class' => 'w-full rounded-lg object-cover', 'style' => 'width:100%;object-fit:cover']),
                    TextColumn::make('title')->searchable(['title', 'alt'])->weight('medium')
                        ->getStateUsing(fn (Media $r) => $r->title ?: $r->alt ?: ($r->path ? basename($r->path) : $r->embed_url))->limit(40),
                    TextColumn::make('type')->badge()->formatStateUsing(fn (MediaType $state) => $state->label())
                        ->description(fn (Media $r) => trim(($r->width ? $r->width.'×'.$r->height.' · ' : '').($r->size ? Number::fileSize($r->size) : ''), ' ·')),
                ])->space(2),
            ])
            ->filters([
                SelectFilter::make('type')->label('Jenis')->options(MediaType::options()),
                TernaryFilter::make('missing_alt')->label('Teks alternatif')
                    ->trueLabel('Gambar tanpa teks alternatif')->falseLabel('Sudah lengkap')
                    ->queries(
                        true: fn (Builder $q) => $q->where('type', MediaType::Image)->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', '')),
                        false: fn (Builder $q) => $q->whereNotNull('alt')->where('alt', '!=', ''),
                    ),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMedia::route('/'),
            'create' => CreateMedia::route('/create'),
            'edit' => EditMedia::route('/{record}/edit'),
        ];
    }
}
