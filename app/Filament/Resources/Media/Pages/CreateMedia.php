<?php

namespace App\Filament\Resources\Media\Pages;

use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Media\MediaResource;
use App\Models\Media;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

/** Unggah banyak berkas sekaligus (judul & teks alternatif dipakai untuk semua) atau tempel satu URL YouTube/Vimeo. */
class CreateMedia extends CreateRecord
{
    protected static string $resource = MediaResource::class;

    protected static bool $canCreateAnother = false;

    public function form(Schema $schema): Schema
    {
        return $schema->components(MediaPicker::createForm('any', multiple: true))->columns(1);
    }

    protected function handleRecordCreation(array $data): Model
    {
        return Media::query()->findOrFail(MediaPicker::create($data));
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
