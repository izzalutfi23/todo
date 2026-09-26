<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminWebMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        if (!Auth::user()->isAdmin()) {
            Auth::logout();
            return redirect('/admin/login')->withErrors([
                'email' => 'Akses ditolak. Hanya admin yang dapat mengakses.',
            ]);
        }

        return $next($request);
    }
}
