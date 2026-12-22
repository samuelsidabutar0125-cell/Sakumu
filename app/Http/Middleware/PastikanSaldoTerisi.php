<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PastikanSaldoTerisi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->saldo_awal === null && ! $request->routeIs('saldo.*')) {
            return redirect()->route('saldo.create');
        }

        return $next($request);
    }
}