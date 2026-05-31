<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        view()->composer('header', function ($view) {
            if (session()->has('id')) {
                $notifs = \App\Models\Notification::with('userNotifier', 'user')
                    ->where('fr_notifier_user_id', session()->get('id'))
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
                $view->with('notifs', $notifs);
            } else {
                $view->with('notifs', []);
            }
        });
    }
}
