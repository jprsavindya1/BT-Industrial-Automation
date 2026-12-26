<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isOwner()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Forbidden. Owner privileges are required.',
                ], 403);
            }

            abort(403, 'Forbidden. Owner privileges are required to access this section.');
        }

        return $next($request);
    }
}
