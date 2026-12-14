<?php

namespace App\Http\Middleware;

use App\Services\SaldoService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PastikanSaldoTerisi
{
    public function __construct(private SaldoService $saldoService) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && ! $this->saldoService->sudahIsiBulanIni(Auth::id())) {
            return redirect()->route('saldo.create');
        }

        return $next($request);
    }
}