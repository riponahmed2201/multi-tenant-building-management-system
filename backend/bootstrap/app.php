<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (\Illuminate\Http\Request $request, \Throwable $e) {
            if ($request->is('api/*')) {
                return true;
            }
            return $request->expectsJson();
        });
        
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            $status = $e->getCode();
            if(!is_int($status) || $status < 100 || $status > 599) $status = 500;
            if ($e instanceof \Illuminate\Validation\ValidationException) $status = 422;
            if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) $status = 403;
            if ($e instanceof \Illuminate\Auth\AuthenticationException) $status = 401;
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) $status = 404;

            $response = [
                'error' => $e->getMessage(),
            ];
            
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                $response['errors'] = $e->errors();
            }

            return response()->json($response, $status);
        });
    })->create();
