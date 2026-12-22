<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StockTransactionService
{
    protected StockTransactionRepository $stockTransactionRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        StockTransactionRepository $stockTransactionRepository,
        ProductRepository $productRepository
    ) {
        $this->stockTransactionRepository = $stockTransactionRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Mengambil semua transaksi stok.
     */
    public function getAllTransactions()
    {
        return $this->stockTransactionRepository->getAll();
    }

    /**
     * Barang masuk yang perlu diperiksa Staff Gudang.
     */
    public function getPendingStockIn()
    {
        return $this->stockTransactionRepository->getPendingByType('in');
    }

    /**
     * Barang keluar yang perlu disiapkan Staff Gudang.
     */
    public function getPendingStockOut()
    {
        return $this->stockTransactionRepository->getPendingByType('out');
    }

    /**
     * Membuat transaksi stok.
     *
     * Transaksi baru berstatus pending. Stok produk belum berubah
     * sampai Staff Gudang mengonfirmasi transaksi.
     */
    public function createTransaction(array $data)
    {
        $validatedData = $this->validateData($data);

        $product = $this->productRepository->findById(
            $validatedData['product_id']
        );

        if ($validatedData['type'] === 'in') {
            // Supplier default mengikuti supplier produk.
            $validatedData['supplier_id'] = $validatedData['supplier_id']
                ?? $product->supplier_id;
        } else {
            // Barang keluar tidak memiliki supplier.
            $validatedData['supplier_id'] = null;

            if ($product->stock < $validatedData['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock . '.',
                ]);
            }
        }

        $validatedData['user_id'] = auth()->id();
        $validatedData['status'] = StockTransaction::STATUS_PENDING;

        return $this->stockTransactionRepository->create($validatedData);
    }

    /**
     * Mengonfirmasi transaksi stok oleh Staff Gudang.
     *
     * Barang masuk menjadi "diterima" dan stok bertambah.
     * Barang keluar menjadi "dikeluarkan" dan stok berkurang.
     */
    public function confirmTransaction(int $id)
    {
        return DB::transaction(function () use ($id) {

            $transaction = $this->stockTransactionRepository->findForUpdate($id);

            $this->ensurePending($transaction);

            $product = $this->productRepository->findForUpdate(
                $transaction->product_id
            );

            if ($transaction->type === 'in') {
                $product->increment('stock', $transaction->quantity);

                return $this->stockTransactionRepository->updateStatus(
                    $transaction,
                    StockTransaction::STATUS_RECEIVED
                );
            }

            if ($product->stock < $transaction->quantity) {
                throw ValidationException::withMessages([
                    'transaction' => 'Stok produk tidak mencukupi untuk mengeluarkan barang. Stok tersedia: ' . $product->stock . '.',
                ]);
            }

            $product->decrement('stock', $transaction->quantity);

            return $this->stockTransactionRepository->updateStatus(
                $transaction,
                StockTransaction::STATUS_DISPATCHED
            );
        });
    }

    /**
     * Menolak transaksi stok. Stok produk tidak berubah.
     */
    public function rejectTransaction(int $id)
    {
        return DB::transaction(function () use ($id) {

            $transaction = $this->stockTransactionRepository->findForUpdate($id);

            $this->ensurePending($transaction);

            return $this->stockTransactionRepository->updateStatus(
                $transaction,
                StockTransaction::STATUS_REJECTED
            );
        });
    }

    /**
     * Menghapus transaksi stok.
     *
     * Stok hanya disesuaikan kembali jika transaksi
     * sudah diterima atau dikeluarkan.
     */
    public function deleteTransaction(int $id): bool
    {
        return DB::transaction(function () use ($id) {

            $transaction = $this->stockTransactionRepository->findForUpdate($id);

            if (in_array($transaction->status, StockTransaction::COMPLETED_STATUSES, true)) {

                $product = $this->productRepository->findForUpdate(
                    $transaction->product_id
                );

                if ($transaction->type === 'in') {

                    if ($product->stock < $transaction->quantity) {
                        throw ValidationException::withMessages([
                            'transaction' =>
                                'Transaksi tidak dapat dihapus karena stok produk tidak mencukupi untuk penyesuaian.',
                        ]);
                    }

                    $product->decrement('stock', $transaction->quantity);
                } else {
                    $product->increment('stock', $transaction->quantity);
                }
            }

            return $this->stockTransactionRepository->delete($id);
        });
    }

    /**
     * Pastikan transaksi masih menunggu konfirmasi.
     */
    protected function ensurePending(StockTransaction $transaction): void
    {
        if ($transaction->status !== StockTransaction::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'transaction' => 'Transaksi ini sudah diproses.',
            ]);
        }
    }

    /**
     * Validasi data transaksi.
     */
    protected function validateData(array $data): array
    {
        $validator = Validator::make(
            $data,
            [
                'product_id' => [
                    'required',
                    'integer',
                    'exists:products,id',
                ],

                'supplier_id' => [
                    'nullable',
                    'integer',
                    'exists:suppliers,id',
                ],

                'type' => [
                    'required',
                    'in:in,out',
                ],

                'quantity' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'transaction_date' => [
                    'required',
                    'date',
                ],

                'description' => [
                    'nullable',
                    'string',
                ],
            ],
            [
                'product_id.required' =>
                    'Produk wajib dipilih.',

                'product_id.exists' =>
                    'Produk yang dipilih tidak tersedia.',

                'supplier_id.exists' =>
                    'Supplier yang dipilih tidak tersedia.',

                'type.required' =>
                    'Jenis transaksi wajib dipilih.',

                'type.in' =>
                    'Jenis transaksi tidak valid.',

                'quantity.required' =>
                    'Jumlah barang wajib diisi.',

                'quantity.integer' =>
                    'Jumlah barang harus berupa bilangan bulat.',

                'quantity.min' =>
                    'Jumlah barang minimal 1.',

                'transaction_date.required' =>
                    'Tanggal transaksi wajib diisi.',

                'transaction_date.date' =>
                    'Format tanggal transaksi tidak valid.',

                'description.string' =>
                    'Keterangan harus berupa teks.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
