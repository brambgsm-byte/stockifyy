<?php

namespace App\Services;

use App\Repositories\ActivityLogRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use App\Repositories\SupplierRepository;
use Carbon\Carbon;

class DashboardService
{
    protected ProductRepository $productRepository;
    protected CategoryRepository $categoryRepository;
    protected SupplierRepository $supplierRepository;
    protected StockTransactionRepository $stockTransactionRepository;
    protected ActivityLogRepository $activityLogRepository;

    public function __construct(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        SupplierRepository $supplierRepository,
        StockTransactionRepository $stockTransactionRepository,
        ActivityLogRepository $activityLogRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->supplierRepository = $supplierRepository;
        $this->stockTransactionRepository = $stockTransactionRepository;
        $this->activityLogRepository = $activityLogRepository;
    }

    /**
     * Dashboard Staff Gudang: daftar tugas.
     */
    public function getStaffDashboard(): array
    {
        return [
            // Barang masuk yang perlu diperiksa
            'pendingStockIn' => $this->stockTransactionRepository->getPendingByType('in'),

            // Barang keluar yang perlu disiapkan
            'pendingStockOut' => $this->stockTransactionRepository->getPendingByType('out'),
        ];
    }

    /**
     * Dashboard Admin dan Manajer Gudang.
     *
     * Transaksi masuk/keluar dihitung pada periode tertentu
     * (default: bulan berjalan).
     */
    public function getDashboard(?string $startDate, ?string $endDate, bool $withActivities): array
    {
        $startDate = $startDate ?: Carbon::now()->startOfMonth()->toDateString();
        $endDate = $endDate ?: Carbon::today()->toDateString();

        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }

        $today = Carbon::today()->toDateString();

        $stockPerCategory = $this->productRepository->getStockPerCategory();

        return [
            'totalProducts' => $this->productRepository->count(),
            'totalCategories' => $this->categoryRepository->getAll()->count(),
            'totalSuppliers' => $this->supplierRepository->getAll()->count(),
            'totalStock' => $this->productRepository->sumStock(),

            // Transaksi masuk dan keluar dalam periode tertentu
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalStockIn' => $this->stockTransactionRepository->sumCompletedQuantity('in', $startDate, $endDate),
            'totalStockOut' => $this->stockTransactionRepository->sumCompletedQuantity('out', $startDate, $endDate),

            // Barang masuk dan keluar hari ini
            'todayStockIn' => $this->stockTransactionRepository->sumCompletedQuantity('in', $today, $today),
            'todayStockOut' => $this->stockTransactionRepository->sumCompletedQuantity('out', $today, $today),

            // Stok menipis
            'lowStockProducts' => $this->productRepository->getLowStockProducts(),

            'recentTransactions' => $this->stockTransactionRepository->getLatest(5),

            // Aktivitas pengguna terbaru hanya untuk Admin
            'recentActivities' => $withActivities
                ? $this->activityLogRepository->getLatest(5)
                : collect(),

            // Grafik stok barang per kategori
            'stockChartLabels' => $stockPerCategory->pluck('name')->all(),
            'stockChartData' => $stockPerCategory->pluck('total')->map(fn ($total) => (int) $total)->all(),
        ] + $this->getMonthlyTransactions();
    }

    /**
     * Data transaksi enam bulan terakhir untuk grafik.
     */
    protected function getMonthlyTransactions(): array
    {
        $monthlyStockIn = [];
        $monthlyStockOut = [];
        $monthlyLabels = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = Carbon::now()->startOfMonth()->subMonths($i);

            $monthlyLabels[] = $date->translatedFormat('M Y');

            $monthlyStockIn[] = $this->stockTransactionRepository
                ->sumCompletedQuantityByMonth('in', $date->month, $date->year);

            $monthlyStockOut[] = $this->stockTransactionRepository
                ->sumCompletedQuantityByMonth('out', $date->month, $date->year);
        }

        return compact('monthlyLabels', 'monthlyStockIn', 'monthlyStockOut');
    }
}
