<?php

namespace App\Repositories;

use App\Models\StockOpname;

class StockOpnameRepository
{
    /**
     * Mengambil seluruh data stock opname.
     */
    public function getAll()
    {
        return StockOpname::with(['product', 'user'])
            ->latest('opname_date')
            ->latest()
            ->get();
    }

    /**
     * Mengambil stock opname berdasarkan ID.
     */
    public function findById(int $id, array $relations = ['product.category', 'user']): StockOpname
    {
        return StockOpname::with($relations)->findOrFail($id);
    }

    /**
     * Mengambil stock opname dan menguncinya untuk diperbarui.
     */
    public function findForUpdate(int $id): StockOpname
    {
        return StockOpname::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * Membuat stock opname baru.
     */
    public function create(array $data): StockOpname
    {
        return StockOpname::create($data);
    }

    /**
     * Memperbarui stock opname.
     */
    public function update(StockOpname $opname, array $data): StockOpname
    {
        $opname->update($data);

        return $opname;
    }

    /**
     * Menghapus stock opname.
     */
    public function delete(StockOpname $opname): bool
    {
        return (bool) $opname->delete();
    }
}
