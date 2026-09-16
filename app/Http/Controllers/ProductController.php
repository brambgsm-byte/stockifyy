<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Supplier;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Menampilkan daftar produk.
     */
    public function index()
    {
        $products = $this->productService->getAllProducts();

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk.
     */
    public function create()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('products.create', compact(
            'categories',
            'suppliers'
        ));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        $this->productService->createProduct(
            $request->only([
                'category_id',
                'supplier_id',
                'code',
                'name',
                'description',
                'unit',
                'purchase_price',
                'selling_price',
                'stock',
                'minimum_stock',
                'image',
            ])
        );

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit produk.
     */
    public function edit(int $id)
    {
        $product = $this->productService->getProductById($id);

        $categories = Category::orderBy('name', 'asc')->get();
        $suppliers = Supplier::orderBy('name', 'asc')->get();

        return view('products.edit', compact(
            'product',
            'categories',
            'suppliers'
        ));
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, int $id)
    {
        $this->productService->updateProduct(
            $id,
            $request->only([
                'category_id',
                'supplier_id',
                'code',
                'name',
                'description',
                'unit',
                'purchase_price',
                'selling_price',
                'stock',
                'minimum_stock',
                'image',
            ])
        );

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(int $id)
    {
        $this->productService->deleteProduct($id);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}