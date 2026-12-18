<?php

use App\Http\Middleware\EnsureSupabaseSession;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['supabase.auth' => EnsureSupabaseSession::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Supabase Auth could not be reached (login, register, Google callback).
        $exceptions->render(fn (ConnectionException $e) => redirect()->route('login')
            ->withErrors(['auth' => 'Server login sedang tidak bisa dihubungi, coba lagi sebentar.']));
    })->create();
