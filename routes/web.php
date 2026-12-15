<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, DaftarController, DashboardController, BarangController, PenjualanController,
    PembelianController, PelangganController, UserController, LaporanController, PengaturanController, TokoController};

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/daftar', 'daftar')->name('daftar');
    Route::post('/daftar', DaftarController::class)->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // Pembeli: hanya halaman belanja miliknya sendiri
    Route::middleware('can:pembeli')->prefix('toko')->name('toko.')->group(function () {
        Route::get('/', [TokoController::class, 'index'])->name('index');
        Route::post('/beli', [TokoController::class, 'beli'])->name('beli');
        Route::get('/riwayat', [TokoController::class, 'riwayat'])->name('riwayat');
        Route::get('/nota/{id}', [TokoController::class, 'nota'])->name('nota');
    });

    // Admin & kasir
    Route::middleware('can:staf')->group(function () {
        Route::get('penjualan/ekspor', [PenjualanController::class, 'ekspor'])->name('penjualan.ekspor');
        Route::get('penjualan/{id}/struk', [PenjualanController::class, 'struk'])->name('penjualan.struk');
        Route::resource('penjualan', PenjualanController::class)->only('index', 'create', 'store', 'show');
        Route::resource('pelanggan', PelangganController::class)->only('index', 'store');
        Route::get('barang/ekspor', [BarangController::class, 'ekspor'])->name('barang.ekspor');
        Route::post('barang/impor', [BarangController::class, 'impor'])->name('barang.impor');
        Route::resource('barang', BarangController::class)->except('show');

        // Khusus admin
        Route::middleware('can:admin')->group(function () {
            Route::get('user/ekspor', [UserController::class, 'ekspor'])->name('user.ekspor');
            Route::resource('user', UserController::class)->except('show');
            Route::get('pembelian/ekspor', [PembelianController::class, 'ekspor'])->name('pembelian.ekspor');
            Route::resource('pembelian', PembelianController::class)->except('create', 'show');
            Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
            Route::get('/laporan/{jenis}', [LaporanController::class, 'cetak'])->name('laporan.cetak');
            Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
            Route::post('/pengaturan/profil', [PengaturanController::class, 'profil'])->name('pengaturan.profil');
            Route::post('/pengaturan/password', [PengaturanController::class, 'password'])->name('pengaturan.password');
            Route::post('/pengaturan/struk', [PengaturanController::class, 'struk'])->name('pengaturan.struk');
            Route::post('/pengaturan/backup', [PengaturanController::class, 'backup'])->name('pengaturan.backup');
            Route::get('/pengaturan/backup/{file}', [PengaturanController::class, 'unduh'])->name('pengaturan.unduh');
        });
    });
});
