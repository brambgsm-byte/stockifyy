<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Supplier
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola data supplier barang Stockify.
                </p>
            </div>

            <a
                href="{{ route('suppliers.create') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700"
            >
                + Tambah Supplier
            </a>
        </div>
    </x-slot>

    <div class="py-6">

        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            {{-- Pesan sukses --}}
            @if (session('success'))

                <div
                    class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50"
                    role="alert"
                >
                    {{ session('success') }}
                </div>

            @endif


            {{-- Card Supplier --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    {{-- Header --}}
                    <div class="mb-5">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Daftar Supplier
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Daftar supplier yang tersedia di sistem.
                        </p>

                    </div>


                    {{-- Tabel --}}
                    <div class="overflow-x-auto">

                        <table class="w-full text-sm text-left text-gray-500">

                            {{-- Header Tabel --}}
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-100"
                            >

                                <tr>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 whitespace-nowrap"
                                    >
                                        No
                                    </th>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 whitespace-nowrap"
                                    >
                                        Nama Supplier
                                    </th>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 whitespace-nowrap"
                                    >
                                        Alamat
                                    </th>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 whitespace-nowrap"
                                    >
                                        Telepon
                                    </th>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 whitespace-nowrap"
                                    >
                                        Email
                                    </th>

                                    <th
                                        scope="col"
                                        class="px-6 py-3 text-center whitespace-nowrap"
                                    >
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            {{-- Isi Tabel --}}
                            <tbody>

                                @forelse ($suppliers as $supplier)

                                    <tr
                                        class="bg-white border-b hover:bg-gray-50"
                                    >

                                        {{-- Nomor --}}
                                        <td class="px-6 py-4 whitespace-nowrap">

                                            {{ $loop->iteration }}

                                        </td>


                                        {{-- Nama Supplier --}}
                                        <td
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap"
                                        >

                                            {{ $supplier->name }}

                                        </td>


                                        {{-- Alamat --}}
                                        <td
                                            class="px-6 py-4 whitespace-nowrap"
                                        >

                                            {{ $supplier->address ?? '-' }}

                                        </td>


                                        {{-- Telepon --}}
                                        <td
                                            class="px-6 py-4 whitespace-nowrap"
                                        >

                                            {{ $supplier->phone ?? '-' }}

                                        </td>


                                        {{-- Email --}}
                                        <td
                                            class="px-6 py-4 whitespace-nowrap"
                                        >

                                            {{ $supplier->email ?? '-' }}

                                        </td>


                                        {{-- Aksi --}}
                                        <td class="px-6 py-4">

                                            <div
                                                class="flex items-center justify-center"
                                            >

                                                {{-- Tombol Edit --}}
                                                <a
                                                    href="{{ route('suppliers.edit', $supplier->id) }}"
                                                    style="
                                                        display: inline-block;
                                                        padding: 8px 14px;
                                                        margin-right: 12px;
                                                        background-color: #facc15;
                                                        color: #111827;
                                                        border-radius: 8px;
                                                        font-size: 12px;
                                                        font-weight: 600;
                                                        text-decoration: none;
                                                        white-space: nowrap;
                                                    "
                                                >
                                                    Edit
                                                </a>


                                                {{-- Tombol Hapus --}}
                                                <form
                                                    action="{{ route('suppliers.destroy', $supplier->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier ini?')"
                                                >

                                                    @csrf

                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        style="
                                                            display: inline-block;
                                                            padding: 8px 14px;
                                                            background-color: #dc2626;
                                                            color: #ffffff;
                                                            border: none;
                                                            border-radius: 8px;
                                                            font-size: 12px;
                                                            font-weight: 600;
                                                            cursor: pointer;
                                                            white-space: nowrap;
                                                        "
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    {{-- Jika Belum Ada Supplier --}}
                                    <tr>

                                        <td
                                            colspan="6"
                                            class="px-6 py-10 text-center"
                                        >

                                            <div
                                                class="flex flex-col items-center"
                                            >

                                                {{-- Icon --}}
                                                <svg
                                                    class="w-12 h-12 mb-3 text-gray-400"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >

                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"
                                                    />

                                                </svg>


                                                <p
                                                    class="text-sm font-medium text-gray-600"
                                                >
                                                    Belum ada supplier
                                                </p>


                                                <p
                                                    class="mt-1 text-sm text-gray-400"
                                                >
                                                    Silakan tambahkan supplier
                                                    terlebih dahulu.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>