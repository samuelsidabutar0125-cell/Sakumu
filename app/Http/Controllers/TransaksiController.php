<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaksiRequest;
use App\Services\SaldoService;
use App\Services\TransaksiService;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function __construct(private TransaksiService $transaksiService) {}

    public function create(SaldoService $saldoService)
    {
        return view('transaksi.create', [
            'daftarKategori' => $this->transaksiService->daftarKategori(),
            'saldoHabis' => $saldoService->ringkasanBulan(Auth::id(), now())['saldo'] <= 0,
        ]);
    }

    public function store(TransaksiRequest $request)
    {
        $this->transaksiService->simpanPengeluaran(Auth::id(), $request->validated());

        return redirect()->route('dashboard')->with('sukses', 'Transaksi berhasil disimpan!');
    }
}
