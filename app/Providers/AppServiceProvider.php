<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Client;
use App\Models\Media;
use App\Models\Page;
use App\Models\ProgressUpdate;
use App\Models\Project;
use App\Models\ProjectMedia;
use App\Models\ProjectProgress;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Observers\ContentObserver;
use App\Support\SettingsRepository;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingsRepository::class);
    }

    public function boot(): void
    {
        // Unggahan sementara Livewire (pustaka media): ikuti batas video di config/media.php, bukan bawaan 12 MB.
        config([
            'livewire.temporary_file_upload.rules' => ['required', 'file', 'max:'.config('media.max_video_kb')],
            'livewire.temporary_file_upload.max_upload_time' => 15,
        ]);

        foreach ([Media::class, Page::class, Section::class, SectionItem::class, Category::class, Client::class, Project::class,
            ProjectMedia::class, ProjectProgress::class, ProgressUpdate::class, Service::class, Testimonial::class, Setting::class] as $model) {
            $model::observe(ContentObserver::class);
        }

        // Formulir kontak: batasi spam (per menit + per jam per IP).
        RateLimiter::for('contact', function (Request $request) {
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(max(1, (int) config('impresia.contact_rate_per_minute', 1)))->by('m:'.$ip),
                Limit::perHour(max(1, (int) config('impresia.contact_rate_per_hour', 3)))->by('h:'.$ip),
            ];
        });
    }
}
