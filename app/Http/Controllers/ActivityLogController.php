<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Menampilkan riwayat aktivitas pengguna.
     */
    public function index(): View
    {
        $activities = $this->activityLogService->getActivities();

        return view('activity-logs.index', compact('activities'));
    }
}
