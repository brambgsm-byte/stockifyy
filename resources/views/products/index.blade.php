<x-app-layout>

    <div class="min-h-screen bg-gray-50">

        {{-- Header Halaman --}}
        <div class="border-b border-gray-200 bg-white px-8 py-6">
            <div class="flex items-center justify-between">

                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Produk
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Kelola data produk barang Stockify.
                    </p>
                </div>

                <a href="{{ route('products.create') }}"
                   class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    + Tambah Produk
                </a>

            </div>
        </div>


        {{-- Isi --}}
        <div class="px-8 py-8">

            {{-- Alert Success --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg border border-gray-200 bg-white px-5 py-4 text-sm text-gray-800">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Card Daftar Produk --}}
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                {{-- Judul Card --}}
                <div class="px-7 py-6">

                    <h2 class="text-xl font-semibold text-gray-900">
                        Daftar Produk
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Daftar produk yang tersedia di sistem.
                    </p>

                </div>


                {{-- Tabel --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm text-gray-600">

                        <thead class="bg-gray-100 text-xs uppercase text-gray-700">

                            <tr>

                                <th scope="col" class="px-6 py-4">
                                    No
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Kode
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Nama Produk
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Kategori
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Supplier
                                </th>

                                <th scope="col" class="px-6 py-4 text-center">
                                    Stok
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Satuan
                                </th>

                                <th scope="col" class="px-6 py-4">
                                    Harga Jual
                                </th>

                                <th scope="col" class="px-6 py-4 text-center">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($products as $index => $product)

                                <tr class="border-b border-gray-200 bg-white">

                                    {{-- No --}}
                                    <td class="px-6 py-5">
                                        {{ $index + 1 }}
                                    </td>


                                    {{-- Kode --}}
                                    <td class="px-6 py-5 font-medium text-gray-900">
                                        {{ $product->code }}
                                    </td>


                                    {{-- Nama --}}
                                    <td class="px-6 py-5 font-medium text-gray-900">
                                        {{ $product->name }}
                                    </td>


                                    {{-- Kategori --}}
                                    <td class="px-6 py-5">
                                        {{ $product->category?->name ?? '-' }}
                                    </td>


                                    {{-- Supplier --}}
                                    <td class="px-6 py-5">
                                        {{ $product->supplier?->name ?? '-' }}
                                    </td>


                                    {{-- Stok --}}
                                    <td class="px-6 py-5 text-center">
                                        {{ $product->stock }}
                                    </td>


                                    {{-- Satuan --}}
                                    <td class="px-6 py-5">
                                        {{ $product->unit }}
                                    </td>


                                    {{-- Harga --}}
                                    <td class="px-6 py-5">
                                        Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                    </td>


                                    {{-- Aksi --}}
                                    <td class="px-6 py-5">

                                        <div class="flex items-center justify-center gap-3">

                                            {{-- Edit --}}
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="inline-flex items-center justify-center rounded-lg bg-yellow-400 px-4 py-2 text-sm font-semibold text-gray-900 transition hover:bg-yellow-500">
                                                Edit
                                            </a>


                                            {{-- Hapus --}}
                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="px-6 py-16 text-center">

                                        <p class="text-base font-medium text-gray-400">
                                            Belum ada produk.
                                        </p>

                                        <p class="mt-2 text-sm text-gray-400">
                                            Silakan tambahkan produk baru.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>