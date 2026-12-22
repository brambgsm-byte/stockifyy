<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserService
{
    /**
     * Role pengguna Stockify.
     */
    public const ROLES = [
        'admin' => 'Admin',
        'manager' => 'Manajer Gudang',
        'staff' => 'Staff Gudang',
    ];

    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Mengambil semua pengguna.
     */
    public function getAllUsers()
    {
        return $this->userRepository->getAll();
    }

    /**
     * Mengambil semua pengguna urut nama (untuk filter laporan).
     */
    public function getUsersForFilter()
    {
        return $this->userRepository->getAllOrderedByName();
    }

    /**
     * Membuat pengguna baru.
     */
    public function createUser(array $data): User
    {
        $validated = $this->validateData($data);

        $validated['password'] = Hash::make($validated['password']);

        return $this->userRepository->create($validated);
    }

    /**
     * Memperbarui pengguna dan hak aksesnya.
     */
    public function updateUser(User $user, array $data): User
    {
        $validated = $this->validateData($data, $user);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Admin tidak boleh menurunkan hak aksesnya sendiri.
        if ($user->id === auth()->id() && $validated['role'] !== $user->role) {
            throw ValidationException::withMessages([
                'role' => 'Anda tidak dapat mengubah role akun Anda sendiri.',
            ]);
        }

        return $this->userRepository->update($user, $validated);
    }

    /**
     * Menghapus pengguna.
     */
    public function deleteUser(User $user): bool
    {
        if (auth()->id() === $user->id) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        return $this->userRepository->delete($user);
    }

    /**
     * Validasi data pengguna.
     */
    protected function validateData(array $data, ?User $user = null): array
    {
        $validator = Validator::make(
            $data,
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email')->ignore($user?->id),
                ],
                'role' => [
                    'required',
                    Rule::in(array_keys(self::ROLES)),
                ],
                'password' => [
                    $user ? 'nullable' : 'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah digunakan.',
                'role.required' => 'Role wajib dipilih.',
                'role.in' => 'Role tidak valid.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
