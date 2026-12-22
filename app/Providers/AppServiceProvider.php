<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu.json'));
        $verticalMenuData = json_decode($verticalMenuJson);

        View::share('menuData', [$verticalMenuData]);

        View::composer('layouts.candidate', function ($view) {
            $unreadCount = 0;

            if (Auth::check() && Auth::user()->role === 'candidate') {
                $unreadCount = DB::table('notifications')
                    ->where('user_id', Auth::id())
                    ->where('da_doc', 0)
                    ->count();
            }

            $view->with('unreadNotificationsCount', $unreadCount);
        });
    }
}