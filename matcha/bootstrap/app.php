<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'login',
        ]);

        $middleware->alias([
            'permission' => \App\Http\Middleware\EnsurePermission::class,
            'verified.public' => \App\Http\Middleware\EnsureEmailVerificationForPublicUsers::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $exception, $request) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Sesi login habis. Silakan login ulang.',
                ], 401);
            }
        });

        $exceptions->render(function (TokenMismatchException $exception, $request) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Sesi halaman sudah habis. Silakan refresh dashboard lalu coba lagi.',
                ], 419);
            }

            $target = $request->is('login') ? route('login') : url()->previous();

            return redirect($target)->with('error', 'Sesi halaman sudah habis. Silakan coba lagi.');
        });
    })->create();
