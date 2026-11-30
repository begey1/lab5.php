<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorAccess
{
    /**
     * Перевіряє роль користувача перед створенням публікації.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = $request->header('X-Author-Role');

        if (! in_array($role, ['author', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Доступ заборонено. Недостатньо прав.',
            ], 403);
        }

        $response = $next($request);

        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
