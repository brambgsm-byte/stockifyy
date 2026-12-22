<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Menampilkan dashboard sesuai role.
     */
    public function index(Request $request): View
    {
        $role = auth()->user()->role;

        // Staff Gudang hanya membutuhkan daftar tugas.
        if ($role === 'staff') {
            return view('dashboard', $this->dashboardService->getStaffDashboard());
        }

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        return view('dashboard', $this->dashboardService->getDashboard(
            $request->input('start_date'),
            $request->input('end_date'),
            $role === 'admin'
        ));
    }
}
