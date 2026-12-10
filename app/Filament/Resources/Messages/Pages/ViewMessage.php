<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Enums\MessageStatus;
use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if ($this->record->status === MessageStatus::New) {
            $this->record->update(['status' => MessageStatus::Read]);
        }
    }

    protected function getHeaderActions(): array
    {
        /** @var Message $m */
        $m = $this->record;
        $wa = $m->phone ? preg_replace('/\D/', '', preg_replace('/^0/', '62', trim($m->phone))) : null;

        return [
            Action::make('reply')->label('Balas email')->icon(Heroicon::OutlinedEnvelope)
                ->url('mailto:'.$m->email.'?subject='.rawurlencode('Re: Pertanyaan '.($m->service ?: 'produksi video').' - Impresia')),
            Action::make('whatsapp')->label('WhatsApp')->icon(Heroicon::OutlinedChatBubbleLeftEllipsis)->color('success')
                ->visible((bool) $wa)->url('https://wa.me/'.$wa, shouldOpenInNewTab: true),
            Action::make('status')->label('Status & catatan')->icon(Heroicon::OutlinedPencilSquare)->color('gray')
                ->fillForm(fn () => ['status' => $m->status->value, 'note' => $m->note])
                ->schema([
                    Select::make('status')->label('Status')->options(MessageStatus::options())->required(),
                    Textarea::make('note')->label('Catatan internal')->rows(4)->maxLength(2000),
                ])
                ->action(function (array $data) use ($m) {
                    $m->update($data);
                    $this->refreshFormData(['status', 'note']);
                })
                ->successNotificationTitle('Tersimpan'),
            DeleteAction::make(),
        ];
    }
}
