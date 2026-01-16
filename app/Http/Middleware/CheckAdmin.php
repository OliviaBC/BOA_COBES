<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
       /* if (auth()->check() && auth()->user()->perfil !== 'admin') {
        return redirect()->route('ofertas.index')->with('error', 'Acesso restrito a administradores.');
    }

        return $next($request);*/

        // Se o usuário não estiver logado ou não for admin, bloqueia
        if (!Auth::check() || Auth::user()->perfil !== 'admin') {
            return redirect('/')->with('error', 'Acesso negado.');
        }

        return $next($request);
    }
}
