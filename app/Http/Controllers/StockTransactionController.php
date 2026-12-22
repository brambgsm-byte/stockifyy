<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockTransactionRequest;
use App\Services\ActivityLogService;
use App\Services\ProductService;
use App\Services\StockTransactionService;
use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    protected StockTransactionService $stockTransactionService;
    protected ProductService $productService;
    protected SupplierService $supplierService;

    public function __construct(
        StockTransactionService $stockTransactionService,
        ProductService $productService,
        SupplierService $supplierService
    ) {
        $this->stockTransactionService = $stockTransactionService;
        $this->productService = $productService;
        $this->supplierService = $supplierService;
    }

    public function index(): View
    {
        $transactions = $this->stockTransactionService->getAllTransactions();

        return view('stock-transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $products = $this->productService->getAllProducts();
        $suppliers = $this->supplierService->getAllSuppliers();

        return view('stock-transactions.create', compact('products', 'suppliers'));
    }

    public function store(StockTransactionRequest $request): RedirectResponse
    {
        $transaction = $this->stockTransactionService->createTransaction(
            $request->validated()
        );

        $transaction->load('product');

        ActivityLogService::log(
            'Menambahkan transaksi stok',
            'Menambahkan transaksi stok ' . $this->typeLabel($transaction->type) .
            ' untuk produk: ' . ($transaction->product->name ?? '-') .
            ' sebanyak ' . $transaction->quantity,
            'Transaksi Stok'
        );

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Transaksi stok berhasil disimpan dan menunggu konfirmasi Staff Gudang.');
    }

    /**
     * Konfirmasi penerimaan / pengeluaran barang oleh Staff Gudang.
     */
    public function confirm(int $id): RedirectResponse
    {
        $transaction = $this->stockTransactionService->confirmTransaction($id);

        $transaction->load('product');

        ActivityLogService::log(
            'Mengonfirmasi transaksi stok',
            'Mengonfirmasi barang ' . $this->typeLabel($transaction->type) .
            ' untuk produk: ' . ($transaction->product->name ?? '-') .
            ' sebanyak ' . $transaction->quantity .
            ' (status: ' . $transaction->status_label . ')',
            'Transaksi Stok'
        );

        return redirect()
            ->back()
            ->with('success', 'Transaksi stok berhasil dikonfirmasi.');
    }

    /**
     * Menolak transaksi stok oleh Staff Gudang.
     */
    public function reject(int $id): RedirectResponse
    {
        $transaction = $this->stockTransactionService->rejectTransaction($id);

        $transaction->load('product');

        ActivityLogService::log(
            'Menolak transaksi stok',
            'Menolak barang ' . $this->typeLabel($transaction->type) .
            ' untuk produk: ' . ($transaction->product->name ?? '-') .
            ' sebanyak ' . $transaction->quantity,
            'Transaksi Stok'
        );

        return redirect()
            ->back()
            ->with('success', 'Transaksi stok berhasil ditolak.');
    }

    /**
     * Menghapus transaksi stok (hanya Admin, dibatasi di route).
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->stockTransactionService->deleteTransaction($id);

        ActivityLogService::log(
            'Menghapus transaksi stok',
            'Menghapus transaksi stok dengan ID: ' . $id,
            'Transaksi Stok'
        );

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Transaksi stok berhasil dihapus.');
    }

    /**
     * Label jenis transaksi.
     */
    protected function typeLabel(string $type): string
    {
        return $type === 'in' ? 'masuk' : 'keluar';
    }
}
