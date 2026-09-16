<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua route untuk aplikasi Stockify.
|
*/

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
|
| User akan diarahkan ke dashboard sesuai dengan role masing-masing.
|
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'manager') {
        return redirect()->route('manager.dashboard');
    }

    if ($user->role === 'staff') {
        return redirect()->route('staff.dashboard');
    }

    abort(403, 'Role pengguna tidak valid.');

})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| Dashboard Manager
|--------------------------------------------------------------------------
*/

Route::get('/manager/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'role:manager'])
    ->name('manager.dashboard');


/*
|--------------------------------------------------------------------------
| Dashboard Staff
|--------------------------------------------------------------------------
*/

Route::get('/staff/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'role:staff'])
    ->name('staff.dashboard');


/*
|--------------------------------------------------------------------------
| Category Management
|--------------------------------------------------------------------------
|
| Hanya Admin yang dapat melakukan CRUD kategori.
|
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('categories', CategoryController::class)
        ->except(['show']);

});


/*
|--------------------------------------------------------------------------
| Supplier Management
|--------------------------------------------------------------------------
|
| Hanya Admin yang dapat melakukan CRUD supplier.
|
*/

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('suppliers', SupplierController::class)
        ->except(['show']);

});


/*
|--------------------------------------------------------------------------
| Product Management
|--------------------------------------------------------------------------
|
| Admin dan Manager dapat melakukan CRUD produk.
|
*/

Route::middleware(['auth', 'role:admin,manager'])->group(function () {

    Route::resource('products', ProductController::class)
        ->except(['show']);

});


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
|
| Route bawaan Breeze untuk mengelola profil pengguna.
|
*/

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


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
|
| Route login, register, logout, reset password, dll.
|
*/

require __DIR__ . '/auth.php';