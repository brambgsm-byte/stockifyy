<?php

namespace App\Services;

use App\Models\Setting;
use App\Repositories\SettingRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SettingService
{
    protected SettingRepository $settingRepository;

    public function __construct(SettingRepository $settingRepository)
    {
        $this->settingRepository = $settingRepository;
    }

    /**
     * Mengambil pengaturan aplikasi.
     */
    public function getSetting(): Setting
    {
        return $this->settingRepository->getOrCreate();
    }

    /**
     * Memperbarui pengaturan umum aplikasi (nama, deskripsi, logo).
     */
    public function updateSetting(array $data, ?UploadedFile $logo = null): Setting
    {
        $validated = $this->validateData($data + ['app_logo' => $logo]);

        $setting = $this->getSetting();

        $updateData = [
            'app_name' => $validated['app_name'],
            'app_description' => $validated['app_description'] ?? null,
        ];

        if ($logo) {
            $this->deleteLogoFile($setting);

            $updateData['app_logo'] = $logo->store('settings', 'public');
        }

        return $this->settingRepository->update($setting, $updateData);
    }

    /**
     * Menghapus logo aplikasi.
     */
    public function removeLogo(): Setting
    {
        $setting = $this->getSetting();

        $this->deleteLogoFile($setting);

        return $this->settingRepository->update($setting, [
            'app_logo' => null,
        ]);
    }

    /**
     * Menghapus file logo lama jika ada.
     */
    protected function deleteLogoFile(Setting $setting): void
    {
        if (
            $setting->app_logo &&
            Storage::disk('public')->exists($setting->app_logo)
        ) {
            Storage::disk('public')->delete($setting->app_logo);
        }
    }

    /**
     * Validasi data pengaturan.
     */
    protected function validateData(array $data): array
    {
        $validator = Validator::make(
            $data,
            [
                'app_name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'app_description' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'app_logo' => [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:2048',
                ],
            ],
            [
                'app_name.required' => 'Nama aplikasi wajib diisi.',
                'app_name.string' => 'Nama aplikasi harus berupa teks.',
                'app_name.max' => 'Nama aplikasi maksimal 255 karakter.',

                'app_description.string' => 'Deskripsi aplikasi harus berupa teks.',
                'app_description.max' => 'Deskripsi aplikasi maksimal 1000 karakter.',

                'app_logo.image' => 'File logo harus berupa gambar.',
                'app_logo.mimes' => 'Logo harus berformat JPG, JPEG, PNG, atau WEBP.',
                'app_logo.max' => 'Ukuran logo maksimal 2 MB.',
            ]
        );

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }
}
