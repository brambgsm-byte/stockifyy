<?php

namespace App\Services;

use App\Repositories\ActivityLogRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReportService
{
    protected StockTransactionRepository $stockTransactionRepository;
    protected ProductRepository $productRepository;
    protected CategoryRepository $categoryRepository;
    protected ActivityLogRepository $activityLogRepository;
    protected UserRepository $userRepository;

    public function __construct(
        StockTransactionRepository $stockTransactionRepository,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        ActivityLogRepository $activityLogRepository,
        UserRepository $userRepository
    ) {
        $this->stockTransactionRepository = $stockTransactionRepository;
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->activityLogRepository = $activityLogRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Validasi filter laporan stok.
     */
    public function validateFilters(array $filters): array
    {
        $validator = Validator::make(
            $filters,
            [
                'start_date' => ['nullable', 'date'],
                'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
                'type' => ['nullable', 'in:in,out'],
                'category_id' => ['nullable', 'exists:categories,id'],
            ],
            [
                'start_date.date' => 'Tanggal mulai tidak valid.',
                'end_date.date' => 'Tanggal akhir tidak valid.',
                'end_date.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal mulai.',
                'type.in' => 'Jenis transaksi tidak valid.',
                'category_id.exists' => 'Kategori tidak tersedia.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * Data laporan stok barang dan transaksi masuk/keluar.
     *
     * Hanya transaksi yang sudah diterima / dikeluarkan
     * yang dihitung sebagai barang masuk dan keluar.
     */
    public function getStockReport(array $filters): array
    {
        $filters['completed_only'] = true;

        $categoryId = $filters['category_id'] ?? null;

        $transactions = $this->stockTransactionRepository->getFiltered($filters);
        $products = $this->productRepository->getByCategory($categoryId ? (int) $categoryId : null);

        return [
            'transactions' => $transactions,
            'products' => $products,
            'totalProducts' => $products->count(),
            'totalStock' => $products->sum('stock'),
            'totalStockIn' => $transactions->where('type', 'in')->sum('quantity'),
            'totalStockOut' => $transactions->where('type', 'out')->sum('quantity'),
            'startDate' => $filters['start_date'] ?? null,
            'endDate' => $filters['end_date'] ?? null,
            'type' => $filters['type'] ?? null,
            'categoryId' => $categoryId,
        ];
    }

    /**
     * Daftar kategori untuk filter laporan.
     */
    public function getCategories()
    {
        return $this->categoryRepository->getAll();
    }

    /**
     * Query transaksi untuk ekspor Excel.
     */
    public function getExportQuery(array $filters)
    {
        $filters['completed_only'] = true;

        return $this->stockTransactionRepository
            ->filteredQuery($filters)
            ->with(['product.category', 'supplier', 'user'])
            ->latest('transaction_date')
            ->latest('id');
    }

    /**
     * Data laporan aktivitas pengguna.
     */
    public function getActivityReport(array $filters): array
    {
        return [
            'activities' => $this->activityLogRepository->paginate($filters),
            'users' => $this->userRepository->getAllOrderedByName(),
            'startDate' => $filters['start_date'] ?? null,
            'endDate' => $filters['end_date'] ?? null,
            'userId' => $filters['user_id'] ?? null,
        ];
    }
}
