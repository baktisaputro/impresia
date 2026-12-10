<?php

namespace App\Filament\Widgets;

use App\Enums\MediaType;
use App\Enums\MessageStatus;
use App\Enums\ProjectStatus;
use App\Filament\Resources\Media\MediaResource;
use App\Filament\Resources\Messages\MessageResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Media;
use App\Models\Message;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $newMessages = Message::query()->where('status', MessageStatus::New)->count();
        $missingAlt = Media::query()->where('type', MediaType::Image)->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count();

        return [
            Stat::make('Portofolio tayang', Project::query()->published()->count())
                ->description(Project::query()->where('status', '!=', ProjectStatus::Draft)->where('is_visible', false)->count().' tersembunyi')
                ->url(ProjectResource::getUrl('index')),
            Stat::make('Proyek berjalan', Project::query()->where('status', ProjectStatus::Ongoing)->count())
                ->url(ProjectResource::getUrl('index', ['tab' => ProjectStatus::Ongoing->value])),
            Stat::make('Pesan baru', $newMessages)
                ->description($newMessages ? 'Belum dibaca' : 'Semua sudah dibaca')
                ->color($newMessages ? 'warning' : 'gray')
                ->url(MessageResource::getUrl('index')),
            Stat::make('Pustaka media', Media::query()->count())
                ->description($missingAlt ? $missingAlt.' gambar tanpa teks alternatif' : 'Teks alternatif lengkap')
                ->color($missingAlt ? 'warning' : 'gray')
                ->url(MediaResource::getUrl('index')),
        ];
    }
}
