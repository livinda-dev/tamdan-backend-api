<?php /** @noinspection PhpParamsInspection */

namespace App\Http\Middleware;

use App\Models\OwnerUser;
use App\Models\TenantUser;
use Closure;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MultiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param null $guard
     * @return Response
     * @throws Exception
     */
    public function handle(Request $request, Closure $next, $guard = null): Response
    {
        return app(Authenticate::class)->handle($request,
            function ($request) use ($next, $guard) {
                //Then process the next request if every tests passed.
                switch ($guard) {
                    case 'users':
                        if (empty(auth()->user()) || get_class(auth()->user()) != User::class) {
                            return response()->json([
                                'code' => 401, 'message' => 'Unauthorized', 'data' => null, 'error' => []
                            ], 401);
                        }
                        break;
                    case 'owner_users':
                        if (empty(auth()->user()) || get_class(auth()->user()) != OwnerUser::class) {
                            return response()->json([
                                'code' => 401, 'message' => 'Unauthorized', 'data' => null, 'error' => []
                            ], 401);
                        }
                        break;
                    case 'tenant_users':
                        if (empty(auth()->user()) || get_class(auth()->user()) != TenantUser::class) {
                            return response()->json([
                                'code' => 401, 'message' => 'Unauthorized', 'data' => null, 'error' => []
                            ], 401);
                        }
                        break;
                    default:
                        return response()->json([
                            'code' => 401, 'message' => 'Unauthorized', 'data' => null, 'error' => []
                        ], 401);
                }

                auth($guard)->login(auth()->user());

                return $next($request);
            },
            'sanctum');
    }
}
