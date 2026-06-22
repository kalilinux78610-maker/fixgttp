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
use Filament\Support\Enums\Width;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Models\Setting;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->renderHook(
                'panels::head.end',
                fn (): string => \Illuminate\Support\Facades\Blade::render('@vite(\'resources/css/app.css\')') . '<link rel="stylesheet" href="' . asset('css/custom.css') . '?v=' . time() . '">'
            )
            ->renderHook(
                'panels::global-search.before',
                fn (): string => \Illuminate\Support\Facades\Blade::render('@livewire("academic-year-switcher")'),
            )
            ->brandLogo(asset('images/gttp.png'))
            ->brandLogoHeight('4rem')
            ->favicon(asset('images/gttp.png'))
            ->font('Inter')
            ->maxContentWidth(Width::Full)
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->passwordReset(\App\Filament\Pages\Auth\CustomRequestPasswordReset::class, \App\Filament\Pages\Auth\CustomResetPassword::class)
            ->databaseNotifications()
            ->colors(function () {
                $theme = \App\Models\Setting::where('key', 'theme_color')->value('value');

                return match ($theme) {
                    'blue'  => ['primary' => \Filament\Support\Colors\Color::hex('#061A2E'),  'gray' => Color::Zinc],
                    'green' => ['primary' => Color::Emerald,'gray' => Color::Zinc],
                    'red'   => ['primary' => Color::Red,    'gray' => Color::Zinc],
                    default => ['primary' => \Filament\Support\Colors\Color::hex('#061A2E'),  'gray' => Color::Zinc],
                };
            })
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverPages(in: base_path('Modules/CertificateBuilder/app/Filament/Pages'), for: 'Modules\\CertificateBuilder\\App\\Filament\\Pages')
            ->navigationGroups([
                'Institute Management',
                'Academics',
                'Communications',
                'Configuration',
                'Settings',
            ])


            ->pages([
                // Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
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
                \App\Http\Middleware\RedirectIfInactive::class,
                Authenticate::class,
            ]);
    }
}
