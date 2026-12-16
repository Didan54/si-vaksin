<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentIcon;
use Filament\View\PanelsRenderHook;
use Filament\Http\Responses\Auth\Contracts\LoginResponse as LoginResponseContract;
use App\Filament\Responses\LoginResponse;
use Illuminate\Support\HtmlString;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
    }

    public function boot(): void
    {
        FilamentIcon::register([
            'panels::sidebar.collapse-button' => 'heroicon-o-bars-3-bottom-left',
            'panels::sidebar.expand-button' => 'heroicon-o-bars-3',
        ]);
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(isSimple: false)
            ->databaseNotifications()
            ->databaseNotificationsPolling('5s')
            ->font('Plus Jakarta Sans')

            // 1. PASANG KOMPONEN LOGO RESMI
            ->brandName('SI-VAKSIN BKK Sorong')
            ->brandLogo(fn () => view('admin.logo'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon.ico'))

            // 2. SKEMA WARNA MULTI-AKSEN (TEAL, DEEP NAVY, & WARM AMBER/ORANGE)
            ->colors([
                'primary' => Color::Teal,
                'info'    => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger'  => Color::Rose,
                'gray'    => Color::Slate,
            ])

            // 3. IDENTITAS INSTANSI & TOGGLE SIDEBAR DI TOPBAR
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn () => view('admin.topbar-brand')
            )

            // 4. MUAT CSS KUSTOM (DEEP NAVY SIDEBAR, LIGHT & DARK MODE PARITY)
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(
                    '<link rel="stylesheet" href="' . asset('css/filament-bkk.css') . '?v=' . @filemtime(public_path('css/filament-bkk.css')) . '">'
                )
            )

            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups(false)
            ->navigationGroups([
                NavigationGroup::make('Manajemen Sistem')
                    ->collapsible(false),
            ])
            ->sidebarWidth('17rem')
            ->collapsedSidebarWidth('5.25rem')
            ->maxContentWidth('full')
            
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}