<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Saklar Tampil/Sembunyi. Query publik selalu lewat scope visible(). */
trait HasVisibility
{
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('is_visible'), true);
    }
}
