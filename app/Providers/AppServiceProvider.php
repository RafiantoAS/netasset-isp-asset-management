<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        /*
         * NETASSET WORKSPACE AUTHORIZATION
         *
         * Demo Workspace:
         * - Allow all Gate-based authorization checks.
         * - Demo user can explore all modules and CRUD features.
         * - All changes are stored in mysql_demo.
         *
         * Main Workspace:
         * - Return null so Laravel / Spatie continue checking
         *   the user's assigned permissions normally.
         * - Data remains isolated in mysql.
         */

        Gate::before(function ($user, string $ability) {
            if ((bool) session('netasset_demo', false)) {
                return true;
            }

            return null;
        });
    }
}
