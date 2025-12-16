<?php

namespace App\Providers;

use App\Interfaces\ScreeningResultRepositoryInterface;

use App\Repository\ScreeningRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            ScreeningResultRepositoryInterface::class,
            ScreeningRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
