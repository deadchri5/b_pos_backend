<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
        then: function (): void {
            Route::middleware('api')->prefix('user')
            ->group(__DIR__.'/../routes/User/UserRoutes.php');
            Route::prefix('products')
            ->group(__DIR__.'/../routes/Products/ProductsRoutes.php');
            Route::prefix('categories')
            ->group(__DIR__.'/../routes/Categories/CategoriesRoutes.php');
            Route::prefix('providers')
            ->group(__DIR__.'/../routes/Providers/ProviderRoutes.php');
            Route::prefix('brands')
            ->group(__DIR__.'/../routes/Brands/BrandsRoutes.php');
            Route::middleware('api')->prefix('business')
            ->group(__DIR__.'/../routes/Business/BusinessRoutes.php');
            Route::prefix('warehouse')
            ->group(__DIR__.'/../routes/Warehouse/WarehouseRoutes.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->statefulApi();
        $middleware->redirectGuestsTo(fn (Request $request) =>
            $request->is('api/*') ? null : '/login'
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();
