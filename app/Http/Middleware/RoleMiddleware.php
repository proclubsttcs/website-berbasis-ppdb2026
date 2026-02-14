<?php

namespace App\Http\Controllers; // Pastikan namespace ini sesuai (biasanya App\Http\Middleware)
namespace App\Http\Middleware; // Koreksi: Gunakan namespace yang benar

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah user login & punya role yang sesuai
        if (!Auth::check() || Auth::user()->role !== $role) {
            // Kalau bukan haknya, tendang ke dashboard default
            return redirect('/dashboard')->with('error', 'Akses ditolak!');
        }
        return $next($request);
    }
}