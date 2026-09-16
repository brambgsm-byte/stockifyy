<?php

namespace App\Repositories;

use App\Models\Supplier;

class SupplierRepository
{
    /**
     * Mengambil semua supplier.
     */
    public function getAll()
    {
        return Supplier::orderBy('name', 'asc')->get();
    }

    /**
     * Mengambil supplier berdasarkan ID.
     */
    public function findById(int $id)
    {
        return Supplier::findOrFail($id);
    }

    /**
     * Membuat supplier baru.
     */
    public function create(array $data)
    {
        return Supplier::create($data);
    }

    /**
     * Memperbarui supplier.
     */
    public function update(int $id, array $data)
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->update($data);

        return $supplier->fresh();
    }

    /**
     * Menghapus supplier.
     */
    public function delete(int $id): bool
    {
        $supplier = Supplier::findOrFail($id);

        return (bool) $supplier->delete();
    }
}