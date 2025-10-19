<?php

use App\Exceptions\BusinessException;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CanEmptyAuthMiddleware;
use App\Http\Middleware\MultiAuthMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            //base api
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // owner api no auth
            Route::middleware('api')
                ->prefix('api/owner')
                ->group(base_path('routes/owner/no_auth.php'));

            // owner api v1 auth
            Route::middleware(['api', 'auth:sanctum', 'auth.multi:owner_users'])
                ->prefix('api/owner')
                ->group(base_path('routes/owner/auth.php'));

            // owner backend api no auth
            Route::middleware('api')
                ->prefix('api/backend')
                ->group(base_path('routes/backend/no_auth.php'));

            // owner backend api auth
            Route::middleware(['api', 'auth:sanctum', 'auth.multi:owner_users'])
                ->prefix('api/backend')
                ->group(base_path('routes/backend/auth.php'));

            // tenant api no auth
            Route::middleware('api')
                ->prefix('api/tenant')
                ->group(base_path('routes/tenant/no_auth.php'));

            // tenant api auth
            Route::middleware(['api', 'auth:sanctum', 'auth.multi:tenant_users'])
                ->prefix('api/tenant')
                ->group(base_path('routes/tenant/auth.php'));

            // admin api no auth
            Route::middleware('api')
                ->prefix('api/admin')
                ->group(base_path('routes/admin/no_auth.php'));

            // admin api auth
            Route::middleware(['api', 'auth:sanctum', 'auth.multi:users'])
                ->prefix('api/admin')
                ->group(base_path('routes/admin/auth.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        },
        commands: __DIR__ . '/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth' => Authenticate::class,
            'auth.multi' => MultiAuthMiddleware::class,
            'auth.can_empty' => CanEmptyAuthMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //handle not found exception
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'code' => 404, 'message' => 'Not Found', 'data' => null, 'error' => []
                ], 404);
            }
        });
        //handle business exception
        $exceptions->render(function (BusinessException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['code' => $e->getCustomStatusCode(), 'message' => $e->getMessage(), 'data' => null, 'error' => $e->getMessage()]);
            }
        });
        //handle validation exception
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'code' => 400, 'message' => 'Validation Error', 'data' => null, 'error' => $e->errors()
                ], 400);
            }
        });
        //handle model exception
        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'code' => 404, 'message' => 'Not Found', 'data' => null, 'error' => []
                ], 404);
            }
        });
        //handle authorization exception
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['code' => 401, 'message' => 'Unauthorized', 'data' => null, 'error' => null], 401);
            }
        });
        //handle authentication exception
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['code' => 403, 'message' => 'Unauthenticated', 'data' => null, 'error' => null], 403);
            }
        });
        //handle not found exception
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $code = $e->getStatusCode();
                $message = Response::$statusTexts[$code];
                return response()->json(['code' => $code, 'message' => $message, 'data' => null, 'error' => $message], $code);
            }
        });
        //handle all exception
        $exceptions->render(function (Exception $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['code' => 500, 'message' => 'An Error Occurred', 'data' => null, 'error' => $e->getMessage()]);
            }
        });
    })->create();
