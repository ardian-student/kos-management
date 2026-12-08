<?php

namespace App\Providers;

use App\Models\Kos;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        CarbonImmutable::setLocale(config('app.locale'));

        View::composer('layouts.app', function ($view) {
            $view->with('kosProfile', Kos::query()->first());
        });
    }
}
