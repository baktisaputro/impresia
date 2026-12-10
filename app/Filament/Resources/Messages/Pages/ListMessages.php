<?php

namespace App\Filament\Resources\Messages\Pages;

use App\Filament\Resources\Messages\MessageResource;
use App\Models\Message;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListMessages extends ListRecords
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')->label('Ekspor CSV')->icon(Heroicon::OutlinedArrowDownTray)->color('gray')
                ->action(fn () => $this->exportCsv()),
        ];
    }

    /** CSV dengan BOM UTF-8 dan pemisah titik koma agar langsung terbaca rapi di Excel berbahasa Indonesia. */
    public function exportCsv(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Nama', 'Instansi', 'Email', 'Telepon', 'Layanan', 'Anggaran', 'Status', 'Pesan', 'Catatan'], ';');
            Message::query()->latest()->lazy()->each(function (Message $m) use ($out) {
                $row = [$m->created_at->format('Y-m-d H:i'), $m->name, $m->company, $m->email, $m->phone, $m->service, $m->budget,
                    $m->status->label(), $m->body, $m->note];
                // Cegah injeksi formula spreadsheet.
                fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v, $row), ';');
            });
            fclose($out);
        }, 'pesan-masuk-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
