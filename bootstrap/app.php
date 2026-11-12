<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckAuth;
use App\Http\Middleware\CheckAdmin;
use App\Http\Middleware\CheckAge;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'check.auth' => CheckAuth::class,
            'check.admin' => CheckAdmin::class,
            'check.age' => CheckAge::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
    })->create();
