<?php

namespace App\Services;

use App\Models\StockOpname;
use App\Repositories\ProductRepository;
use App\Repositories\StockOpnameRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    protected StockOpnameRepository $stockOpnameRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        StockOpnameRepository $stockOpnameRepository,
        ProductRepository $productRepository
    ) {
        $this->stockOpnameRepository = $stockOpnameRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Mengambil seluruh data stock opname.
     */
    public function getAllOpnames()
    {
        return $this->stockOpnameRepository->getAll();
    }

    /**
     * Mengambil stock opname berdasarkan ID.
     */
    public function getOpnameById(int $id): StockOpname
    {
        return $this->stockOpnameRepository->findById($id);
    }

    /**
     * Menyimpan stock opname baru.
     *
     * Setelah stock opname, stok sistem mengikuti stok fisik.
     */
    public function createOpname(array $data): StockOpname
    {
        $validated = $this->validateData($data, true);

        return DB::transaction(function () use ($validated) {

            $product = $this->productRepository->findForUpdate(
                $validated['product_id']
            );

            // Stok sistem sebelum dilakukan stock opname
            $systemStock = (int) $product->stock;

            // Stok fisik hasil stock opname
            $actualStock = (int) $validated['actual_stock'];

            $opname = $this->stockOpnameRepository->create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'opname_date' => $validated['opname_date'],
                'system_stock' => $systemStock,
                'actual_stock' => $actualStock,
                'difference' => $actualStock - $systemStock,
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->update([
                'stock' => $actualStock,
            ]);

            return $opname->load('product');
        });
    }

    /**
     * Memperbarui stock opname.
     *
     * Koreksi lama dibatalkan lalu koreksi baru diterapkan.
     */
    public function updateOpname(int $id, array $data): StockOpname
    {
        $validated = $this->validateData($data, false);

        return DB::transaction(function () use ($validated, $id) {

            $opname = $this->stockOpnameRepository->findForUpdate($id);

            $product = $this->productRepository->findForUpdate(
                $opname->product_id
            );

            // Stok sistem histori tetap menggunakan nilai awal opname.
            $systemStock = (int) $opname->system_stock;

            $newActualStock = (int) $validated['actual_stock'];
            $newDifference = $newActualStock - $systemStock;

            // Batalkan koreksi lama.
            $stockAfterRemovingOldAdjustment =
                (int) $product->stock - (int) $opname->difference;

            if ($stockAfterRemovingOldAdjustment < 0) {
                throw ValidationException::withMessages([
                    'actual_stock' => 'Stock opname tidak dapat diperbarui karena pembatalan koreksi lama membuat stok menjadi negatif.',
                ]);
            }

            // Terapkan koreksi baru.
            $newProductStock = $stockAfterRemovingOldAdjustment + $newDifference;

            if ($newProductStock < 0) {
                throw ValidationException::withMessages([
                    'actual_stock' => 'Stock opname tidak dapat diperbarui karena koreksi baru membuat stok menjadi negatif.',
                ]);
            }

            $product->update([
                'stock' => $newProductStock,
            ]);

            return $this->stockOpnameRepository->update($opname, [
                'opname_date' => $validated['opname_date'],
                'system_stock' => $systemStock,
                'actual_stock' => $newActualStock,
                'difference' => $newDifference,
                'notes' => $validated['notes'] ?? null,
            ])->load('product');
        });
    }

    /**
     * Menghapus stock opname dan membatalkan koreksinya.
     */
    public function deleteOpname(int $id): StockOpname
    {
        return DB::transaction(function () use ($id) {

            $opname = $this->stockOpnameRepository->findForUpdate($id);

            $product = $this->productRepository->findForUpdate(
                $opname->product_id
            );

            $newProductStock = (int) $product->stock - (int) $opname->difference;

            if ($newProductStock < 0) {
                throw ValidationException::withMessages([
                    'opname' => 'Stock opname tidak dapat dihapus karena pembatalan koreksi membuat stok menjadi negatif.',
                ]);
            }

            $product->update([
                'stock' => $newProductStock,
            ]);

            $opname->load('product');

            $this->stockOpnameRepository->delete($opname);

            return $opname;
        });
    }

    /**
     * Validasi data stock opname.
     */
    protected function validateData(array $data, bool $isCreate): array
    {
        $rules = [
            'opname_date' => [
                'required',
                'date',
            ],

            'actual_stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];

        if ($isCreate) {
            $rules['product_id'] = [
                'required',
                'exists:products,id',
            ];
        }

        $validator = Validator::make($data, $rules, [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk yang dipilih tidak tersedia.',
            'opname_date.required' => 'Tanggal stock opname wajib diisi.',
            'opname_date.date' => 'Format tanggal stock opname tidak valid.',
            'actual_stock.required' => 'Stok fisik wajib diisi.',
            'actual_stock.integer' => 'Stok fisik harus berupa bilangan bulat.',
            'actual_stock.min' => 'Stok fisik tidak boleh kurang dari 0.',
            'notes.string' => 'Catatan harus berupa teks.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
