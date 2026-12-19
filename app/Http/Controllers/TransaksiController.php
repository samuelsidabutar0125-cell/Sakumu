<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransaksiRequest;
use App\Services\TransaksiService;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function __construct(private TransaksiService $transaksiService) {}

    public function create()
    {
        return view('transaksi.create', [
            'daftarKategori' => $this->transaksiService->daftarKategori(),
        ]);
    }

    public function store(TransaksiRequest $request)
    {
        $this->transaksiService->simpanPengeluaran(Auth::id(), $request->validated());

        return redirect()->route('dashboard')->with('sukses', 'Transaksi berhasil disimpan!');
    }
}
