<?php

namespace App\Providers\Filament;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->resourceCreatePageRedirect('index')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn():HtmlString => new HtmlString('
                    <style>
                    html, body, .fi-body {
                            background-image: url("' . asset('asset/images/dashboard-background.png') . '") !important;
                            background-size: cover !important;
                            background-position: center center !important;
                            background-repeat: no-repeat !important;
                            background-attachment: fixed !important;
                            background-color: transparent !important;
                        }
                    </style>
                ')
            )
            ->login()
            ->darkMode(false)
            ->profile()
            ->brandName('LPMQ')
            ->brandLogo(fn () => new HtmlString('
                <div style="display: flex;  align-items: center; text-align: center; gap: 0.5rem; margin-bottom: 0.5rem; max-width: 100%;">
                    <img 
                        src="' . asset('asset/images/kemenag.png') . '" 
                        alt="Logo" 
                        style="height: 2.5rem; width: auto; flex-shrink: 0;">
                    <span style="font-size: 1.5rem; font-weight: 700; line-height: 1.35; max-width: 24rem;">
                        LPMQ
                    </span>
                </div>
            '))
            ->colors([
                'primary' => Color::hex('#058C14'),
                'info' => Color::hex('#2196F3'),
                'warning' => Color::hex('#EBCB3E'),
                'danger'=> Color::hex('#FF0000'),
                'gray'=> Color::hex('#E9E9E9')
            ])
        
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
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
