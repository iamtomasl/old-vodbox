<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            App\Http\Middleware\SetLocale::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin/*') || $request->is('admin')) {
                return route('admin.login', ['locale' => app()->getLocale()]);
            }

            return route('login', ['locale' => app()->getLocale()]);
        });

        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->is('admin/*') || $request->is('admin')) {
                return route('admin.dashboard', ['locale' => app()->getLocale()]);
            }

            return route('home', ['locale' => app()->getLocale()]);
        });

        $middleware->encryptCookies(except: [
            'sidebar_state',
            'dark_mode',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
