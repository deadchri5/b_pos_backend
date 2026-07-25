<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Categories\GetCategories;


Route::get('/', [GetCategories::class, 'getCategories']);

Route::post('/', [GetCategories::class, 'createDepartment']);

Route::post('/create-category', [GetCategories::class, 'createCategory']);

Route::get('/departments', [GetCategories::class, 'getDepartments']);