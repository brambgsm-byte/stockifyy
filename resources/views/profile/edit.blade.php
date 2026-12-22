@extends('layouts.app')

@section('header-title', 'Profil')

@section('content')

<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div>
        <h2 class="text-2xl font-bold text-slate-900">
            Profil Saya
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Kelola nama, email, dan password akun Anda.
        </p>
    </div>


    {{-- PESAN BERHASIL --}}
    @if (in_array(session('status'), ['profile-updated', 'password-updated']))

        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
            {{ session('status') === 'profile-updated'
                ? 'Profil berhasil diperbarui.'
                : 'Password berhasil diperbarui.' }}
        </div>

    @endif


    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PROFIL --}}
        <form
            method="POST"
            action="{{ route('profile.update') }}"
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >

            @csrf
            @method('PATCH')

            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-900">
                    Informasi Profil
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Perbarui nama dan email akun.
                </p>
            </div>

            <div class="mb-5">

                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    autocomplete="name"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

            </div>

            <div class="mb-5">

                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    autocomplete="username"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Simpan Profil
                </button>
            </div>

        </form>


        {{-- UBAH PASSWORD --}}
        <form
            method="POST"
            action="{{ route('password.update') }}"
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >

            @csrf
            @method('PUT')

            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-900">
                    Ubah Password
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Gunakan minimal 8 karakter.
                </p>
            </div>

            <div class="mb-5">

                <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                    Password Saat Ini
                </label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

                @error('current_password', 'updatePassword')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-5">

                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

                @error('password', 'updatePassword')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-5">

                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required
                >

            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-7 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Simpan Password
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
