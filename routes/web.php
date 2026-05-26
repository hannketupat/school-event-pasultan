<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FrontEndController;

// Jalur 1: Halaman Depan (Public)
Route::get('/', [FrontEndController::class, 'index']);
Route::get('/event/{event}', [FrontEndController::class, 'show'])
    ->whereNumber('event')
    ->name('event.show');

// Jalur 2: Rute Authentication (Login, Register, dsb)
Auth::routes();

// Jalur 3: Halaman setelah login (Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/dashboard', [CategoryController::class, 'index']);
    Route::get('/events', [EventController::class, 'index']);
});

// Jalur 4: Manajemen admin saja (Auth + role admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard/category/create', [CategoryController::class, 'create']);
    Route::post('/dashboard/category/store', [CategoryController::class, 'store']);
    Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit']);
    Route::put('/kategori/{category}', [CategoryController::class, 'update']);
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy']);

    Route::get('/event/create', [EventController::class, 'create']);
    Route::post('/event/store', [EventController::class, 'store']);
    Route::get('/event/{event}/edit', [EventController::class, 'edit']);
    Route::put('/event/{event}', [EventController::class, 'update']);
    Route::delete('/event/{event}', [EventController::class, 'destroy']);
});
