<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (!in_array(auth()->user()->role, $roles)) {
            $currentRole = auth()->user()->role;

            // If someone manually enters an admin URL, show 403 instead of redirect loops.
            if ($request->is('admin/*')) {
                abort(403, 'Forbidden');
            }

            // Role-based redirect (no loops)
            if ($currentRole === 'engineer') {
                return redirect()->route('engineer.dashboard')->with('error', 'Aap is section ko access nahi kar sakte.');
            }

            if ($currentRole === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Aap is section ko access nahi kar sakte.');
            }

            // Default for normal users and any other role
            return redirect()->route('user.dashboard')->with('error', 'Aap is section ko access nahi kar sakte.');
        }

        return $next($request);
    }
}
