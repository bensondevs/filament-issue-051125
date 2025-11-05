<?php

namespace App\Providers\Filament;

use App\Filament\Pages\HealthCheckMonitor;
use App\Filament\Pages\Settings;
use App\Filament\Pages\TestSuite;
use App\Filament\Plugins\Health\FilamentSpatieLaravelHealthPlugin;
use App\Filament\Plugins\TranslatableFieldsPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdministratorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->maxContentWidth('full')
            ->default()
            ->id('administrator')
            ->path('administrator')
            ->login()
            ->colors([
                'primary' => Color::Sky,
            ])
            ->font('Manrope')
            ->brandName('MPA by ExcloLab')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->navigationGroups([
                NavigationGroup::make('Inquiries')
                    ->collapsible(false),
                NavigationGroup::make('Blogging')
                    ->collapsible(false),
                NavigationGroup::make('Assessment Quiz')
                    ->collapsible(false),
                NavigationGroup::make('Core')
                    ->collapsible(false),
            ])
            ->pages([
                Dashboard::class,
                Settings::class,
                TestSuite::class,
            ])
            ->plugins([
                TranslatableFieldsPlugin::make()
                    ->supportedLocales([
                        'en' => 'English',
                        'id' => 'Indonesian',
                    ]),
                FilamentSpatieLaravelHealthPlugin::make()
                    ->usingPage(HealthCheckMonitor::class),
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
            ])
            ->unsavedChangesAlerts();
    }
}
