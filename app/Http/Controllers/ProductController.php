<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Services\ActivityLogService;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\SupplierService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class ProductController extends Controller
{
    protected ProductService $productService;
    protected CategoryService $categoryService;
    protected SupplierService $supplierService;

    public function __construct(
        ProductService $productService,
        CategoryService $categoryService,
        SupplierService $supplierService
    ) {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->supplierService = $supplierService;
    }

    /**
     * Mengekspor data produk ke Excel.
     */
    public function export()
    {
        $fileName = 'data-produk-' . now()->format('Y-m-d-His') . '.xlsx';

        ActivityLogService::log(
            'Mengekspor produk',
            'Mengekspor data produk ke Excel',
            'Produk'
        );

        return Excel::download(
            new ProductExport($this->productService->getProductsForExport()),
            $fileName
        );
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
     * Menampilkan detail produk.
     */
    public function show(int $id)
    {
        $product = $this->productService->getProductById($id);

        return view('products.show', compact('product'));
    }

    /**
     * Menampilkan halaman tambah produk.
     */
    public function create()
    {
        $categories = $this->categoryService->getAllCategories();
        $suppliers = $this->supplierService->getAllSuppliers();
        $categorySuppliers = $this->productService->getCategorySuppliers();

        return view('products.create', compact(
            'categories',
            'suppliers',
            'categorySuppliers'
        ));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request)
    {
        // Validasi file gambar.
        $request->validate([
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'image.image' => 'File yang dipilih harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = $request->only([
            'category_id',
            'supplier_id',
            'code',
            'name',
            'description',
            'purchase_price',
            'selling_price',
            'minimum_stock',
            'stock',
        ]);

        $data['unit'] = '-';

        $imagePath = null;

        try {
            // Menyimpan gambar jika tersedia.
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store(
                    'products',
                    'public'
                );

                $data['image'] = $imagePath;
            }

            $product = $this->productService->createProduct($data);

            ActivityLogService::log(
                'Menambahkan produk',
                'Menambahkan produk baru: ' . ($product->name ?? '-') .
                ' (Kode: ' . ($product->code ?? '-') . ')',
                'Produk'
            );

            return redirect()
                ->route('products.index')
                ->with('success', 'Produk berhasil ditambahkan.');
        } catch (Throwable $e) {
            // Menghapus gambar jika proses penyimpanan produk gagal.
            if (
                $imagePath &&
                Storage::disk('public')->exists($imagePath)
            ) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }
    }

    /**
     * Menampilkan halaman edit produk.
     */
    public function edit(int $id)
    {
        $product = $this->productService->getProductById($id);

        $categories = $this->categoryService->getAllCategories();
        $suppliers = $this->supplierService->getAllSuppliers();
        $categorySuppliers = $this->productService->getCategorySuppliers();

        return view('products.edit', compact(
            'product',
            'categories',
            'suppliers',
            'categorySuppliers'
        ));
    }

    /**
     * Memperbarui data produk.
     */
    public function update(Request $request, int $id)
    {
        $product = $this->productService->getProductById($id);

        // Validasi file gambar baru.
        $request->validate([
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'image.image' => 'File yang dipilih harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = $request->only([
            'category_id',
            'supplier_id',
            'code',
            'name',
            'description',
            'purchase_price',
            'selling_price',
            'minimum_stock',
        ]);

        $data['unit'] = $product->unit ?: '-';

        $oldImagePath = $product->image;
        $newImagePath = null;

        try {
            // Menyimpan gambar baru jika dipilih.
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store(
                    'products',
                    'public'
                );

                $data['image'] = $newImagePath;
            }

            // Memperbarui data produk terlebih dahulu.
            $this->productService->updateProduct($id, $data);

            // Menghapus gambar lama setelah update berhasil.
            if (
                $newImagePath &&
                $oldImagePath &&
                Storage::disk('public')->exists($oldImagePath)
            ) {
                Storage::disk('public')->delete($oldImagePath);
            }

            ActivityLogService::log(
                'Mengubah produk',
                'Mengubah produk: ' . ($data['name'] ?? '-') .
                ' (Kode: ' . ($data['code'] ?? '-') . ')',
                'Produk'
            );

            return redirect()
                ->route('products.index')
                ->with('success', 'Produk berhasil diperbarui.');
        } catch (Throwable $e) {
            // Menghapus gambar baru jika proses update gagal.
            if (
                $newImagePath &&
                Storage::disk('public')->exists($newImagePath)
            ) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }
    }

    /**
     * Menghapus produk.
     */
    public function destroy(int $id)
    {
        $product = $this->productService->getProductById($id);

        $imagePath = $product->image;

        // Menghapus data produk terlebih dahulu.
        $this->productService->deleteProduct($id);

        // Menghapus gambar setelah produk berhasil dihapus.
        if (
            $imagePath &&
            Storage::disk('public')->exists($imagePath)
        ) {
            Storage::disk('public')->delete($imagePath);
        }

        ActivityLogService::log(
            'Menghapus produk',
            'Menghapus produk: ' . $product->name .
            ' (Kode: ' . $product->code . ')',
            'Produk'
        );

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}