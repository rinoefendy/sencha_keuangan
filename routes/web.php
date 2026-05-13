<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountTransferController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardEntriController;
use App\Http\Controllers\ModulePageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Settings\AccountCategoryController;
use App\Http\Controllers\Settings\SettingsHubController;
use App\Http\Controllers\Settings\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\RedirectResponse;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::permanentRedirect('/akun', '/pengaturan/akun');
    Route::permanentRedirect('/akun/create', '/pengaturan/akun/create');
    Route::permanentRedirect('/akun/transfer', '/pengaturan/akun/transfer');

    Route::permanentRedirect('/keuangan', '/dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/entri', [DashboardEntriController::class, 'store'])->name('dashboard.entri.store');
    Route::redirect('/beranda', '/dashboard');

    Route::get('/oprasional', static function (): RedirectResponse {
        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu Oprasional sementara dinonaktifkan. Pemasukan/pengeluaran akan dari Dashboard sesuai akun yang dipilih.');
    })->name('oprasional');

    Route::get('/aset', [ModulePageController::class, 'aset'])->name('aset');
    Route::get('/laporan', [ModulePageController::class, 'laporan'])->name('laporan');

    Route::get('/pengaturan', [SettingsHubController::class, 'index'])->name('pengaturan.index');

    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::middleware('can:superadmin')->group(function () {
            Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
            Route::get('/pengguna/tambah', [UserController::class, 'create'])->name('pengguna.create');
            Route::post('/pengguna', [UserController::class, 'store'])->name('pengguna.store');
            Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('pengguna.edit');
            Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('pengguna.update');
        });

        Route::get('akun/transfer', [AccountTransferController::class, 'create'])->name('akun.transfer');
        Route::post('akun/transfer', [AccountTransferController::class, 'store'])->name('akun.transfer.store');

        Route::post('akun/{account}/categories/peer-disclosure', [AccountCategoryController::class, 'storePeerDisclosure'])
            ->name('akun.categories.peer-disclosure.store');
        Route::delete('akun/{account}/categories/peer-disclosure', [AccountCategoryController::class, 'destroyPeerDisclosure'])
            ->name('akun.categories.peer-disclosure.destroy');

        Route::resource('akun.categories', AccountCategoryController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['akun' => 'account']);

        Route::resource('akun', AccountController::class)
            ->parameters(['akun' => 'account']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
