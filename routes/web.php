<?php

use Illuminate\Support\Facades\Route;

Route::domain('{locale}.' . config('app.domain'))
    ->whereIn('locale', config('app.supported_locales'))
    ->group(function () {
        Route::get('/', function () {
            return view('welcome');
        })->name('home');
    });
