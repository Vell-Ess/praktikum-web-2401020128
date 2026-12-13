<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('pembaca', function ($user) {
            return $user->role === 'pembaca';
        });

        Gate::define('kelola-buku', function ($user) {
            return $user->role === 'admin';
        });
    }
}