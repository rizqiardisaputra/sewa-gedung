<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\Transaksicontroller;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('pelanggans', PelangganController::class);

    // Kwitansi harus di ATAS resource transaksis biar nggak bentrok sama show/{id}
    Route::get('transaksis/{id}/kwitansi', [Transaksicontroller::class, 'kwitansi'])->name('transaksis.kwitansi');
    Route::resource('transaksis', Transaksicontroller::class);

    Route::resource('gedungs', GedungController::class);

    // Laporan - keuangan harus di atas tanggal biar nggak dianggap parameter
    Route::get('laporans/keuangan', [LaporanController::class, 'keuangan'])->name('laporans.keuangan');
    Route::get('laporans/tanggal/{tanggal_transaksi?}', [LaporanController::class, 'tanggal'])->name('laporans.tanggal');
    Route::get('laporans/print/{tanggal?}', [LaporanController::class, 'print'])->name('laporans.print');
});
