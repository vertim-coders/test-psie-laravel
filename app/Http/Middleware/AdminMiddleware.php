<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
  


 public function handle($request, Closure $next)
{
    $user = auth('sanctum')->user();

    if (!$user) {
        return response()->json(['error' => 'Utilisateur non authentifié.'], 401);
    }

    if ($user->role !== 'admin') {
        return response()->json(['error' => 'Accès refusé.'], 403);
    }

    return $next($request);
}



}
