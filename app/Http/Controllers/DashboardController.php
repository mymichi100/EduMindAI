<?php

namespace App\Http\Controllers;

use App\Services\StudentDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard siswa berdasarkan aktivitas nyata pengguna yang login.
     */
    public function __invoke(Request $request, StudentDashboardService $dashboard): View
    {
        return view('dashboard', $dashboard->build($request->user()));
    }
}
