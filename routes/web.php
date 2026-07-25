<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::domain('{locale}.' . config('app.domain'))
    ->whereIn('locale', config('app.supported_locales'))
    ->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::middleware('guest:admin')->group(function () {
                Route::prefix('login')->group(function () {
                    Route::get('/', [Admin\Auth\LoginController::class, 'create'])->name('login');
                    Route::post('/', [Admin\Auth\LoginController::class, 'store'])->name('login.store');
                });
            });

            Route::middleware('auth:admin')->group(function () {
                Route::get('/dashboard', function () {
                    return view('admin.dashboard');
                })->name('dashboard');

                Route::resource('categories', Admin\CategoryController::class)->except(['show']);

                Route::post('/logout', [Admin\Auth\LoginController::class, 'destroy'])->name('logout');
            });
        });

        Route::middleware('guest')->group(function () {
            Route::get('/login', function () {
                return view('auth.login');
            })->name('login');
        });

        Route::get('/', function () {
            return view('welcome');
        })->name('home');
    });
