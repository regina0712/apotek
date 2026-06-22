<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Redirect based on user's actual role to their respective dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        } elseif ($user->role === 'apoteker') {
            return redirect()->route('apoteker.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        } elseif ($user->role === 'pelanggan') {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        return redirect()->route('home')->with('error', 'Anda tidak memiliki hak akses.');
    }
}
