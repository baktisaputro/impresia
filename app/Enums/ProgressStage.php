<?php

namespace App\Enums;

enum ProgressStage: string
{
    case PreProduction = 'pre_production';
    case Production = 'production';
    case PostProduction = 'post_production';
    case ClientReview = 'client_review';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::PreProduction => 'Pra-produksi',
            self::Production => 'Produksi',
            self::PostProduction => 'Pasca-produksi',
            self::ClientReview => 'Review klien',
            self::Done => 'Selesai',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $c) => [$c->value => $c->label()])->all();
    }
}
