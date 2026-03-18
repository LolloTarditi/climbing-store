<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Se non è loggato → redirect al login
        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Devi effettuare il login per accedere all\'area admin!');
        }

        // Se è loggato ma non è admin → redirect alla home con errore
        if (!auth()->user()->is_admin) {
            return redirect()->route('Myindex')
                ->with('error', '⛔ Accesso negato! Non hai i permessi di amministratore.');
        }

        // Se è admin → procedi
        return $next($request);
    }
}