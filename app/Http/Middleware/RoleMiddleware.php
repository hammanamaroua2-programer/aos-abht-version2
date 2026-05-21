<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if(!Auth::guard('adherent')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('adherent')->user();

        if(!in_array($user->role, $roles)) {
            // Redirect selon role
            if($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Accès non autorisé!');
            } elseif($user->isComptable()) {
                return redirect()->route('comptable.dashboard')
                    ->with('error', 'Accès non autorisé!');
            } else {
                return redirect()->route('membre.dashboard')
                    ->with('error', 'Accès non autorisé!');
            }
        }

        return $next($request);
    }
}
