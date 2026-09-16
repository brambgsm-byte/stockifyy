<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        {{-- Header --}}
        <div class="border-b border-gray-200 bg-white">
            <div class="px-8 py-6">

                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Tambah Produk
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Tambahkan produk baru ke dalam sistem Stockify.
                        </p>
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="rounded-lg bg-gray-200 px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-300">
                        Kembali
                    </a>

                </div>

            </div>
        </div>


        {{-- Content --}}
        <div class="px-8 py-8">

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">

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


            {{-- Form --}}
            <div class="mx-auto max-w-4xl rounded-xl bg-white p-8 shadow-sm">

                <h2 class="mb-1 text-xl font-semibold text-gray-900">
                    Form Produk
                </h2>

                <p class="mb-8 text-sm text-gray-500">
                    Isi informasi produk dengan lengkap.
                </p>


                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf


                    {{-- Kategori --}}
                    <div class="mb-6">

                        <label for="category_id"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Kategori <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Supplier --}}
                    <div class="mb-6">

                        <label for="supplier_id"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Supplier <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="supplier_id"
                            name="supplier_id"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Supplier --
                            </option>

                            @foreach ($suppliers as $supplier)

                                <option
                                    value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>

                                    {{ $supplier->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Kode Produk --}}
                    <div class="mb-6">

                        <label for="code"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Kode Produk <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code') }}"
                            placeholder="Contoh: PRD-001"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Nama Produk --}}
                    <div class="mb-6">

                        <label for="name"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Nama Produk <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Laptop ASUS"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Deskripsi --}}
                    <div class="mb-6">

                        <label for="description"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Masukkan deskripsi produk..."
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>

                    </div>


                    {{-- Satuan --}}
                    <div class="mb-6">

                        <label for="unit"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Satuan <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit') }}"
                            placeholder="Contoh: pcs, box, unit"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Harga Beli --}}
                    <div class="mb-6">

                        <label for="purchase_price"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Harga Beli <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="purchase_price"
                            name="purchase_price"
                            value="{{ old('purchase_price', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Harga Jual --}}
                    <div class="mb-6">

                        <label for="selling_price"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Harga Jual <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="selling_price"
                            name="selling_price"
                            value="{{ old('selling_price', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Stok --}}
                    <div class="mb-6">

                        <label for="stock"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Stok Awal <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                    </div>


                    {{-- Minimum Stock --}}
                    <div class="mb-6">

                        <label for="minimum_stock"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Minimum Stok
                        </label>

                        <input
                            type="number"
                            id="minimum_stock"
                            name="minimum_stock"
                            value="{{ old('minimum_stock', 0) }}"
                            min="0"
                            class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500">

                        <p class="mt-1 text-xs text-gray-500">
                            Digunakan sebagai batas peringatan stok minimum.
                        </p>

                    </div>


                    {{-- Gambar --}}
                    <div class="mb-8">

                        <label for="image"
                               class="mb-2 block text-sm font-medium text-gray-900">
                            Gambar Produk
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/*"
                            class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-gray-50 text-sm text-gray-900">

                        <p class="mt-1 text-xs text-gray-500">
                            Format gambar: JPG, JPEG, PNG. Maksimal 2 MB.
                        </p>

                    </div>


                    {{-- Button --}}
                    <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-6">

                        <a href="{{ route('products.index') }}"
                           class="rounded-lg bg-gray-200 px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-300">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700">

                            Simpan Produk

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>