<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::get('/cities', [CityController::class, 'index']);
Route::get('/cities/{id}', [CityController::class, 'show']);

Route::get('/users/{id}', [UserController::class, 'show']);

Route::get('/listings/create', [ListingController::class, 'create'])
    ->name('listing.create');
Route::get('/listings', [ListingController::class, 'index']);
Route::get('/listings/edit/{id}', [ListingController::class, 'edit']);
Route::get('/listings/destroy/{id}', [ListingController::class, 'destroy']);
Route::get('/listings/{id}', [ListingController::class, 'show']);

Route::post('/listings/update/{id}', [ListingController::class, 'update'])
    ->name('listings.update');
Route::post('listings', [ListingController::class, 'store'])
    ->name('listings.store');