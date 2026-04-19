<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('admin-access', function (\App\Models\User $user) {
            return $user->hasRole('admin');
        });

        \Illuminate\Support\Facades\Gate::define('create-request', function (\App\Models\User $user) {
            return $user->hasRole(['admin', 'director', 'manager', 'staff']);
        });

        \Illuminate\Support\Facades\Gate::define('verify-request', function (\App\Models\User $user) {
            return $user->hasRole(['admin', 'manager']);
        });

        \Illuminate\Support\Facades\Gate::define('approve-request', function (\App\Models\User $user) {
            return $user->hasRole(['admin', 'director']);
        });

        \Illuminate\Support\Facades\Gate::define('check-stock', function (\App\Models\User $user) {
            return $user->hasRole(['admin', 'staff']);
        });
    }
}
