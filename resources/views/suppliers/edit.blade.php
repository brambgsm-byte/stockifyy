<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                Edit Supplier
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi supplier pada sistem Stockify.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    {{-- Judul Form --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800">
                            Form Edit Supplier
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Perbarui data supplier sesuai informasi terbaru.
                        </p>
                    </div>

                    {{-- Error Validasi --}}
                    @if ($errors->any())
                        <div class="p-4 mb-6 text-sm text-red-800 rounded-lg bg-red-50">

                            <p class="mb-2 font-medium">
                                Terdapat kesalahan:
                            </p>

                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif

                    {{-- Form --}}
                    <form
                        action="{{ route('suppliers.update', $supplier->id) }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')

                        {{-- Nama Supplier --}}
                        <div class="mb-5">

                            <label
                                for="name"
                                class="block mb-2 text-sm font-medium text-gray-900"
                            >
                                Nama Supplier
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $supplier->name) }}"
                                placeholder="Masukkan nama supplier"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            >

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Alamat --}}
                        <div class="mb-5">

                            <label
                                for="address"
                                class="block mb-2 text-sm font-medium text-gray-900"
                            >
                                Alamat
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="4"
                                placeholder="Masukkan alamat supplier"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            >{{ old('address', $supplier->address) }}</textarea>

                            @error('address')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Nomor Telepon --}}
                        <div class="mb-5">

                            <label
                                for="phone"
                                class="block mb-2 text-sm font-medium text-gray-900"
                            >
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $supplier->phone) }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            >

                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Email --}}
                        <div class="mb-6">

                            <label
                                for="email"
                                class="block mb-2 text-sm font-medium text-gray-900"
                            >
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $supplier->email) }}"
                                placeholder="Contoh: supplier@email.com"
                                class="w-full px-4 py-2.5 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                            >

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3">

                            <a
                                href="{{ route('suppliers.index') }}"
                                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300"
                            >
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>