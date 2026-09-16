<x-app-layout>

    {{-- =========================================================
        DASHBOARD STOCKIFY
    ========================================================== --}}

    <div class="space-y-6">

        {{-- Header Dashboard --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Dashboard
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Selamat datang di sistem manajemen stok Stockify.
            </p>
        </div>


        {{-- =====================================================
            STATISTIC CARDS
        ====================================================== --}}

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Total Produk --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Produk
                        </p>

                        <h3 class="mt-2 text-3xl font-bold text-gray-800">
                            0
                        </h3>
                    </div>

                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"/>
                        </svg>
                    </div>

                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Produk yang terdaftar
                </p>

            </div>


            {{-- Barang Masuk --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Barang Masuk
                        </p>

                        <h3 class="mt-2 text-3xl font-bold text-gray-800">
                            0
                        </h3>
                    </div>

                    <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-lg">

                        <svg class="w-6 h-6 text-green-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 4v16m0 0l-6-6m6 6l6-6"/>
                        </svg>

                    </div>

                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Transaksi barang masuk
                </p>

            </div>


            {{-- Barang Keluar --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Barang Keluar
                        </p>

                        <h3 class="mt-2 text-3xl font-bold text-gray-800">
                            0
                        </h3>
                    </div>

                    <div class="flex items-center justify-center w-12 h-12 bg-orange-100 rounded-lg">

                        <svg class="w-6 h-6 text-orange-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 20V4m0 0l-6 6m6-6l6 6"/>
                        </svg>

                    </div>

                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Transaksi barang keluar
                </p>

            </div>


            {{-- Stok Menipis --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Stok Menipis
                        </p>

                        <h3 class="mt-2 text-3xl font-bold text-gray-800">
                            0
                        </h3>
                    </div>

                    <div class="flex items-center justify-center w-12 h-12 bg-red-100 rounded-lg">

                        <svg class="w-6 h-6 text-red-600"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 9v4m0 4h.01M10.29 3.86l-7.82 13.5A2 2 0 004.2 20h15.6a2 2 0 001.73-2.64l-7.82-13.5a2 2 0 00-3.42 0z"/>
                        </svg>

                    </div>

                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Produk di bawah minimum stok
                </p>

            </div>

        </div>


        {{-- =====================================================
            CONTENT AREA
        ====================================================== --}}

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">


            {{-- Grafik --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="flex items-center justify-between mb-6">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Aktivitas Stok
                        </h3>

                        <p class="text-sm text-gray-500">
                            Ringkasan transaksi stok
                        </p>
                    </div>

                </div>

                {{-- Placeholder Grafik --}}
                <div class="flex items-center justify-center h-64 bg-gray-50 rounded-lg">

                    <div class="text-center">

                        <svg class="w-12 h-12 mx-auto text-gray-400"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M3 3v18h18M7 16l4-5 3 3 5-7"/>
                        </svg>

                        <p class="mt-3 text-sm text-gray-500">
                            Grafik transaksi akan ditampilkan di sini.
                        </p>

                    </div>

                </div>

            </div>


            {{-- Aktivitas Terbaru --}}
            <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

                <div class="mb-6">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Aktivitas Terbaru
                    </h3>

                    <p class="text-sm text-gray-500">
                        Aktivitas pengguna dan transaksi terbaru
                    </p>

                </div>


                <div class="space-y-4">

                    {{-- Activity 1 --}}
                    <div class="flex items-start gap-3">

                        <div class="flex items-center justify-center w-9 h-9 bg-blue-100 rounded-full">

                            <svg class="w-5 h-5 text-blue-600"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 4v16m0 0l-6-6m6 6l6-6"/>
                            </svg>

                        </div>

                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                Belum ada aktivitas
                            </p>

                            <p class="text-xs text-gray-500">
                                Aktivitas transaksi akan muncul di sini.
                            </p>
                        </div>

                    </div>


                    {{-- Activity 2 --}}
                    <div class="flex items-start gap-3">

                        <div class="flex items-center justify-center w-9 h-9 bg-gray-100 rounded-full">

                            <svg class="w-5 h-5 text-gray-500"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-gray-800">
                                Sistem Stockify aktif
                            </p>

                            <p class="text-xs text-gray-500">
                                Dashboard berhasil dimuat.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
            QUICK ACCESS
        ====================================================== --}}

        <div class="p-6 bg-white border border-gray-200 rounded-xl shadow-sm">

            <div class="mb-5">

                <h3 class="text-lg font-semibold text-gray-800">
                    Akses Cepat
                </h3>

                <p class="text-sm text-gray-500">
                    Menu yang sering digunakan
                </p>

            </div>


            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <a href="#"
                   class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">

                    <p class="font-medium text-gray-800">
                        Tambah Produk
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Tambahkan produk baru
                    </p>

                </a>


                <a href="#"
                   class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">

                    <p class="font-medium text-gray-800">
                        Barang Masuk
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Catat barang masuk
                    </p>

                </a>


                <a href="#"
                   class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">

                    <p class="font-medium text-gray-800">
                        Barang Keluar
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Catat barang keluar
                    </p>

                </a>


                <a href="#"
                   class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">

                    <p class="font-medium text-gray-800">
                        Laporan
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Lihat laporan stok
                    </p>

                </a>

            </div>

        </div>

    </div>

</x-app-layout>