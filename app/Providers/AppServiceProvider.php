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

        // Repository Bindings
        $this->app->bind(UserRepositoryInterface::class, function ($app) {
            return new UserRepository($app->make(User::class));
        });

        $this->app->bind(OtpRepositoryInterface::class, function ($app) {
            return new OtpRepository($app->make(Otp::class));
        });

        // Service Bindings
        $this->app->bind(AuthService::class, function ($app) {
            return new AuthService(
                $app->make(UserRepositoryInterface::class),
                $app->make(OtpRepositoryInterface::class)
            );
        });

        $this->app->bind(
            \App\Repositories\Contracts\ProductBrandRepositoryInterface::class,
            \App\Repositories\ProductBrandRepository::class
        );

        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
