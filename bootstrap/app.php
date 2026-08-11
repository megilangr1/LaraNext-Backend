<?php

use App\Helpers\MessageCode;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn() => null);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'rop' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'code' => 'V400',
                    'message' => MessageCode::$messageCode['V400'] ?? 'Validation Error',
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        $exceptions->render(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                // default
                $status = 500;
                $code = '500';
                $data = $e->getMessage();

                if ($e instanceof AuthenticationException) {
                    $status = 401;
                    $code = '401';
                    $data = null;
                } else if ($e instanceof AuthorizationException || $e instanceof AccessDeniedHttpException) {
                    $status = 403;
                    $code = '403';
                    $data = null;
                } else if ($e instanceof NotFoundHttpException) {
                    $status = 404;
                    $code = '404';
                    $data = null;

                    // Logika Dinamis untuk ModelNotFoundException
                    $previous = $e->getPrevious();
                    if ($previous instanceof ModelNotFoundException) {
                        $modelClass = $previous->getModel();
                        $modelName = class_basename($modelClass); // Ambil nama class saja (misal: User)
                        $dynamicCode = strtoupper($modelName) . '404'; // Jadi USER404

                        // Jika kode tersebut ada di MessageCode, gunakan itu. Jika tidak, tetap 404.
                        if (isset(MessageCode::$messageCode[$dynamicCode])) {
                            $code = $dynamicCode;
                        }
                    }
                }

                return response()->json([
                    'success' => false,
                    'code' => $code,
                    'message' => MessageCode::$messageCode[$code] ?? $e->getMessage() ?? 'Internal Server Error',
                    'errors' => $data,
                ], $status);
            }

            return null; // fallback ke default (HTML)
        });
    })->create();
