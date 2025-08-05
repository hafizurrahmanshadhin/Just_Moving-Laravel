<?php

use App\Http\Middleware\AuthenticateMiddleware;
use App\Http\Middleware\CheckAgentRole;
use App\Http\Middleware\CheckUserRole;
use App\Http\Middleware\CheckUserRoleMiddleware;
use App\Http\Middleware\PropertyMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tymon\JWTAuth\Http\Middleware\Authenticate;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'JWT_Auth'])
                ->prefix('admin')
                ->group(base_path('routes/backend.php'));

            Route::middleware(['web'])
                ->group(base_path('routes/auth.php'));
        },
    )
    ->withBroadcasting(
        __DIR__ . '/../routes/channels.php',
        [
            'prefix'     => 'api',
            'middleware' => [
                'api', 'auth.jwt',
            ],
        ],
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'isAgent'  => PropertyMiddleware::class,
            'JWT_Auth' => AuthenticateMiddleware::class,
            'auth.jwt' => Authenticate::class,
            'role'     => CheckUserRoleMiddleware::class,
            'agent'    => CheckAgentRole::class,
            'user'     => CheckUserRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 401);
            }
        });
    })->create();
