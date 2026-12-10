<?php

namespace App\Providers;

use App\Events\OrderCreated;
use App\Listeners\RegisterCdekOrder;
use App\Listeners\SendOrderEmail;
use App\Services\CartService;
use App\Services\ProductList\CompareService;
use App\Services\ProductList\FavoriteService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use YooKassa\Client;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CartService::class, fn ($app) => new CartService($app['session.store']));
        $this->app->bind(FavoriteService::class, fn ($app) => new FavoriteService($app['session.store']));
        $this->app->bind(CompareService::class, fn ($app) => new CompareService($app['session.store']));
        $this->app->bind(Client::class, function () {
            $client = new Client;
            $client->setAuth(
                (int) config('yookassa.shop_id'),
                (string) config('yookassa.secret_key'),
            );

            return $client;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            OrderCreated::class,
            SendOrderEmail::class,
        );

        Event::listen(
            OrderCreated::class,
            RegisterCdekOrder::class,
        );
    }
}
