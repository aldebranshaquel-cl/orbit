<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalogGame', [HomeController::class, 'katalogGame'])->name('user.katalog-game');

// ===== POV ADMIN ===== //
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/data-game', [GameController::class, 'index'])->name('admin.data-game');

Route::get('/game/{id}', [HomeController::class, 'detailGame'])
    ->name('user.game.detail');

Route::post('/game/{id}/beli', [HomeController::class, 'beliGame'])
    ->name('user.game.beli');
