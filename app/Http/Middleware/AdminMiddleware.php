<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $roles = array_slice(func_get_args(), 2);

        if (empty($roles) || in_array(auth()->user()->role, $roles)) {
            return $next($request);
        }

        abort(403, 'You do not have permission.');
    }
}
