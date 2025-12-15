<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/masuk');
        }

        if (Auth::user()->role !== $role) {
            return redirect()->back(); // auto kembali (efeknya seperti refresh)
        }

        return $next($request);
    }
}
