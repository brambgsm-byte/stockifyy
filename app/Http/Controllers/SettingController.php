<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Menampilkan halaman pengaturan aplikasi.
     */
    public function index(): View
    {
        $setting = $this->settingService->getSetting();

        return view('settings.index', compact('setting'));
    }

    /**
     * Menyimpan perubahan pengaturan aplikasi.
     */
    public function update(Request $request)
    {
        $this->settingService->updateSetting(
            $request->only(['app_name', 'app_description']),
            $request->file('app_logo')
        );

        ActivityLogService::log(
            'Mengubah pengaturan',
            'Mengubah pengaturan umum aplikasi',
            'Pengaturan'
        );

        return redirect()
            ->route('settings.index')
            ->with('success', 'Pengaturan aplikasi berhasil diperbarui.');
    }

    /**
     * Menghapus logo aplikasi.
     */
    public function removeLogo()
    {
        $this->settingService->removeLogo();

        ActivityLogService::log(
            'Menghapus logo',
            'Menghapus logo aplikasi',
            'Pengaturan'
        );

        return redirect()
            ->route('settings.index')
            ->with('success', 'Logo aplikasi berhasil dihapus.');
    }
}
