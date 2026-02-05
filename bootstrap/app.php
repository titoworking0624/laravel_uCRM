<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ])
            // ログインしないと遷移出来ないページがないため
            ->redirectGuestsTo(fn() => route('login'))
            // SPAからのリクエストはLaravelのセッションCookieを使って認証し、サードパーティやモバイルアプリケーションからのリクエストはAPIトークンを使って認証する
            ->statefulApi();

        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
