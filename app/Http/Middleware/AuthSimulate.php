<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSimulate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next): Response
    {
        $email = $request->header('X-User-Email');
        
        if (!$email) {
            return response()->json([
                'success' => false,
                'message' => 'Não autorizado. Faça login primeiro.',
                'data' => null
            ], 401);
        }

        $request->merge(['authenticated_user' => $email]);
        
        return $next($request);
    }
}
