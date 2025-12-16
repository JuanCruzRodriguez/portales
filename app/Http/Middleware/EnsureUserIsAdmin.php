<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('home')
                ->with('feedback.message', 'No tenés permisos para acceder a esta sección.')
                ->with('feedback.type', 'danger');
        }

        return $next($request);
    }
}


