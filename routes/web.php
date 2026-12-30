<?php

use Illuminate\Support\Facades\Route;

// Import Controller untuk Publik/Customer
use App\Http\Controllers\Customer\ReservationController;
use App\Http\Controllers\OperationalValidationController;
use App\Http\Controllers\InvoiceDownloadController;
use App\Http\Controllers\PushSubscriptionController;


// Import Controller untuk Autentikasi
use App\Http\Controllers\Auth\AdminAuthController;

// Import Controller Khusus Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\MejaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ReservasiController;

// Import Controller Khusus Superadmin
use App\Http\Controllers\Superadmin\DashboardController as SuperDashboard;
use App\Http\Controllers\Superadmin\AccountController;
use App\Http\Controllers\Superadmin\SettingController;
use App\Http\Controllers\Api\MidtransCallbackController;


/*
|--------------------------------------------------------------------------
| RUTE CUSTOMER (PELANGGAN)
|--------------------------------------------------------------------------
*/
Route::get('/', [ReservationController::class, 'stepOne'])->name('reservation.step1');

Route::get('/reservasi/waktu', [ReservationController::class, 'stepTwo'])->name('reservation.step2');
Route::post('/reservasi/waktu', [ReservationController::class, 'storeStepTwo'])->name('reservation.storeStep2');

Route::get('/reservasi/meja', [ReservationController::class, 'stepThree'])->name('reservation.step3');
Route::post('/reservasi/meja', [ReservationController::class, 'storeStepThree'])->name('reservation.storeStep3');

Route::get('/reservasi/menu', [ReservationController::class, 'stepFour'])->name('reservation.step4');
Route::post('/reservasi/menu', [ReservationController::class, 'storeStepFour'])->name('reservation.storeStep4');

Route::get('/reservasi/data-diri', [ReservationController::class, 'stepFive'])->name('reservation.step5');
Route::post('/reservasi/data-diri', [ReservationController::class, 'storeStepFive'])->name('reservation.storeStep5');

Route::get('/reservasi/konfirmasi-pesanan', [ReservationController::class, 'stepSix'])->name('reservation.step6');
Route::post('/reservasi/konfirmasi-pesanan', [ReservationController::class, 'storeStepSix'])->name('reservation.storeStep6');

Route::get('/reservasi/pembayaran', [ReservationController::class, 'stepSeven'])->name('reservation.step7');
Route::post('/reservasi/konfirmasi-bayar', [ReservationController::class, 'confirmPayment'])->name('reservation.confirm_payment');
Route::get('/reservasi/invoice/{invoiceId}/download', [ReservationController::class, 'downloadInvoice'])->name('reservation.invoice.download');

Route::get('/invoice/{invoice}/pdf', [InvoiceDownloadController::class, 'download'])
    ->name('invoice.download')
    ->middleware('signed');
    
/*
|--------------------------------------------------------------------------
| WEBHOOK MIDTRANS (PUBLIK - TANPA LOGIN, TANPA CSRF)
|--------------------------------------------------------------------------
| Pastikan 'midtrans/notification' dikecualikan dari CSRF di bootstrap/app.php
*/
Route::post('/midtrans/notification', [MidtransCallbackController::class, 'handle'])->name('midtrans.notification');


/*
|--------------------------------------------------------------------------
| RUTE VALIDASI & PDF OPERASIONAL (TANPA LOGIN / TANPA ROLE BARU)
|--------------------------------------------------------------------------
*/
Route::get('/validasi-operasional/{token}', [OperationalValidationController::class, 'show'])->name('operational.confirm.show');
Route::post('/validasi-operasional/{token}', [OperationalValidationController::class, 'confirm'])->name('operational.confirm.store');
Route::get('/operasional/invoice-pdf/{token}', [OperationalValidationController::class, 'downloadPdf'])->name('operational.pdf');


/*
|--------------------------------------------------------------------------
| RUTE AUTENTIKASI ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'index'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| RUTE ADMIN (Berlaku untuk Admin & Super Admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // 1. Dashboard Monitoring Reservasi
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // 1b. Halaman Daftar Reservasi (URL: /admin/daftar-reservasi, nama: admin.reservasi.index)
    Route::get('/daftar-reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    
    // 2. Cetak/Unduh PDF Detail Reservasi & Tandai Kirim ke Operasional
    Route::get('/reservasi/{id}/cetak', [AdminDashboard::class, 'cetakPdf'])->name('cetak');
    Route::post('/reservasi/{id}/kirim-operasional', [AdminDashboard::class, 'kirimOperasional'])->name('kirimOperasional');

    // 3. CRUD Master Data Area & Layout Meja
    Route::post('/area/update-visual', [AreaController::class, 'updateVisual'])->name('area.updateVisual');
    Route::resource('area', AreaController::class);
    Route::resource('meja', MejaController::class);
    // BARU: Toggle status maintenance meja
    Route::patch('/meja/{id}/toggle-maintenance', [MejaController::class, 'toggleMaintenance'])->name('meja.toggleMaintenance');
    
    // 4. CRUD Master Data Menu (Termasuk Kategori Menu)
    Route::post('/menu-category', [MenuController::class, 'storeCategory'])->name('menu.storeCategory'); 
    Route::delete('/menu-category/{id}', [MenuController::class, 'destroyCategory'])->name('menu.destroyCategory'); 
    Route::resource('menu', MenuController::class);
    Route::patch('/menu/{id}/toggle-status', [MenuController::class, 'toggleStatus'])->name('menu.toggleStatus');

    // 5. Laporan Reservasi (URL: /admin/laporan, nama: admin.laporan.index)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak');
});

Route::middleware('auth')->group(function () {
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
});


/*
|--------------------------------------------------------------------------
| RUTE KHUSUS SUPER ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('super-admin')->name('super_admin.')->middleware(['auth', 'is_super_admin'])->group(function () {
    
    // 1. Dashboard Khusus Super Admin
    Route::get('/dashboard', [SuperDashboard::class, 'index'])->name('dashboard');
    
    // 2. Manajemen Akun Admin
    Route::post('/users', [AccountController::class, 'store'])->name('users.store'); 
    Route::put('/users/{id}', [AccountController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AccountController::class, 'destroy'])->name('users.destroy'); 
    
    // 3. Pengaturan Global, Branding Kafe, QRIS, & Nomor WhatsApp Serah Terima
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan/update', [SettingController::class, 'update'])->name('pengaturan.update'); 
    Route::post('/pengaturan/qris', [SettingController::class, 'updateQris'])->name('pengaturan.qris');
    Route::post('/pengaturan/whatsapp', [SettingController::class, 'updateWhatsapp'])->name('pengaturan.whatsapp');
    Route::post('/settings/branding', [SettingController::class, 'updateBranding'])->name('settings.branding');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/payment', [SettingController::class, 'updatePayment'])->name('settings.payment');
    Route::put('/settings/hours', [SettingController::class, 'updateHours'])->name('settings.hours');
    Route::post('/settings/qris', [SettingController::class, 'updateQris'])->name('settings.qris');
    // [PERUBAHAN] Route /midtrans/notification dipindah keluar dari grup ini (lihat bagian WEBHOOK MIDTRANS di atas)
});