<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Repositories\Interfaces\BalitaRepositoryInterface;
use App\Repositories\Services\BalitaRepository;
use App\Repositories\Interfaces\PemeriksaanRepositoryInterface;
use App\Repositories\Services\PemeriksaanRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        /*
        |--------------------------------------------------------------------------
        | BIND BALITA REPOSITORY
        |--------------------------------------------------------------------------
        */

        $this->app->bind(
            BalitaRepositoryInterface::class,
            BalitaRepository::class
        );

        /*
        |--------------------------------------------------------------------------
        | BIND PEMERIKSAAN REPOSITORY
        |--------------------------------------------------------------------------
        */

        $this->app->bind(
            PemeriksaanRepositoryInterface::class,
            PemeriksaanRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | PAGINATION BOOTSTRAP 5
        |--------------------------------------------------------------------------
        */

        Paginator::useBootstrapFive();
    }
}