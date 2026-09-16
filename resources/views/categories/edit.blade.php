<x-app-layout>

    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Header --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Edit Kategori
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi kategori barang.
            </p>
        </div>


        {{-- Form --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

            <form
                action="{{ route('categories.update', $category->id) }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">

                    {{-- Nama Kategori --}}
                    <div>

                        <label
                            for="name"
                            class="block mb-2 text-sm font-medium text-gray-900"
                        >
                            Nama Kategori
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            placeholder="Contoh: Elektronik"
                            class="w-full px-4 py-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Deskripsi --}}
                    <div>

                        <label
                            for="description"
                            class="block mb-2 text-sm font-medium text-gray-900"
                        >
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Masukkan deskripsi kategori..."
                            class="w-full px-4 py-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        >{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                {{-- Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-200 rounded-b-lg">

                    {{-- Batal --}}
                    <a
                        href="{{ route('categories.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100"
                    >
                        Batal
                    </a>


                    {{-- Simpan --}}
                    <button
                        type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>