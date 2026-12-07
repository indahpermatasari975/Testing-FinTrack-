<?php

namespace App\Providers;

use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function (ViewContract $view): void {
            $user = request()->user();
            $unreadNotificationsCount = $user?->financialNotifications()->where('is_read', false)->count() ?? 0;

            $view->with('unreadNotificationsCount', $unreadNotificationsCount);
        });
    }
}
