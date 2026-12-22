<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use App\Services\ProductService;
use App\Services\StockOpnameService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    protected StockOpnameService $stockOpnameService;
    protected ProductService $productService;

    public function __construct(
        StockOpnameService $stockOpnameService,
        ProductService $productService
    ) {
        $this->stockOpnameService = $stockOpnameService;
        $this->productService = $productService;
    }

    /**
     * Menampilkan seluruh data Stock Opname.
     */
    public function index(): View
    {
        $opnames = $this->stockOpnameService->getAllOpnames();

        return view('stock-opnames.index', compact('opnames'));
    }

    /**
     * Form tambah Stock Opname.
     */
    public function create(): View
    {
        $products = $this->productService->getAllProducts();

        return view('stock-opnames.create', compact('products'));
    }

    /**
     * Menyimpan Stock Opname baru.
     */
    public function store(Request $request)
    {
        $opname = $this->stockOpnameService->createOpname($request->only([
            'product_id',
            'opname_date',
            'actual_stock',
            'notes',
        ]));

        ActivityLogService::log(
            'Menambahkan stock opname',
            'Menambahkan stock opname untuk produk: ' .
            ($opname->product->name ?? '-') .
            ' dengan stok fisik: ' . $opname->actual_stock,
            'Stock Opname'
        );

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname berhasil disimpan.');
    }

    /**
     * Menampilkan detail Stock Opname.
     */
    public function show(int $id): View
    {
        $opname = $this->stockOpnameService->getOpnameById($id);

        return view('stock-opnames.show', compact('opname'));
    }

    /**
     * Form edit Stock Opname (hanya Admin, dibatasi di route).
     */
    public function edit(int $id): View
    {
        $opname = $this->stockOpnameService->getOpnameById($id);

        $products = $this->productService->getAllProducts();

        return view('stock-opnames.edit', compact('opname', 'products'));
    }

    /**
     * Memperbarui Stock Opname (hanya Admin, dibatasi di route).
     */
    public function update(Request $request, int $id)
    {
        $opname = $this->stockOpnameService->updateOpname($id, $request->only([
            'opname_date',
            'actual_stock',
            'notes',
        ]));

        ActivityLogService::log(
            'Mengubah stock opname',
            'Mengubah stock opname untuk produk: ' .
            ($opname->product->name ?? '-') .
            ' dengan stok fisik: ' . $opname->actual_stock,
            'Stock Opname'
        );

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Stock opname berhasil diperbarui.');
    }

    /**
     * Menghapus Stock Opname (hanya Admin, dibatasi di route).
     */
    public function destroy(int $id)
    {
        $opname = $this->stockOpnameService->deleteOpname($id);

        ActivityLogService::log(
            'Menghapus stock opname',
            'Menghapus stock opname untuk produk: ' . ($opname->product->name ?? '-'),
            'Stock Opname'
        );

        return redirect()
            ->route('stock-opnames.index')
            ->with('success', 'Data stock opname berhasil dihapus.');
    }
}
