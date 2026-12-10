<?php

namespace App\Filament\Resources\Messages;

use App\Enums\MessageStatus;
use App\Filament\Resources\Messages\Pages\ListMessages;
use App\Filament\Resources\Messages\Pages\ViewMessage;
use App\Models\Message;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use UnitEnum;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Kotak Masuk';

    protected static ?string $modelLabel = 'pesan';

    protected static ?string $pluralModelLabel = 'Pesan Masuk';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        $count = Message::query()->where('status', MessageStatus::New)->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pesan baru belum dibaca';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Pesan')->columnSpan(2)->schema([
                TextEntry::make('body')->hiddenLabel()->prose()->formatStateUsing(fn (string $state) => nl2br(e($state)))->html(),
            ]),
            Section::make('Pengirim')->columnSpan(1)->schema([
                TextEntry::make('name')->label('Nama'),
                TextEntry::make('company')->label('Instansi')->placeholder('-'),
                TextEntry::make('email')->label('Email')->copyable()->url(fn (Message $r) => 'mailto:'.$r->email),
                TextEntry::make('phone')->label('WhatsApp / telepon')->placeholder('-')->copyable(),
                TextEntry::make('service')->label('Layanan')->placeholder('-'),
                TextEntry::make('budget')->label('Anggaran')->placeholder('-'),
                TextEntry::make('created_at')->label('Masuk')->dateTime('j M Y, H:i'),
                TextEntry::make('status')->label('Status')->badge()->formatStateUsing(fn (MessageStatus $state) => $state->label())
                    ->color(fn (MessageStatus $state) => $state->color()),
                TextEntry::make('note')->label('Catatan internal')->placeholder('Belum ada catatan'),
            ]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada pesan')
            ->emptyStateDescription('Pesan dari formulir Kontak akan muncul di sini.')
            ->recordClasses(fn (Message $r) => $r->status === MessageStatus::New ? 'font-semibold' : null)
            ->columns([
                TextColumn::make('created_at')->label('Masuk')->dateTime('j M Y, H:i')->sortable(),
                TextColumn::make('name')->label('Nama')->searchable(['name', 'email', 'company'])->description(fn (Message $r) => $r->company),
                TextColumn::make('service')->label('Layanan')->placeholder('-')->toggleable(),
                TextColumn::make('body')->label('Pesan')->limit(60)->color('gray'),
                TextColumn::make('status')->label('Status')->badge()->formatStateUsing(fn (MessageStatus $state) => $state->label())
                    ->color(fn (MessageStatus $state) => $state->color()),
            ])
            ->filters([SelectFilter::make('status')->label('Status')->options(MessageStatus::options())])
            ->recordActions([ViewAction::make()->label('Buka')])
            ->toolbarActions([BulkActionGroup::make([
                BulkAction::make('markFollowed')->label('Tandai sudah ditindaklanjuti')->icon(Heroicon::OutlinedCheck)
                    ->action(fn (Collection $records) => $records->each->update(['status' => MessageStatus::FollowedUp]))
                    ->deselectRecordsAfterCompletion(),
                DeleteBulkAction::make(),
            ])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListMessages::route('/'), 'view' => ViewMessage::route('/{record}')];
    }
}
