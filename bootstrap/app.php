<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/auth.php',
            __DIR__.'/../routes/admin/web.php',
            __DIR__.'/../routes/admin/auth.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(function () {
            if (Route::is('admin.*')) {
                return route('admin.login');
            }

            return route('login');
        })
            ->redirectUsersTo(function () {
                if (Route::is('admin.*')) {
                    return route('admin.dashboard');
                }

                return route('dashboard');
            });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
