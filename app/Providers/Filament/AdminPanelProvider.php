<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Http\Middleware\SetLocale;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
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
            ->brandName('Aplikasi Peminjaman Alat')
            ->brandLogo(asset('logoAPK.png'))
            ->darkModeBrandLogo(asset('logodark.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.ico'))
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Dark)
            ->colors([
                // Aksen tunggal ala Linear: lavender-blue.
                'primary' => Color::hex('#5e6ad2'),
                // Tangga permukaan gelap (#010102 -> #0f1011 -> #141516)
                // dengan versi terang yang tetap bersih.
                'gray' => [
                    50 => '#f7f8f8',
                    100 => '#eef0f2',
                    200 => '#d9dde3',
                    300 => '#b4bac4',
                    400 => '#8a8f98',
                    500 => '#62666d',
                    600 => '#3e3e44',
                    700 => '#2a2b30',
                    800 => '#23252a',
                    900 => '#0f1011',
                    950 => '#010102',
                ],
                'info' => Color::hex('#4ea7fc'),
                'success' => Color::hex('#27a644'),
                'warning' => Color::hex('#f2c94c'),
                'danger' => Color::hex('#eb5757'),
            ])
            ->sidebarWidth('17rem')
            ->collapsibleNavigationGroups(true)
            ->navigationGroups([
                NavigationGroup::make('Operasional')
                    ->collapsible(),
                NavigationGroup::make('Manajemen Aset')
                    ->collapsible(),
                NavigationGroup::make('Data Akademik')
                    ->collapsible(),
                NavigationGroup::make('Pengguna & Akses')
                    ->collapsible(),
                NavigationGroup::make('Sistem')
                    ->collapsible(),
            ])
            ->assets([
                Css::make('linear-theme')->relativePublicPath('css/filament/linear.css'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                SetLocale::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugin(FilamentShieldPlugin::make());
    }
}
