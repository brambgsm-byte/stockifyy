<?php

namespace App\Repositories;

use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Builder;

class StockTransactionRepository
{
    /**
     * Mengambil semua transaksi stok.
     */
    public function getAll()
    {
        return StockTransaction::with([
                'product.supplier',
                'supplier',
                'user',
            ])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Mencari transaksi berdasarkan ID.
     */
    public function findById(int $id)
    {
        return StockTransaction::with([
                'product.supplier',
                'supplier',
                'user',
            ])
            ->findOrFail($id);
    }

    /**
     * Mencari transaksi dan menguncinya untuk diperbarui.
     */
    public function findForUpdate(int $id): StockTransaction
    {
        return StockTransaction::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Membuat transaksi baru.
     */
    public function create(array $data)
    {
        return StockTransaction::create($data);
    }

    /**
     * Memperbarui status transaksi.
     */
    public function updateStatus(StockTransaction $transaction, string $status): StockTransaction
    {
        $transaction->status = $status;
        $transaction->save();

        return $transaction;
    }

    /**
     * Menghapus transaksi.
     */
    public function delete(int $id): bool
    {
        $transaction = StockTransaction::findOrFail($id);

        return (bool) $transaction->delete();
    }

    /**
     * Mengambil transaksi berdasarkan produk.
     */
    public function getByProductId(int $productId)
    {
        return StockTransaction::where('product_id', $productId)
            ->with([
                'product.supplier',
                'supplier',
                'user',
            ])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Transaksi pending berdasarkan jenis (tugas Staff Gudang).
     */
    public function getPendingByType(string $type)
    {
        return StockTransaction::with(['product', 'supplier', 'user'])
            ->where('type', $type)
            ->where('status', StockTransaction::STATUS_PENDING)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Total jumlah barang dari transaksi yang sudah selesai.
     */
    public function sumCompletedQuantity(
        string $type,
        ?string $startDate = null,
        ?string $endDate = null
    ): int {
        return (int) StockTransaction::completed()
            ->where('type', $type)
            ->when($startDate, fn (Builder $query) => $query->whereDate('transaction_date', '>=', $startDate))
            ->when($endDate, fn (Builder $query) => $query->whereDate('transaction_date', '<=', $endDate))
            ->sum('quantity');
    }

    /**
     * Total barang masuk/keluar per bulan.
     */
    public function sumCompletedQuantityByMonth(string $type, int $month, int $year): int
    {
        return (int) StockTransaction::completed()
            ->where('type', $type)
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->sum('quantity');
    }

    /**
     * Transaksi terbaru.
     */
    public function getLatest(int $limit = 5)
    {
        return StockTransaction::with(['product', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->take($limit)
            ->get();
    }

    /**
     * Transaksi untuk laporan dengan filter.
     */
    public function getFiltered(array $filters)
    {
        return $this->filteredQuery($filters)
            ->with(['product.category', 'supplier', 'user'])
            ->latest('transaction_date')
            ->latest('id')
            ->get();
    }

    /**
     * Query transaksi dengan filter laporan.
     */
    public function filteredQuery(array $filters): Builder
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $type = $filters['type'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $status = $filters['status'] ?? null;
        $completedOnly = $filters['completed_only'] ?? false;

        return StockTransaction::query()
            ->when($completedOnly, fn (Builder $query) => $query->completed())
            ->when($startDate, fn (Builder $query) => $query->whereDate('transaction_date', '>=', $startDate))
            ->when($endDate, fn (Builder $query) => $query->whereDate('transaction_date', '<=', $endDate))
            ->when($type, fn (Builder $query) => $query->where('type', $type))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->when($categoryId, function (Builder $query) use ($categoryId) {
                $query->whereHas('product', function (Builder $productQuery) use ($categoryId) {
                    $productQuery->where('category_id', $categoryId);
                });
            });
    }
}
