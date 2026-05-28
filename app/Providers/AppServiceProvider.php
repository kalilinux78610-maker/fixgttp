<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\SchoolClass;
use App\Observers\SchoolClassObserver;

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
       Gate::before(function ($user, $ability) {
           return $user->hasRole('Super Admin') ? true : null;
       });

       Gate::policy(\Spatie\Permission\Models\Role::class, \App\Policies\RolePolicy::class);
           SchoolClass::observe(SchoolClassObserver::class);

    }
}
