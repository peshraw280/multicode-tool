<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $renderDatabaseUnavailable = static function (Request $request) {
            $message = 'Database is temporarily unavailable. Please try again shortly.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 503);
            }

            return response()->view('errors.database-unavailable', [
                'message' => $message,
            ], 503);
        };

        $exceptions->render(function (QueryException $exception, Request $request) use ($renderDatabaseUnavailable) {
            if ((string) $exception->getCode() !== '2002') {
                return null;
            }

            Log::warning('database.connection_refused', [
                'path' => $request->path(),
                'code' => (string) $exception->getCode(),
            ]);

            return $renderDatabaseUnavailable($request);
        });

        $exceptions->render(function (\PDOException $exception, Request $request) use ($renderDatabaseUnavailable) {
            if ((string) $exception->getCode() !== '2002') {
                return null;
            }

            Log::warning('database.pdo_connection_refused', [
                'path' => $request->path(),
                'code' => (string) $exception->getCode(),
            ]);

            return $renderDatabaseUnavailable($request);
        });
    })->create();
