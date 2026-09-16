<?php

namespace App\Services;

use App\Repositories\SupplierRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SupplierService
{
    protected SupplierRepository $supplierRepository;

    public function __construct(SupplierRepository $supplierRepository)
    {
        $this->supplierRepository = $supplierRepository;
    }

    public function getAllSuppliers()
    {
        return $this->supplierRepository->getAll();
    }

    public function getSupplierById(int $id)
    {
        return $this->supplierRepository->findById($id);
    }

    public function createSupplier(array $data)
    {
        $validatedData = $this->validateData($data);

        return $this->supplierRepository->create($validatedData);
    }

    public function updateSupplier(int $id, array $data)
    {
        $validatedData = $this->validateData($data, $id);

        return $this->supplierRepository->update($id, $validatedData);
    }

    public function deleteSupplier(int $id): bool
    {
        return $this->supplierRepository->delete($id);
    }

    protected function validateData(array $data, ?int $id = null): array
    {
        $validator = Validator::make(
            $data,
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'address' => [
                    'nullable',
                    'string',
                ],
                'phone' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                'email' => [
                    'nullable',
                    'email',
                    'max:255',
                ],
            ],
            [
                'name.required' => 'Nama supplier wajib diisi.',
                'name.max' => 'Nama supplier maksimal 255 karakter.',
                'address.string' => 'Alamat supplier harus berupa teks.',
                'phone.string' => 'Nomor telepon harus berupa teks.',
                'phone.max' => 'Nomor telepon maksimal 255 karakter.',
                'email.email' => 'Format email supplier tidak valid.',
                'email.max' => 'Email maksimal 255 karakter.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}