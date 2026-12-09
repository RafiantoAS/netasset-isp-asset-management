<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\DemoAccess;
use App\Http\Middleware\MainWorkspace;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'demo.access' => DemoAccess::class,
            'main.workspace' => MainWorkspace::class,
        ]);

        $middleware->prependToPriorityList(
            before: RedirectIfAuthenticated::class,
            prepend: MainWorkspace::class,
        );

        $middleware->prependToPriorityList(
            before: AuthenticatesRequests::class,
            prepend: DemoAccess::class,
        );

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
