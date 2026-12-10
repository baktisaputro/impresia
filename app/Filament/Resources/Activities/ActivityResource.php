<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Concerns\SuperAdminOnly;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Models\User;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/** Log aktivitas (baca saja): siapa mengubah konten apa dan kapan. */
class ActivityResource extends Resource
{
    use SuperAdminOnly;

    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'aktivitas';

    protected static ?string $pluralModelLabel = 'Log Aktivitas';

    protected static ?string $slug = 'activity-log';

    public const EVENTS = ['created' => 'Dibuat', 'updated' => 'Diubah', 'deleted' => 'Dihapus'];

    public static function subjectLabel(?string $type): string
    {
        return ['Project' => 'Portofolio', 'Page' => 'Halaman', 'Section' => 'Section', 'SectionItem' => 'Item section', 'Service' => 'Layanan',
            'Client' => 'Klien', 'Testimonial' => 'Testimoni', 'Category' => 'Kategori', 'Media' => 'Media', 'Setting' => 'Pengaturan',
            'User' => 'Pengguna', 'ProjectProgress' => 'Progres', 'ProgressUpdate' => 'Pembaruan progres', 'Message' => 'Pesan',
        ][class_basename((string) $type)] ?? class_basename((string) $type);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('created_at')->label('Waktu')->dateTime('j M Y, H:i:s'),
            TextEntry::make('causer.name')->label('Oleh')->placeholder('Sistem'),
            TextEntry::make('event')->label('Aksi')->formatStateUsing(fn (?string $state) => self::EVENTS[$state] ?? $state),
            TextEntry::make('subject_type')->label('Data')->formatStateUsing(fn (?string $state, Activity $r) => self::subjectLabel($state).' #'.$r->subject_id),
            KeyValueEntry::make('properties.attributes')->label('Nilai baru')->columnSpanFull()
                ->state(fn (Activity $r) => collect($r->properties['attributes'] ?? [])->map(fn ($v) => is_scalar($v) || $v === null ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE))->all()),
            KeyValueEntry::make('properties.old')->label('Nilai lama')->columnSpanFull()
                ->state(fn (Activity $r) => collect($r->properties['old'] ?? [])->map(fn ($v) => is_scalar($v) || $v === null ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE))->all())
                ->visible(fn (Activity $r) => filled($r->properties['old'] ?? null)),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Waktu')->dateTime('j M Y, H:i')->sortable(),
                TextColumn::make('causer.name')->label('Oleh')->placeholder('Sistem'),
                TextColumn::make('event')->label('Aksi')->badge()->formatStateUsing(fn (?string $state) => self::EVENTS[$state] ?? $state)
                    ->color(fn (?string $state) => match ($state) {
                        'created' => 'success', 'deleted' => 'danger', default => 'gray'
                    }),
                TextColumn::make('subject_type')->label('Data')->formatStateUsing(fn (?string $state, Activity $r) => self::subjectLabel($state).' #'.$r->subject_id),
            ])
            ->filters([
                SelectFilter::make('event')->label('Aksi')->options(self::EVENTS),
                SelectFilter::make('causer_id')->label('Oleh')->options(fn () => User::query()->orderBy('name')->pluck('name', 'id')->all()),
            ])
            ->recordActions([ViewAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ListActivities::route('/')];
    }
}
