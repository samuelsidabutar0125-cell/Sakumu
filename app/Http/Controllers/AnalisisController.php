<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnalisisRequest;
use App\Services\AnalisisService;
use Illuminate\Support\Facades\Auth;

class AnalisisController extends Controller
{
    public function __construct(private AnalisisService $analisisService) {}

    public function index(AnalisisRequest $request)
    {
        $data = $request->validated();

        return view('analisis', $this->analisisService->rincian(Auth::id(), $data['dari'], $data['sampai']));
    }
}
