<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaldoRequest;
use App\Services\SaldoService;
use App\Support\Bulan;
use Illuminate\Support\Facades\Auth;

class SaldoController extends Controller
{
    public function __construct(private SaldoService $saldoService) {}

    public function create()
    {
        if ($this->saldoService->sudahIsiBulanIni(Auth::id())) {
            return redirect()->route('dashboard');
        }

        return view('saldo.create', $this->saldoService->opsiForm());
    }

    public function store(SaldoRequest $request)
    {
        $data = $request->validated();

        $this->saldoService->simpan(Auth::id(), $data['bulan'], $data['nominal']);

        return redirect()->route('dashboard')
            ->with('sukses', 'Saldo awal bulan '.Bulan::label($data['bulan']).' berhasil disimpan!');
    }
}
