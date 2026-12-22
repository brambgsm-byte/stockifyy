<?php

namespace App\Services;

use App\Repositories\ActivityLogRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    protected ActivityLogRepository $activityLogRepository;

    public function __construct(ActivityLogRepository $activityLogRepository)
    {
        $this->activityLogRepository = $activityLogRepository;
    }

    /**
     * Mencatat aktivitas pengguna.
     */
    public static function log(
        string $activity,
        ?string $description = null,
        ?string $module = null
    ): void {
        app(ActivityLogRepository::class)->create([
            'user_id' => Auth::id(),
            'activity' => $activity,
            'description' => $description,
            'module' => $module,
            'ip_address' => Request::ip(),
        ]);
    }

    /**
     * Mengambil riwayat aktivitas dengan filter.
     */
    public function getActivities(array $filters = [], int $perPage = 15)
    {
        return $this->activityLogRepository->paginate($filters, $perPage);
    }

    /**
     * Mengambil aktivitas terbaru.
     */
    public function getLatestActivities(int $limit = 5)
    {
        return $this->activityLogRepository->getLatest($limit);
    }
}
