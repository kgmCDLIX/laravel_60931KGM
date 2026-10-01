<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\LoginController;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

Route::get('/cities', [CityController::class, 'index']);
Route::get('/cities/{id}', [CityController::class, 'show']);

Route::get('/users/{id}', [UserController::class, 'show']);

Route::get('/listings/create', [ListingController::class, 'create'])
    ->name('listing.create')
    ->middleware('auth');
Route::get('/listings', [ListingController::class, 'index']);
Route::get('/listings/edit/{id}', [ListingController::class, 'edit'])->middleware('auth');
Route::get('/listings/destroy/{id}', [ListingController::class, 'destroy'])->middleware('auth');
Route::get('/listings/{id}', [ListingController::class, 'show']);
Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth');
Route::post('/auth', [LoginController::class, 'authenticate']);

Route::post('/listings/update/{id}', [ListingController::class, 'update'])
    ->name('listings.update')
    ->middleware('auth');
Route::post('/listings', [ListingController::class, 'store'])
    ->name('listings.store')
    ->middleware('auth');