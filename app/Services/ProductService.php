<?php

namespace App\Services;

use App\Models\StockTransaction;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Repositories\StockTransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProductService
{
    protected ProductRepository $productRepository;
    protected CategoryRepository $categoryRepository;
    protected StockTransactionRepository $stockTransactionRepository;

    public function __construct(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        StockTransactionRepository $stockTransactionRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->stockTransactionRepository = $stockTransactionRepository;
    }

    /**
     * Menentukan supplier yang otomatis dipilih untuk tiap kategori.
     *
     * Menggunakan supplier default kategori, atau supplier yang
     * paling sering dipakai produk pada kategori tersebut.
     */
    public function getCategorySuppliers()
    {
        $frequentSuppliers = $this->productRepository
            ->getMostUsedSupplierPerCategory();

        return $this->categoryRepository->getAll()
            ->mapWithKeys(fn ($category) => [
                $category->id => $category->supplier_id
                    ?? $frequentSuppliers->get($category->id),
            ]);
    }

    /**
     * Mengambil semua produk untuk ekspor.
     */
    public function getProductsForExport()
    {
        return $this->productRepository->getAllForExport();
    }

    /**
     * Mengambil semua produk.
     */
    public function getAllProducts()
    {
        return $this->productRepository->getAll();
    }

    /**
     * Mengambil produk berdasarkan ID.
     */
    public function getProductById(int $id)
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Membuat produk baru.
     */
    public function createProduct(array $data)
    {
        // Stok awal diisi dari formulir, default 0.
        $data['stock'] = $data['stock'] ?? 0;

        // Satuan diisi otomatis karena field satuan di form produk sudah dihapus.
        $data['unit'] = '-';

        $validatedData = $this->validateData($data);

        return DB::transaction(function () use ($validatedData) {
            $product = $this->productRepository->create($validatedData);

            // Stok awal dicatat sebagai barang masuk agar riwayat stok lengkap.
            if ($product->stock > 0) {
                $this->stockTransactionRepository->create([
                    'product_id' => $product->id,
                    'supplier_id' => $product->supplier_id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'transaction_date' => now()->toDateString(),
                    'description' => 'Stok awal produk',
                    'user_id' => auth()->id(),
                    'status' => StockTransaction::STATUS_RECEIVED,
                ]);
            }

            return $product;
        });
    }

    /**
     * Memperbarui produk.
     */
    public function updateProduct(int $id, array $data)
    {
        // Stok tidak boleh diubah melalui formulir produk.
        unset($data['stock']);

        // Satuan tetap diisi otomatis agar validasi dan database aman.
        $data['unit'] = $data['unit'] ?? '-';

        $validatedData = $this->validateData($data, $id);

        return $this->productRepository->update($id, $validatedData);
    }

    /**
     * Menghapus produk.
     */
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }

    /**
     * Mengambil produk dengan stok rendah.
     */
    public function getLowStockProducts()
    {
        return $this->productRepository->getLowStockProducts();
    }

    /**
     * Validasi data produk.
     */
    protected function validateData(array $data, ?int $id = null): array
    {
        $codeUniqueRule = 'unique:products,code';

        if ($id !== null) {
            $codeUniqueRule .= ',' . $id;
        }

        $validator = Validator::make(
            $data,
            [
                'category_id' => [
                    'required',
                    'integer',
                    'exists:categories,id',
                ],

                'supplier_id' => [
                    'required',
                    'integer',
                    'exists:suppliers,id',
                ],

                'code' => [
                    'required',
                    'string',
                    'max:255',
                    $codeUniqueRule,
                ],

                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'unit' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'purchase_price' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'selling_price' => [
                    'required',
                    'numeric',
                    'min:0',
                ],

                'minimum_stock' => [
                    'required',
                    'integer',
                    'min:0',
                ],

                // Data image sudah berupa path file.
                'image' => [
                    'nullable',
                    'string',
                    'max:255',
                ],

                // Stok awal produk baru.
                'stock' => [
                    'sometimes',
                    'integer',
                    'min:0',
                ],
            ],
            [
                'category_id.required' => 'Kategori produk wajib dipilih.',
                'category_id.integer' => 'Kategori produk tidak valid.',
                'category_id.exists' => 'Kategori yang dipilih tidak tersedia.',

                'supplier_id.required' => 'Supplier produk wajib dipilih.',
                'supplier_id.integer' => 'Supplier produk tidak valid.',
                'supplier_id.exists' => 'Supplier yang dipilih tidak tersedia.',

                'code.required' => 'Kode produk wajib diisi.',
                'code.string' => 'Kode produk harus berupa teks.',
                'code.max' => 'Kode produk maksimal 255 karakter.',
                'code.unique' => 'Kode produk sudah digunakan.',

                'name.required' => 'Nama produk wajib diisi.',
                'name.string' => 'Nama produk harus berupa teks.',
                'name.max' => 'Nama produk maksimal 255 karakter.',

                'description.string' => 'Deskripsi produk harus berupa teks.',
                'description.max' => 'Deskripsi produk maksimal 1000 karakter.',

                'unit.required' => 'Satuan produk wajib diisi.',
                'unit.string' => 'Satuan produk harus berupa teks.',
                'unit.max' => 'Satuan produk maksimal 255 karakter.',

                'purchase_price.required' => 'Harga beli wajib diisi.',
                'purchase_price.numeric' => 'Harga beli harus berupa angka.',
                'purchase_price.min' => 'Harga beli tidak boleh kurang dari 0.',

                'selling_price.required' => 'Harga jual wajib diisi.',
                'selling_price.numeric' => 'Harga jual harus berupa angka.',
                'selling_price.min' => 'Harga jual tidak boleh kurang dari 0.',

                'minimum_stock.required' => 'Minimum stok wajib diisi.',
                'minimum_stock.integer' => 'Minimum stok harus berupa bilangan bulat.',
                'minimum_stock.min' => 'Minimum stok tidak boleh kurang dari 0.',

                'image.string' => 'Data gambar produk tidak valid.',
                'image.max' => 'Path gambar maksimal 255 karakter.',

                'stock.integer' => 'Stok awal harus berupa bilangan bulat.',
                'stock.min' => 'Stok awal tidak boleh kurang dari 0.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}