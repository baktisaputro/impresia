<?php

namespace App\Models;

use App\Enums\ProgressStage;
use App\Enums\ProjectStatus;
use App\Models\Concerns\HasVisibility;
use App\Models\Concerns\LogsContentActivity;
use App\Models\Concerns\SanitizesRichText;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory, HasVisibility, LogsContentActivity, SanitizesRichText, Sortable;

    /** @var array<int, string> */
    protected array $richText = ['body', 'scope', 'credits'];

    protected $fillable = [
        'title', 'slug', 'client_id', 'category_id', 'year', 'summary', 'body', 'scope', 'credits',
        'cover_media_id', 'main_media_id', 'status', 'is_featured', 'is_visible', 'show_on_home', 'sort_order',
        'meta_title', 'meta_description', 'og_image_id', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
            'show_on_home' => 'boolean',
            'published_at' => 'datetime',
            'year' => 'integer',
        ];
    }

    /** Proyek yang boleh tampil di situs publik: terlihat dan bukan draf. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->visible()->where('status', '!=', ProjectStatus::Draft->value);
    }

    public function scopeOngoing(Builder $query): Builder
    {
        return $query->where('status', ProjectStatus::Ongoing->value);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function mainMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'main_media_id');
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public function gallery(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'project_media')->withPivot('sort_order')->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(ProjectMedia::class)->orderBy('sort_order');
    }

    public function progress(): HasOne
    {
        return $this->hasOne(ProjectProgress::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProgressUpdate::class)->orderByDesc('date')->orderByDesc('id');
    }

    public function isOngoing(): bool
    {
        return $this->status === ProjectStatus::Ongoing;
    }

    /** Nama klien untuk publik; disembunyikan bila opsi hide_client aktif pada proyek berjalan. */
    public function publicClientName(): ?string
    {
        if ($this->isOngoing() && $this->progress?->hide_client) {
            return null;
        }

        return $this->client?->name;
    }

    /** Media untuk kartu: cover, lalu video utama. */
    public function cardMedia(): ?Media
    {
        return $this->cover ?? $this->mainMedia;
    }

    /** "Tandai Selesai": status completed, persen 100, tahap selesai. */
    public function markCompleted(): void
    {
        $this->update(['status' => ProjectStatus::Completed]);
        $this->progress()->updateOrCreate([], ['percent' => 100, 'stage' => ProgressStage::Done]);
    }
}
