<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || Auth::user()->age < 18) {
            return redirect('/panel')->with('error', 'Acceso denegado: Debes ser mayor de edad');
        }

        return $next($request);
    }
}
