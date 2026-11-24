<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Tu cuenta está desactivada o no tienes autorización.',
            ]);
        }

        if (!empty($roles) && !in_array($user->role, $roles)) {
            abort(403, 'Acceso denegado: tu rol no tiene permiso para este módulo.');
        }

        return $next($request);
    }
}