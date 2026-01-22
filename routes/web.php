<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\InventarisController;
use App\Http\Controllers\Admin\ZakatController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Frontend\PublicController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Frontend Routes (Untuk Pengunjung/Jamaah)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('frontend.index');
Route::get('/laporan-kas', [PublicController::class, 'laporanKeuangan'])->name('frontend.laporan');
Route::get('/artikel', [PublicController::class, 'allArticles'])->name('frontend.articles.index');
Route::get('/artikel/{id}', [PublicController::class, 'showArticle'])->name('frontend.articles.show');

/*
|--------------------------------------------------------------------------
| Auth Routes (Autentikasi Pengurus)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes (Diproteksi Middleware Auth)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // Dashboard Utama Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Fitur Artikel & Berita (CRUD Lengkap)
    Route::resource('articles', ArticleController::class);
    Route::post('/publish/keuangan', [ArticleController::class, 'publishKeuangan'])->name('publish.keuangan');
    Route::post('/publish/zakat', [ArticleController::class, 'publishZakat'])->name('publish.zakat');

    // Fitur Inventaris (Satu Resource untuk Semua: Index, Create, Edit, Store, Update, Destroy)
    Route::resource('inventaris', InventarisController::class);
    
    // Fitur Keuangan & Zakat
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('/keuangan/create', [KeuanganController::class, 'create'])->name('keuangan.create');
    Route::post('/keuangan/store', [KeuanganController::class, 'store'])->name('keuangan.store');
    Route::get('/keuangan/export-pdf', [KeuanganController::class, 'exportPdf'])->name('keuangan.pdf');
    
    Route::get('/zakat', [ZakatController::class, 'index'])->name('zakat.index');
    Route::post('/zakat', [ZakatController::class, 'store'])->name('zakat.store');

    // Fitur Agenda Masjid
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('agenda.store');

    // Route Pengaturan & Jadwal Shalat
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/settings/jadwal-shalat', [SettingController::class, 'editJadwal'])->name('settings.jadwal');
    Route::post('/settings/jadwal-shalat', [SettingController::class, 'updateJadwal'])->name('settings.jadwal.update');
});