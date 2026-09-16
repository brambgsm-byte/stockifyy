<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Stockify') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50">

    {{-- ==========================================================
        SIDEBAR STOCKIFY
    =========================================================== --}}
    @include('layouts.sidebar')


    {{-- ==========================================================
        AREA UTAMA
    =========================================================== --}}
    <div class="sm:ml-64 min-h-screen">

        {{-- ======================================================
            NAVBAR
        ======================================================= --}}
        <nav class="bg-white border-b border-gray-200">

            <div class="px-6 py-4">

                <div class="flex items-center justify-between">

                    {{-- Logo / Judul --}}
                    <div>
                        <h1 class="text-xl font-semibold text-gray-800">
                            Stockify
                        </h1>

                        <p class="text-sm text-gray-500">
                            Sistem Manajemen Stok Barang
                        </p>
                    </div>


                    {{-- ==================================================
                        USER AREA
                    =================================================== --}}
                    <div class="flex items-center gap-4">

                        {{-- Nama dan Role --}}
                        <div class="text-right">

                            <p class="text-sm font-semibold text-gray-800">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-gray-500 capitalize">
                                {{ auth()->user()->role }}
                            </p>

                        </div>


                        {{-- Avatar --}}
                        <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">

                            <span class="font-semibold text-blue-600">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>

                        </div>


                        {{-- ==================================================
                            LOGOUT
                        =================================================== --}}
                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button
                                type="submit"
                                class="px-3 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 transition"
                            >
                                Logout
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </nav>


        {{-- ==========================================================
            PAGE HEADING
        =========================================================== --}}
        @if (isset($header))

            <header class="bg-white border-b border-gray-200">

                <div class="px-6 py-5">

                    {{ $header }}

                </div>

            </header>

        @endif


        {{-- ==========================================================
            PAGE CONTENT
        =========================================================== --}}
        <main class="p-6">

            {{ $slot }}

        </main>

    </div>


</body>

</html>