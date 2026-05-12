<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FrontEndController;

// Jalur 1: Halaman Depan
Route::get('/', [FrontEndController::class, 'index']);

// Jalur 2: Halaman Dashboard - Arahkan ke CategoryController
Route::get('/dashboard', [CategoryController::class, 'index']);
Route::get('/dashboard/category/create', [CategoryController::class, 'create']);
Route::post('/dashboard/category/store', [CategoryController::class, 'store']);
Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit']);
Route::put('/kategori/{category}', [CategoryController::class, 'update']);
Route::delete('/kategori/{category}', [CategoryController::class, 'destroy']);
Route::get('/event/create', [EventController::class, 'create']);
Route::post('/event/store', [EventController::class, 'store']);
Route::get('/events', [EventController::class, 'index']);
Route::get('/event/{event}/edit', [EventController::class, 'edit']);
Route::put('/event/{event}', [EventController::class, 'update']);
Route::delete('/event/{event}', [EventController::class, 'destroy']);