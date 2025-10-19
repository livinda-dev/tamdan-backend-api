<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // bind the interface with the repository
//        $this->app->bind(
//            'App\Repositories\Home\HomeRepositoryInterface',
//            'App\Repositories\Home\HomeRepository'
//        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
