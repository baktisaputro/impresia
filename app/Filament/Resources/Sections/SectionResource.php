<?php

namespace App\Filament\Resources\Sections;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Sections\Pages\EditSection;
use App\Models\Section;
use App\Support\SectionRegistry;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Livewire\Component;

/**
 * Form section dibentuk dari SectionRegistry: hanya kolom yang dipakai section itu yang muncul.
 * Tidak tampil di navigasi; dibuka dari Halaman > Section.
 */
class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $modelLabel = 'section';

    public static function definition(?Section $section): array
    {
        return $section ? (SectionRegistry::definition($section->page->slug, $section->key) ?? []) : [];
    }

    private static function has(string $field): \Closure
    {
        return fn (?Section $record) => in_array($field, self::definition($record)['fields'] ?? [], true);
    }

    private static function itemHas(string $field): \Closure
    {
        return fn (Component $livewire) => in_array($field, self::definition($livewire->getRecord())['item_fields'] ?? [], true);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Text::make(fn (?Section $record) => self::definition($record)['help'] ?? '')
                ->visible(fn (?Section $record) => filled(self::definition($record)['help'] ?? null))->columnSpanFull(),
            SchemaSection::make('Isi')->schema([
                Textarea::make('title')->label('Judul')->rows(2)->maxLength(255)->visible(self::has('title'))
                    ->helperText('Bungkus kata dengan *bintang* untuk warna aksen, mis. "Kami mengubah ide menjadi *cerita visual*".'),
                Textarea::make('subtitle')->label('Subjudul')->rows(2)->maxLength(500)->visible(self::has('subtitle')),
                RichEditor::make('body')->label('Teks')->visible(self::has('body'))
                    ->toolbarButtons([['bold', 'italic', 'link'], ['h3', 'bulletList', 'orderedList'], ['undo', 'redo']]),
                Repeater::make('buttons')->label('Tombol')->visible(self::has('buttons'))->maxItems(2)->reorderable()
                    ->addActionLabel('Tambah tombol')->columns(2)
                    ->helperText('Tombol pertama tampil sebagai tombol utama. Tulis {whatsapp} di URL untuk membuka chat WhatsApp.')
                    ->schema([
                        TextInput::make('label')->label('Teks tombol')->required()->maxLength(40),
                        TextInput::make('url')->label('Tujuan')->required()->maxLength(255)->placeholder('/portfolio atau {whatsapp}'),
                    ]),
                MediaPicker::make('media_id')->label('Media')->visible(self::has('media')),
                Toggle::make('is_visible')->label('Tampil di situs'),
            ]),
            SchemaSection::make(fn (?Section $record) => self::definition($record)['items'] ?? 'Item')
                ->visible(fn (?Section $record) => filled(self::definition($record)['items'] ?? null))
                ->schema([
                    Repeater::make('items')->hiddenLabel()->relationship('items')->orderColumn('sort_order')->reorderable()
                        ->collapsible()->cloneable()->addActionLabel('Tambah item')
                        ->itemLabel(fn (array $state) => $state['title'] ?? $state['value'] ?? null)
                        ->columns(2)
                        ->schema([
                            TextInput::make('value')->label('Angka / tahun')->maxLength(60)->visible(self::itemHas('value')),
                            TextInput::make('title')->label('Judul')->maxLength(255)->visible(self::itemHas('title')),
                            Textarea::make('description')->label('Deskripsi')->rows(2)->maxLength(1000)->visible(self::itemHas('description'))->columnSpanFull(),
                            Select::make('icon')->label('Ikon')->options(SectionRegistry::icons())->visible(self::itemHas('icon')),
                            MediaPicker::make('media_id', 'image')->label('Foto')->visible(self::itemHas('media')),
                            Toggle::make('is_visible')->label('Tampil')->default(true),
                        ]),
                ]),
        ])->columns(1);
    }

    public static function getPages(): array
    {
        return ['edit' => EditSection::route('/{record}/edit')];
    }
}
