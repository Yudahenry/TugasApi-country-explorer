<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CountryApiController;

// Endpoint utama
Route::get('/countries', [CountryApiController::class, 'index']);

// Endpoint search
Route::get('/countries/search', [CountryApiController::class, 'search']);

// Endpoint detail negara
Route::get('/countries/{name}', [CountryApiController::class, 'detail']);