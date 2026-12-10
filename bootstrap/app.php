<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function () {
            Route::middleware('web')
                ->group(base_path('routes/asmi_all.php'));
            Route::middleware('web')
                ->group(base_path('routes/projects.php'));
            Route::middleware('web')
                ->group(base_path('routes/pages.php'));
            Route::middleware('web')
                ->group(base_path('routes/cart.php'));
            Route::middleware('web')
                ->group(base_path('routes/product-lists.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: ['pay_hook']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*', 'cart/api/*', 'delivery/*', 'favorites/api/*', 'compare/api/*', 'feedback') || $request->expectsJson(),
        );
    })->create();
