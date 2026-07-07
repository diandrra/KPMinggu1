<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        // Make Laravel's pagination links render with Bootstrap 5 markup,
        // since this app loads Bootstrap 5 (not Tailwind, the default).
        Paginator::useBootstrapFive();

        // Share the logged-in user's data (including profile photo)
        // with every view automatically, so the sidebar avatar/name
        // is correct on every page without repeating code everywhere.
        View::composer('*', function ($view) {
            if (session()->has('logged_in')) {
                $view->with(
                    'loggedInUser',
                    User::where('username', session('username'))->first()
                );
            }
        });
    }
}