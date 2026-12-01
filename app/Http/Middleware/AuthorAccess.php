<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->expectsJson()) {
            $role = $request->header('X-Author-Role');
        } else {
            $role = $request->user()?->role;
        }

        if (! in_array($role, ['author', 'admin'], true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Доступ заборонено. Недостатньо прав.',
                ], 403);
            }

            abort(403, 'Доступ заборонено. Недостатньо прав.');
        }

        $response = $next($request);
        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
