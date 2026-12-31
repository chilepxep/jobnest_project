<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        $verticalMenuJson = file_get_contents(base_path('resources/menu/verticalMenu.json'));
        $verticalMenuData = json_decode($verticalMenuJson);

        View::share('menuData', [$verticalMenuData]);

        View::composer(['layouts.contentNavbarLayout', 'layouts.candidate'], function ($view) {
            $unreadCount = 0;
            $recentNotifications = collect();

            if (Auth::check()) {
                $userId = Auth::id();

                $unreadCount = Notification::where('user_id', $userId)
                    ->unread()
                    ->count();

                $recentNotifications = Notification::where('user_id', $userId)
                    ->latest('created_at')
                    ->limit(5)
                    ->get();
            }

            $view->with([
                'unreadNotificationsCount' => $unreadCount,
                'recentNotifications'      => $recentNotifications,
            ]);
        });
    }
}