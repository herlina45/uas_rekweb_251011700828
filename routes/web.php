<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PelatihanController as AdminPelatihanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelatihanController;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

Route::get('/', [PelatihanController::class, 'index'])->name('home');
Route::get('/katalog', [PelatihanController::class, 'katalog'])->name('katalog.index');
Route::get('/pelatihan/{pelatihan}', [PelatihanController::class, 'show'])->name('pelatihan.show');
Route::get('/about', [PelatihanController::class, 'about'])->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.auth'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Route statis diletakkan sebelum route parameter {pelatihan}
        Route::get('/pelatihans/export/pdf', [AdminPelatihanController::class, 'exportPdf'])
            ->name('pelatihans.export.pdf');
        Route::resource('pelatihans', AdminPelatihanController::class);
    });

Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');
    $disk = Storage::disk('public');

    if (! $disk->exists($cleanPath)) {
        abort(404);
    }

    return response()->file($disk->path($cleanPath));
})->where('path', '.*');
