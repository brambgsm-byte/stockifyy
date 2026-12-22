<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\View\View;

class StockManagementController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Menampilkan halaman manajemen stok.
     */
    public function index(): View
    {
        $products = $this->productService->getAllProducts();

        return view('stock-management.index', compact('products'));
    }
}
