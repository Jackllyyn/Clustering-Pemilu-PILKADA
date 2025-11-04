<?php

use App\Http\Controllers\Admin\PemiluClusteringController;
use App\Http\Controllers\Admin\RekapPemiluController;
use App\Http\Controllers\Admin\PemiluImportController;
use App\Http\Controllers\Admin\PartisipasiPemiluController;
use App\Http\Controllers\User\PemiluHomeController;
use App\Http\Controllers\User\PartisipasiPemiluUserController;
use Illuminate\Support\Facades\Route;

// Rute Autentikasi
Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.post');
Route::get('/register', [\App\Http\Controllers\Admin\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Admin\AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

// Rute Admin (Memerlukan Autentikasi)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('pemilu', PartisipasiPemiluController::class);
    Route::get('/', [\App\Http\Controllers\Admin\PemiluDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pie-chart-data', [\App\Http\Controllers\Admin\PemiluDashboardController::class, 'pieChartData'])->name('pie-chart-data');

    // Rute untuk Manajemen Data Partisipasi Pemilu
    Route::resource('pemilu', PartisipasiPemiluController::class);
    Route::post('/pemilu/import', [PemiluImportController::class, 'import'])->name('pemilu.import');
    Route::delete('/pemilu/delete-all', [PartisipasiPemiluController::class, 'destroyAll'])->name('pemilu.destroyAll');

    // Rute untuk Rekap Data per Kecamatan
    Route::get('/rekap-pemilu', [RekapPemiluController::class, 'index'])->name('rekap.index');
    Route::post('/rekap-pemilu/proses', [RekapPemiluController::class, 'proses'])->name('rekap.proses');

    // Rute untuk Clustering
    Route::get('/pemilu-clustering', [PemiluClusteringController::class, 'index'])->name('pemilu_clustering.index');
    Route::post('/pemilu-clustering/proses', [PemiluClusteringController::class, 'proses'])->name('pemilu_clustering.proses');
    Route::delete('/pemilu-clustering/destroy', [PemiluClusteringController::class, 'destroyProcess'])->name('pemilu_clustering.destroy');
    Route::delete('/pemilu-cluster/destroy', [PemiluClusteringController::class, 'destroyCluster'])->name('pemilu_cluster.destroy');
    Route::get('/pemilu-clustering/peta', [PemiluClusteringController::class, 'showMap'])->name('pemilu_clustering.map');
});

// Rute User (Publik)
Route::get('/', function () {
    return view('pages.user.index');
})->name('home');

Route::get('/pemilu/map', [PemiluHomeController::class, 'showMapUser'])->name('pemilu_clustering.map.user');
