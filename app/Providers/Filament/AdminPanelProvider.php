<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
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

        // مسیر امن ادمین (تو قبلاً تغییرش دادی، من همون رو نگه داشتم)
        ->path('ChenarAdmin-x74990')

        // فرم لاگین + محدودیت تلاش‌ها
        ->login()
            ->rateLimited(
                maxAttempts: env('FILAMENT_LOGIN_MAX_ATTEMPTS', 5),   // 5 تلاش
                decaySeconds: env('FILAMENT_LOGIN_DECAY_MINUTES', 2) * 60 // هر 2 دقیقه
            )

        // پروفایل ادمین
        ->profile()

        // SPA mode
        ->spa()

        // فایل‌ها و ظاهر
        ->assets([])
        ->favicon(asset('assets/images/favicon.png'))
        ->colors([
            'primary' => Color::Indigo,
        ])
        ->font('Vazirmatn', asset('assets/css/filament-font.css'))

        // کشف اتوماتیک منابع
        ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
        ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
        ->pages([
            Pages\Dashboard::class,
        ])
        ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
        ->widgets([
            Widgets\AccountWidget::class,
        ])

        // Middlewareهای اصلی Filament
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

        // امنیت ورود ادمین
        ->authMiddleware([
            Authenticate::class,

            // جلوگیری از brute-force
            \Illuminate\Routing\Middleware\ThrottleRequests::class . ':5,1',
        ])

        // گارد ادمین
        ->authGuard('admin');
}

}
