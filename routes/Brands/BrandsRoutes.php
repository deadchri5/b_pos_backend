<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Brands\GetBrands;
use App\Http\Controllers\Brands\GetCountries;

Route::get('/', [GetBrands::class, 'getActiveBrands']);

Route::post('/', [GetBrands::class, 'createBrand']);

Route::get('/countries', [GetCountries::class, 'getCountries']);
