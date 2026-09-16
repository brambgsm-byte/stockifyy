<x-app-layout>

    <div class="space-y-6">

        {{-- Header Halaman --}}
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Kategori
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola kategori barang yang tersedia di Stockify.
                </p>
            </div>

            {{-- Tombol Tambah --}}
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">

                <svg class="w-5 h-5 mr-2"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 4v16m8-8H4"/>

                </svg>

                Tambah Kategori

            </a>

        </div>


        {{-- Notifikasi Berhasil --}}
        @if (session('success'))

            <div class="flex items-center p-4 text-sm text-green-800 rounded-lg bg-green-50"
                 role="alert">

                <svg class="w-5 h-5 mr-3"
                     fill="currentColor"
                     viewBox="0 0 20 20">

                    <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                          clip-rule="evenodd"/>

                </svg>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif


        {{-- Tabel Kategori --}}
        <div class="relative overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">

                    <tr>

                        <th scope="col" class="px-6 py-4">
                            No
                        </th>

                        <th scope="col" class="px-6 py-4">
                            Nama Kategori
                        </th>

                        <th scope="col" class="px-6 py-4">
                            Deskripsi
                        </th>

                        <th scope="col" class="px-6 py-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($categories as $index => $category)

                        <tr class="bg-white border-b border-gray-100 hover:bg-gray-50">

                            {{-- Nomor --}}
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $index + 1 }}
                            </td>


                            {{-- Nama --}}
                            <td class="px-6 py-4">

                                <span class="font-semibold text-gray-900">
                                    {{ $category->name }}
                                </span>

                            </td>


                            {{-- Deskripsi --}}
                            <td class="px-6 py-4">

                                @if ($category->description)

                                    {{ $category->description }}

                                @else

                                    <span class="text-gray-400">
                                        Tidak ada deskripsi
                                    </span>

                                @endif

                            </td>


                            {{-- Aksi --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="px-3 py-2 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100">

                                        Edit

                                    </a>


                                    {{-- Hapus --}}
                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-2 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="px-6 py-12 text-center">

                                <div class="flex flex-col items-center">

                                    <svg class="w-12 h-12 mb-3 text-gray-300"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"/>

                                    </svg>

                                    <p class="text-gray-500">
                                        Belum ada kategori.
                                    </p>

                                    <a href="{{ route('categories.create') }}"
                                       class="mt-3 text-sm font-medium text-blue-600 hover:underline">

                                        Tambahkan kategori pertama

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>