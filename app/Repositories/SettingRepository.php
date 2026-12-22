<?php

namespace App\Repositories;

use App\Models\Setting;

class SettingRepository
{
    /**
     * Mengambil pengaturan aplikasi, membuat data awal jika belum ada.
     */
    public function getOrCreate(): Setting
    {
        return Setting::firstOrCreate(
            ['id' => 1],
            [
                'app_name' => 'Stockify',
                'app_logo' => null,
                'app_description' => 'Sistem Manajemen Stok Barang',
            ]
        );
    }

    /**
     * Memperbarui pengaturan aplikasi.
     */
    public function update(Setting $setting, array $data): Setting
    {
        $setting->update($data);

        return $setting;
    }
}
