<?php

namespace App\Http\Controllers;

use App\Http\Requests\RiwayatRequest;
use App\Services\RiwayatService;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function __construct(private RiwayatService $riwayatService) {}

    public function index(RiwayatRequest $request)
    {
        return view('riwayat', $this->riwayatService->perBulan(Auth::user(), $request->validated('bulan')));
    }
}
