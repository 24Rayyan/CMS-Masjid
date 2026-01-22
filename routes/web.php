<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Frontend\PublicController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\ZakatController;
use App\Http\Controllers\Admin\ArticleController;

/*
|--------------------------------------------------------------------------
| Frontend Routes (Untuk Pengunjung/Jamaah)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('frontend.index');
Route::get('/laporan-kas', [PublicController::class, 'laporanKeuangan'])->name('frontend.laporan');

/*
|--------------------------------------------------------------------------
| Auth Routes (Autentikasi Pengurus)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::resource('admin/articles', \App\Http\Controllers\Admin\ArticleController::class)->names('admin.articles');
Route::get('/artikel/{id}', [App\Http\Controllers\Frontend\PublicController::class, 'showArticle'])->name('frontend.articles.show');
Route::get('/artikel', [App\Http\Controllers\Frontend\PublicController::class, 'allArticles'])->name('frontend.articles.index');

/*
|--------------------------------------------------------------------------
| Admin Routes (Diproteksi Middleware Auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth')->group(function () {
    // Dashboard Utama Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');
  
    // Route Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    
    // Fitur Keuangan
    Route::get('/keuangan/create', [KeuanganController::class, 'create'])->name('admin.keuangan.create');
    Route::post('/keuangan/store', [KeuanganController::class, 'store'])->name('admin.keuangan.store');
    
    // Fitur Cetak PDF
    Route::get('/keuangan/export-pdf', [KeuanganController::class, 'exportPdf'])->name('admin.keuangan.pdf');
    
    // Route Agenda
    Route::get('/agenda', [AgendaController::class, 'index'])->name('admin.agenda.index');
    Route::get('/agenda/create', [AgendaController::class, 'create'])->name('admin.agenda.create');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('admin.agenda.store');

    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('admin.keuangan.index');
    Route::get('/inventaris', [InventarisController::class, 'index'])->name('admin.inventaris.index');
    
    Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('admin.inventaris.create');
    Route::post('/inventaris/store', [InventarisController::class, 'store'])->name('admin.inventaris.store');

    Route::get('/settings/jadwal-shalat', [App\Http\Controllers\Admin\SettingController::class, 'editJadwal'])->name('admin.settings.jadwal');
    Route::post('/settings/jadwal-shalat', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('admin.settings.jadwal.update');

    Route::get('/zakat', [App\Http\Controllers\Admin\ZakatController::class, 'index'])->name('admin.zakat.index');
    Route::post('/zakat', [App\Http\Controllers\Admin\ZakatController::class, 'store'])->name('admin.zakat.store');

    // Route untuk push laporan keuangan umum ke artikel berita
    Route::post('/publish/keuangan', [ArticleController::class, 'publishKeuangan'])->name('admin.publish.keuangan');
    
    // Route untuk push laporan zakat ke artikel berita
    Route::post('/publish/zakat', [ArticleController::class, 'publishZakat'])->name('admin.publish.zakat');
});