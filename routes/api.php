<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryControllerApi;
use App\Http\Controllers\CityControllerApi;
use App\Http\Controllers\ListingControllerApi;

Route::get('/category', [CategoryControllerApi::class, 'index']);
Route::get('/category/{id}', [CategoryControllerApi::class, 'show']);

Route::get('/city', [CityControllerApi::class, 'index']);
Route::get('/city/{id}', [CityControllerApi::class, 'show']);

Route::get('/listing', [ListingControllerApi::class, 'index']);
Route::get('/listing/{id}', [ListingControllerApi::class, 'show']);
