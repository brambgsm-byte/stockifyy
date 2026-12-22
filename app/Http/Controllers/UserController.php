<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Menampilkan daftar pengguna.
     */
    public function index(): View
    {
        $users = $this->userService->getAllUsers();

        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan halaman tambah pengguna.
     */
    public function create(): View
    {
        return view('users.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $user = $this->userService->createUser($request->only([
            'name',
            'email',
            'role',
            'password',
            'password_confirmation',
        ]));

        ActivityLogService::log(
            'Menambahkan pengguna',
            'Menambahkan pengguna baru: ' . $user->name . ' (' . $user->role . ')',
            'Pengguna'
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit pengguna.
     */
    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $user)
    {
        $user = $this->userService->updateUser($user, $request->only([
            'name',
            'email',
            'role',
            'password',
            'password_confirmation',
        ]));

        ActivityLogService::log(
            'Mengubah pengguna',
            'Mengubah data pengguna: ' . $user->name . ' (' . $user->role . ')',
            'Pengguna'
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        $name = $user->name;

        $this->userService->deleteUser($user);

        ActivityLogService::log(
            'Menghapus pengguna',
            'Menghapus pengguna: ' . $name,
            'Pengguna'
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
