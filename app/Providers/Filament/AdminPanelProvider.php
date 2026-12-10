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
            ->brandLogo(fn () => asset('images/brand/impresia-logo-horizontal.svg'))
            ->darkModeBrandLogo(fn () => asset('images/brand/impresia-logo-horizontal-white.svg'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.svg'))
            // Biru brand sebagai warna utama panel (docs/DESIGN.md); oranye untuk peringatan/aksen.
            ->colors([
                // Skala manual: shade 600 = #003399 (biru logo) agar tombol utama berwarna brand dengan teks putih (kontras 10.9:1).
                // Color::hex() menghasilkan skala yang shade 600-nya jauh lebih terang dari warna brand, sehingga tombol tampil pucat.
                'primary' => [50 => '#EEF2FB', 100 => '#D6E0F5', 200 => '#ADC1EB', 300 => '#7596D9', 400 => '#3D6AC4', 500 => '#1A4DAF',
                    600 => '#003399', 700 => '#002B80', 800 => '#002266', 900 => '#001A4D', 950 => '#001033'],
                'warning' => Color::hex('#FF6600'),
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
