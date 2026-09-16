<aside
    id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar"
>
    <div class="h-full px-3 py-4 overflow-y-auto bg-white border-r border-gray-200">

        {{-- ==========================================================
            LOGO STOCKIFY
        =========================================================== --}}
        <a href="{{ route('dashboard') }}" class="flex items-center ps-2.5 mb-8">

            <div class="flex items-center justify-center w-9 h-9 bg-blue-600 rounded-lg">
                <span class="text-white font-bold text-lg">
                    S
                </span>
            </div>

            <span class="self-center text-xl font-semibold whitespace-nowrap ms-3 text-gray-800">
                Stockify
            </span>

        </a>


        {{-- ==========================================================
            MENU SIDEBAR
        =========================================================== --}}
        <ul class="space-y-2 font-medium">


            {{-- ======================================================
                DASHBOARD
            ======================================================= --}}
            <li>

                <a
                    href="{{ route('dashboard') }}"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"
                        />

                    </svg>

                    <span class="ms-3">
                        Dashboard
                    </span>

                </a>

            </li>


            {{-- ======================================================
                PRODUK
            ======================================================= --}}
            <li>

                <a
                    href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 0L4 7m8 4v10"
                        />

                    </svg>

                    <span class="ms-3">
                        Produk
                    </span>

                </a>

            </li>


            {{-- ======================================================
                KATEGORI
            ======================================================= --}}
            <li>

                <a
                    href="{{ route('categories.index') }}"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 7h10M7 11h10M7 15h6"
                        />

                    </svg>

                    <span class="ms-3">
                        Kategori
                    </span>

                </a>

            </li>


            {{-- ======================================================
                SUPPLIER
            ======================================================= --}}
            <li>

                <a
                    href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4"
                        />

                    </svg>

                    <span class="ms-3">
                        Supplier
                    </span>

                </a>

            </li>


            {{-- ======================================================
                MANAJEMEN STOK
            ======================================================= --}}
            <li>

                <a
                    href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 10h16M4 14h16M4 18h16"
                        />

                    </svg>

                    <span class="ms-3">
                        Manajemen Stok
                    </span>

                </a>

            </li>


            {{-- ======================================================
                TRANSAKSI
            ======================================================= --}}
            <li>

                <a
                    href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"
                        />

                    </svg>

                    <span class="ms-3">
                        Transaksi
                    </span>

                </a>

            </li>


            {{-- ======================================================
                LAPORAN
            ======================================================= --}}
            <li>

                <a
                    href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-gray-100 group"
                >

                    <svg
                        class="w-5 h-5 text-gray-500 group-hover:text-gray-900"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 17v-2a4 4 0 018 0v2M5 21h14M7 10a3 3 0 116 0 3 3 0 01-6 0z"
                        />

                    </svg>

                    <span class="ms-3">
                        Laporan
                    </span>

                </a>

            </li>

        </ul>


        {{-- ==========================================================
            USER INFORMATION
        =========================================================== --}}
        <div class="absolute bottom-0 left-0 justify-center w-full p-4 bg-white border-t border-gray-200">

            <div class="flex items-center">

                {{-- Avatar --}}
                <div class="w-9 h-9 bg-gray-200 rounded-full flex items-center justify-center">

                    <span class="text-gray-600 font-semibold">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </span>

                </div>


                {{-- Nama dan Role --}}
                <div class="ms-3">

                    <p class="text-sm font-semibold text-gray-900">

                        {{ auth()->user()->name }}

                    </p>

                    <p class="text-xs text-gray-500 capitalize">

                        {{ auth()->user()->role }}

                    </p>

                </div>

            </div>

        </div>

    </div>

</aside>