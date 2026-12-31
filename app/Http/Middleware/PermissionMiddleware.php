<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login')->withErrors([
                'auth' => 'First Login To Access The page.',
            ]);
        }

        $user = $request->user();

        if ($user->isAdmin()) {
            return $next($request);
        }

        foreach ($permissions as $permission) {
            if ($user->hasPermission($permission)) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            abort(403, 'Aap ko is action ki ijazat nahi hai.');
        }

        return redirect()->route('dashboard')->withErrors([
            'access' => 'Aap ko is page ya action ki ijazat nahi hai.',
        ]);
    }
}
