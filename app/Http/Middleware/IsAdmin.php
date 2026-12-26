<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // pas connecté → login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // connecté mais pas admin → redirige où tu veux (dashboard)
        if (!Auth::user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Accès refusé.');
            // ou: abort(403);
        }

        return $next($request);
    }
}
