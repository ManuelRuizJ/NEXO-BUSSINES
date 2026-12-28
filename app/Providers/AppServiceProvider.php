<?php

namespace App\Providers;

use App\Models\Business;
use App\Observers\BusinessObserver;
use App\Support\CurrentBusiness;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(CurrentBusiness::class);
    }

    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        Business::observe(BusinessObserver::class);

        Gate::before(function ($user, string $ability) {
            return app(CurrentBusiness::class)->isOwner() ? true : null;
        });
    }
}
