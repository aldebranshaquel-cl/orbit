
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\HomeController;

// ===== POV USER (terbuka untuk umum) ===== //

Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalogGame', [HomeController::class, 'katalogGame'])
    ->middleware('auth')
    ->name('user.katalog-game');

Route::get('/game/{id}', [HomeController::class, 'detailGame'])
    ->name('user.game.detail');

Route::post('/game/{id}/beli', [HomeController::class, 'beliGame'])
    ->middleware('auth')
    ->name('user.game.beli');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //

Route::get('/dashboard', function () {

    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');

})->middleware('auth')->name('dashboard');

// ===== PROFIL (semua yang sudah login) ===== //

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// ===== POV ADMIN (wajib login DAN role admin) ===== //

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('game', GameController::class);

    Route::resource('kategori', KategoriController::class)->except('show');

});

require __DIR__.'/auth.php';
