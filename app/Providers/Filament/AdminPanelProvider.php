<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->login(false)
            ->brandName('SIMAGANG ORI KALSEL')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->brandLogo(fn () => new HtmlString('
                <div style="display: flex; align-items: center; gap: 10px;">
                    <img src="' . asset('images/logo-ombudsman.png') . '" style="height: 36px; width: auto; max-height: 36px;" alt="Logo">
                    <div style="display: flex; flex-direction: column; text-align: left;">
                        <span style="font-weight: 800; color: #1e293b; font-size: 13px; line-height: 1.15; letter-spacing: 0.2px;">SIMAGANG ORI KALSEL</span>
                        <span style="font-weight: 600; color: #475569; font-size: 9px; letter-spacing: 0.4px;">OMBUDSMAN RI KALSEL</span>
                    </div>
                </div>
            '))
            ->favicon(asset('images/logo-ombudsman.png'))
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '
                    <style>
                        /* Header / topbar full menyatu dengan sidebar (#f8fafc) */
                        .fi-topbar,
                        .fi-topbar > nav {
                            background-color: #f8fafc !important;
                            background-image: none !important;
                            border-bottom: 1px solid #e2e8f0 !important;
                        }

                        .fi-sidebar,
                        .fi-sidebar-header {
                            background-color: #f8fafc !important;
                            border-color: #e2e8f0 !important;
                        }

                        /* Teks & logo brand */
                        .fi-sidebar-header a,
                        .fi-sidebar-header span,
                        .fi-topbar .fi-logo,
                        .fi-topbar .fi-logo span {
                            color: #1e293b !important;
                        }

                        /* Teks & ikon di topbar agar kontras di latar terang */
                        .fi-topbar .fi-user-menu-trigger,
                        .fi-topbar .fi-user-menu-trigger span,
                        .fi-topbar .fi-user-menu-trigger svg,
                        .fi-topbar [x-data] button:not(.fi-logo) span,
                        .fi-topbar [x-data] button:not(.fi-logo) svg,
                        .fi-topbar a:not(.fi-logo) span,
                        .fi-topbar a:not(.fi-logo) svg {
                            color: #1e293b !important;
                        }

                        /* Hover effect di topbar */
                        .fi-topbar button:hover,
                        .fi-topbar a:hover {
                            background-color: rgba(15, 23, 42, 0.06) !important;
                        }

                        /* Memperbaiki warna teks dropdown user menu / logout agar terlihat jelas */
                        .fi-dropdown-panel {
                            background-color: #ffffff !important;
                        }

                        .fi-dropdown-list-item,
                        .fi-dropdown-list-item * {
                            color: #334155 !important;
                        }

                        .fi-dropdown-list-item:hover,
                        .fi-dropdown-list-item:hover * {
                            background-color: #f1f5f9 !important;
                            color: #0284c7 !important;
                        }
                    </style>
                '
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
