<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * Mengambil semua pengguna, terbaru lebih dulu.
     */
    public function getAll()
    {
        return User::latest()->get();
    }

    /**
     * Mengambil semua pengguna urut nama.
     */
    public function getAllOrderedByName()
    {
        return User::orderBy('name')->get();
    }

    /**
     * Membuat pengguna baru.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Memperbarui pengguna.
     */
    public function update(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();

        return $user;
    }

    /**
     * Menghapus pengguna.
     */
    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }
}
