<?php

use App\Http\Middleware\HeaderKeamanan;
use App\Http\Middleware\PastikanSaldoTerisi;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [HeaderKeamanan::class]);
        $middleware->alias(['saldo.terisi' => PastikanSaldoTerisi::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
