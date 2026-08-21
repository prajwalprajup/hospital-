<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->reportable(function (\Throwable $e) {
            if ($e instanceof \Spatie\Permission\Exceptions\UnauthorizedException || $e instanceof \Illuminate\Auth\Access\AuthorizationException) {
                if (auth()->check()) {
                    \App\Models\AuditLog::create([
                        'action' => 'permission_denied',
                        'model_type' => get_class($e),
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'changes' => json_encode(['message' => $e->getMessage()]),
                    ]);
                }
            }
        });
    })->create();
