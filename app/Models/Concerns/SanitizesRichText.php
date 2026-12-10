<?php

namespace App\Models\Concerns;

use App\Support\RichText;

/**
 * Membersihkan kolom rich text (didaftarkan di $richText model) setiap kali disimpan,
 * apa pun sumbernya (admin, seeder, tinker).
 */
trait SanitizesRichText
{
    public static function bootSanitizesRichText(): void
    {
        static::saving(function ($model) {
            foreach ($model->richTextColumns() as $column) {
                if ($model->isDirty($column)) {
                    $model->{$column} = RichText::clean($model->{$column});
                }
            }
        });
    }

    /** @return array<int, string> */
    public function richTextColumns(): array
    {
        return property_exists($this, 'richText') ? $this->richText : ['body'];
    }
}
