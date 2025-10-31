<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;

use App\Http\View\PlanComposer;
use App\Models\Domain;
use App\Policies\DomainPolicy;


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
        //

        View::composer('components.nav', PlanComposer::class);
        Gate::policy(Domain::class, DomainPolicy::class);

        Gate::define('admin', function ($user) {
            return $user->is_admin === true;
        });


    }
}
