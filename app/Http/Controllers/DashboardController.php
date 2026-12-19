<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        return view('dashboard', ['user' => Auth::user()] + $this->dashboardService->ringkasan(Auth::id()));
    }
}
