<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and assigned
| to the "web" middleware group.
|
*/

// ==========================================================================
// HALAMAN UTAMA
// ==========================================================================

Route::get('/', function () {
    return view('welcome');
});


// ==========================================================================
// DASHBOARD UTAMA
// ==========================================================================
// Route ini digunakan oleh Laravel Breeze setelah user berhasil login.
// User akan diarahkan ke dashboard sesuai dengan role-nya.

Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($role === 'manager') {
        return redirect()->route('manager.dashboard');
    }

    if ($role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    abort(403, 'Role user tidak dikenali.');

})->middleware('auth')->name('dashboard');

// ==========================================================================
// KATEGORI
// ==========================================================================
// Hanya Admin yang dapat mengelola kategori.

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('suppliers', SupplierController::class)->except(['show']);
});

// ==========================================================================
// DASHBOARD ADMIN
// ==========================================================================
// Hanya user dengan role "admin" yang dapat mengakses.

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('dashboard');
    })->name('admin.dashboard');

});


// ==========================================================================
// DASHBOARD MANAGER
// ==========================================================================
// Hanya user dengan role "manager" yang dapat mengakses.

Route::middleware(['auth', 'role:manager'])->group(function () {

    Route::get('/manager/dashboard', function () {
        return view('dashboard');
    })->name('manager.dashboard');

});


// ==========================================================================
// DASHBOARD STAFF
// ==========================================================================
// Hanya user dengan role "staff" yang dapat mengakses.

Route::middleware(['auth', 'role:staff'])->group(function () {

    Route::get('/staff/dashboard', function () {
        return view('dashboard');
    })->name('staff.dashboard');

});


// ==========================================================================
// PROFILE USER
// ==========================================================================
// Route profile hanya dapat diakses oleh user yang sudah login.

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

});


// ==========================================================================
// AUTHENTICATION LARAVEL BREEZE
// ==========================================================================

require __DIR__.'/auth.php';