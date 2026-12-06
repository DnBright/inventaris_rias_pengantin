<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\QrScanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'sync.overdue'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriBarangController::class)->except(['show']);

    Route::get('/barang/qr-print', [BarangController::class, 'qrPrintBatch'])->name('barang.qr-print-batch');
    Route::get('/barang/{barang}/qr-label', [BarangController::class, 'qrLabel'])->name('barang.qr-label');
    Route::get('/barang/{barang}/qr-download', [BarangController::class, 'qrDownload'])->name('barang.qr-download');
    Route::post('/barang/{barang}/pulihkan', [BarangController::class, 'resolveStatus'])->name('barang.resolve-status');
    Route::resource('barang', BarangController::class);

    Route::get('/scan-qr', [QrScanController::class, 'index'])->name('scan.index');
    Route::get('/api/qr-lookup', [QrScanController::class, 'lookup'])->name('api.qr-lookup');

    Route::resource('penyewa', PenyewaController::class);

    Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/api/pengembalian/{transaksi}/match-qr', [PengembalianController::class, 'matchQr'])
        ->name('api.pengembalian.match-qr');
    Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('/riwayat-barang', [MonitoringController::class, 'riwayat'])->name('riwayat.index');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'print'])->name('laporan.print');
    Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export-csv');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
});
