<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Support\LocalAvatarProvider;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile(isSimple: false)
            // 2FA opsional (aplikasi authenticator); tiap pengguna mengaktifkan sendiri di Profil.
            ->multiFactorAuthentication([AppAuthentication::make()->recoverable()])
            ->passwordReset()
            ->brandName('Impresia')
            ->brandLogo(fn () => asset('images/logo-placeholder.svg'))
            ->darkModeBrandLogo(fn () => asset('images/logo-placeholder-light.svg'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.svg'))
            // Biru brand sebagai warna utama panel (docs/DESIGN.md); oranye untuk peringatan/aksen.
            ->colors([
                // Skala manual: shade 600 = #0047AB (biru brand) agar tombol utama berwarna brand dengan teks putih (kontras 8.4:1).
                // Color::hex() menghasilkan skala yang shade 600-nya jauh lebih terang dari warna brand, sehingga tombol tampil pucat.
                'primary' => [50 => '#EEF4FC', 100 => '#D9E6F8', 200 => '#B3CCF0', 300 => '#7FA8E3', 400 => '#3F7AD0', 500 => '#1A5DBE',
                    600 => '#0047AB', 700 => '#00398C', 800 => '#00337A', 900 => '#002A63', 950 => '#001A40'],
                'warning' => Color::hex('#F26B1D'),
                'gray' => Color::Slate,
            ])
            ->font('Inter', url: asset('css/admin.css'), provider: LocalFontProvider::class)
            ->defaultAvatarProvider(LocalAvatarProvider::class)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->navigationGroups(['Konten', 'Media', 'Kotak Masuk', 'Sistem'])
            ->sidebarCollapsibleOnDesktop()
            ->databaseTransactions()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
