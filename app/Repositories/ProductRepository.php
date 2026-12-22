<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductRepository
{
    /**
     * Mengambil semua produk.
     */
    public function getAll()
    {
        return Product::with(['category', 'supplier'])
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Mengambil produk berdasarkan ID.
     */
    public function findById(int $id)
    {
        return Product::with(['category', 'supplier'])
            ->findOrFail($id);
    }

    /**
     * Supplier yang paling sering dipakai produk pada tiap kategori.
     */
    public function getMostUsedSupplierPerCategory()
    {
        return Product::query()
            ->select('category_id', 'supplier_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('supplier_id')
            ->groupBy('category_id', 'supplier_id')
            ->orderByDesc('total')
            ->get()
            ->unique('category_id')
            ->pluck('supplier_id', 'category_id');
    }

    /**
     * Mengambil produk untuk ekspor beserta relasinya.
     */
    public function getAllForExport()
    {
        return Product::with(['category', 'supplier'])
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Menghitung produk pada kategori tertentu.
     */
    public function countByCategory(int $categoryId): int
    {
        return Product::where('category_id', $categoryId)->count();
    }

    /**
     * Menghitung produk dari supplier tertentu.
     */
    public function countBySupplier(int $supplierId): int
    {
        return Product::where('supplier_id', $supplierId)->count();
    }

    /**
     * Menghitung jumlah produk.
     */
    public function count(): int
    {
        return Product::count();
    }

    /**
     * Menghitung total stok seluruh produk.
     */
    public function sumStock(): int
    {
        return (int) Product::sum('stock');
    }

    /**
     * Total stok per kategori untuk grafik.
     */
    public function getStockPerCategory()
    {
        return Product::query()
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->select('categories.name', DB::raw('SUM(products.stock) as total'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->get();
    }

    /**
     * Mengambil produk dengan filter kategori.
     */
    public function getByCategory(?int $categoryId)
    {
        return Product::with('category')
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengunci produk untuk perubahan stok.
     */
    public function findForUpdate(int $id): Product
    {
        return Product::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Membuat produk baru.
     */
    public function create(array $data)
    {
        return Product::create($data);
    }

    /**
     * Memperbarui produk.
     */
    public function update(int $id, array $data)
    {
        $product = Product::findOrFail($id);

        $product->update($data);

        return $product->fresh([
            'category',
            'supplier',
        ]);
    }

    /**
     * Menghapus produk.
     */
    public function delete(int $id): bool
    {
        $product = Product::findOrFail($id);

        return (bool) $product->delete();
    }

    /**
     * Mencari produk berdasarkan kode.
     */
    public function findByCode(string $code)
    {
        return Product::where('code', $code)->first();
    }

    /**
     * Mengambil produk dengan stok rendah.
     */
    public function getLowStockProducts()
    {
        return Product::whereColumn(
                'stock',
                '<=',
                'minimum_stock'
            )
            ->with(['category', 'supplier'])
            ->orderBy('stock', 'asc')
            ->get();
    }
}