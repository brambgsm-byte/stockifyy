<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;

class ActivityLogRepository
{
    /**
     * Menyimpan aktivitas baru.
     */
    public function create(array $data): ActivityLog
    {
        return ActivityLog::create($data);
    }

    /**
     * Mengambil aktivitas dengan paginasi dan filter.
     */
    public function paginate(array $filters = [], int $perPage = 15)
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $userId = $filters['user_id'] ?? null;

        return ActivityLog::with('user')
            ->when($startDate, fn (Builder $query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn (Builder $query) => $query->whereDate('created_at', '<=', $endDate))
            ->when($userId, fn (Builder $query) => $query->where('user_id', $userId))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Aktivitas terbaru.
     */
    public function getLatest(int $limit = 5)
    {
        return ActivityLog::with('user')
            ->latest()
            ->take($limit)
            ->get();
    }
}
