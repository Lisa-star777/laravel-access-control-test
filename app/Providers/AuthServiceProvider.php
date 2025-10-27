<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Добавляем Gate для админ-панели
        Gate::define('view-admin-panel', function ($user) {
            return $user->role === 'admin';
        });
    }
}