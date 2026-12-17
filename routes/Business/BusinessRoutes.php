<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Business\SellOrder;

// Ruta para generar venta

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/sell', [SellOrder::class, 'sell']);
});


// Get the most recent sell orders
Route::get('/sell', [SellOrder::class, 'getRecentSales']);

// Get the detail of a single sell order
Route::get('/sell/{id}', [SellOrder::class, 'getSaleDetail'])->whereNumber('id');

// Get the most selled products
Route::get('/most-selled-products', [SellOrder::class, 'getMostSelledProducts']);

Route::get('/today-revenue', [SellOrder::class, 'getTodayRevenue']);

Route::get('/today-sales-summary', [SellOrder::class, 'getTodaySalesSummary']);

Route::get('/income-distribution', [SellOrder::class, 'getIncomeDistribution']);

Route::get('/income-summary', [SellOrder::class, 'getIncomeSummary']);
