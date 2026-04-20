<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryViewController;

Route::get('/', [CountryViewController::class, 'index'])->name('countries.index');
Route::get('/detail/{name}', [CountryViewController::class, 'detail'])->name('countries.detail');