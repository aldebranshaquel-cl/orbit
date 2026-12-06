<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\KategoriController;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalogGame', [HomeController::class, 'katalogGame'])->name('user.katalog-game');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('game', GameController::class);
    Route::resource('kategori', KategoriController::class)->except('show');
});

Route::get('/game/{id}', [HomeController::class, 'detailGame'])
    ->name('user.game.detail');

Route::post('/game/{id}/beli', [HomeController::class, 'beliGame'])
    ->name('user.game.beli');
