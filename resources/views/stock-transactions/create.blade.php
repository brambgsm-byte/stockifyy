@extends('layouts.app')

@section('title', 'Tambah Transaksi - Stockify')

@section('page-title', 'Tambah Transaksi Stok')

@section('content')
    <div class="min-h-screen bg-gray-50">

        {{-- Header Halaman --}}
        <div class="border-b border-gray-200 bg-white px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Tambah Transaksi Stok
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Catat transaksi barang masuk atau barang keluar.
                    </p>
                </div>

                <a href="{{ route('stock-transactions.index') }}"
                   class="rounded-lg bg-gray-200 px-5 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-300">
                    Kembali
                </a>
            </div>
        </div>

        {{-- Konten --}}
        <div class="px-8 py-8">

            {{-- Pesan Error Validasi --}}
            @if ($errors->any())
                <div class="mx-auto mb-6 max-w-4xl rounded-lg border border-red-200 bg-red-50 p-4">
                    <div class="mb-2 font-semibold text-red-700">
                        Terdapat kesalahan:
                    </div>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Transaksi --}}
            <div class="mx-auto max-w-4xl rounded-xl bg-white p-8 shadow-sm">

                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900">
                        Form Transaksi
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Isi data transaksi dengan lengkap dan benar.
                    </p>
                </div>

                <form action="{{ route('stock-transactions.store') }}"
                      method="POST">
                    @csrf

                    {{-- Produk --}}
                    <div class="mb-6">
                        <label for="product_id"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Produk <span class="text-red-500">*</span>
                        </label>

                        <select id="product_id"
                                name="product_id"
                                required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Produk --
                            </option>

                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    data-supplier-id="{{ $product->supplier_id }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                    ({{ $product->code }})
                                    - Stok: {{ $product->stock }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis Transaksi --}}
                    <div class="mb-6">
                        <label for="type"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Jenis Transaksi <span class="text-red-500">*</span>
                        </label>

                        <select id="type"
                                name="type"
                                required
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Jenis Transaksi --
                            </option>

                            <option value="in"
                                {{ old('type') === 'in' ? 'selected' : '' }}>
                                Barang Masuk
                            </option>

                            <option value="out"
                                {{ old('type') === 'out' ? 'selected' : '' }}>
                                Barang Keluar
                            </option>
                        </select>
                    </div>

                    {{-- Supplier (hanya untuk barang masuk) --}}
                    <div class="mb-6" id="supplier-field">
                        <label for="supplier_id"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Supplier <span class="text-red-500">*</span>
                        </label>

                        <select id="supplier_id"
                                name="supplier_id"
                                class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Supplier --
                            </option>

                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>

                        <p class="mt-2 text-xs text-gray-500">
                            Otomatis terisi sesuai supplier produk, dapat diganti jika barang datang dari supplier lain.
                        </p>
                    </div>

                    {{-- Jumlah Barang --}}
                    <div class="mb-6">
                        <label for="quantity"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Jumlah Barang <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                               id="quantity"
                               name="quantity"
                               value="{{ old('quantity') }}"
                               min="1"
                               required
                               placeholder="Contoh: 10"
                               class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    {{-- Tanggal Transaksi --}}
                    <div class="mb-6">
                        <label for="transaction_date"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Tanggal Transaksi <span class="text-red-500">*</span>
                        </label>

                        <input type="date"
                               id="transaction_date"
                               name="transaction_date"
                               value="{{ old('transaction_date', date('Y-m-d')) }}"
                               required
                               class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    {{-- Keterangan --}}
                    <div class="mb-8">
                        <label for="description"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Keterangan
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Contoh: Pembelian barang dari supplier..."
                                  class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                    </div>

                    <p class="mb-6 rounded-lg bg-blue-50 p-4 text-sm text-blue-700">
                        Transaksi akan berstatus <strong>Pending</strong> dan stok produk baru berubah
                        setelah Staff Gudang mengonfirmasi penerimaan atau pengeluaran barang.
                        Produk belum terdaftar?
                        <a href="{{ route('products.create') }}" class="font-semibold underline">Tambah produk baru</a>.
                    </p>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">

                        <a href="{{ route('stock-transactions.index') }}"
                           class="rounded-lg bg-gray-200 px-6 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-300">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Simpan Transaksi
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productSelect = document.getElementById('product_id');
            const typeSelect = document.getElementById('type');
            const supplierField = document.getElementById('supplier-field');
            const supplierSelect = document.getElementById('supplier_id');

            // Supplier hanya dipilih untuk barang masuk.
            function toggleSupplier() {
                const isStockIn = typeSelect.value === 'in';

                supplierField.classList.toggle('hidden', !isStockIn);
                supplierSelect.required = isStockIn;
                supplierSelect.disabled = !isStockIn;
            }

            // Supplier otomatis mengikuti supplier produk.
            productSelect.addEventListener('change', function () {
                const supplierId = this.selectedOptions[0]?.dataset.supplierId;

                if (supplierId) {
                    supplierSelect.value = supplierId;
                }
            });

            typeSelect.addEventListener('change', toggleSupplier);
            toggleSupplier();
        });
    </script>
@endsection