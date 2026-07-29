<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::prefix('login')->group(function () {
            Route::get('/', [Admin\Auth\LoginController::class, 'create'])->name('login');
            Route::post('/', [Admin\Auth\LoginController::class, 'store'])->name('login.store');
        });
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', Admin\CategoryController::class)->except(['show']);

        Route::resource('people', Admin\PersonController::class)->except(['show']);

        Route::resource('videos', Admin\VideoController::class)->except(['show']);
        Route::post('/videos/{video}/retry', [Admin\VideoController::class, 'retry'])->name('videos.retry');

        Route::post('/logout', [Admin\Auth\LoginController::class, 'destroy'])->name('logout');
    });
});

Route::post('/locale/{locale}', [LocaleController::class, 'update'])
    ->whereIn('locale', config('app.supported_locales'))
    ->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
});

Route::name('public.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
    Route::post('/videos/{video}/view', [VideoController::class, 'recordView'])
        ->middleware('throttle:30,1')
        ->name('videos.view');
    Route::get('/people/{person}', [PersonController::class, 'show'])->name('people.show');
    Route::get('/search', SearchController::class)->name('search');
});
