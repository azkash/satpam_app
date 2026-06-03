<?php

use App\Http\Controllers\Admin\CheckpointController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SatpamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Satpam\DashboardController as SatpamDashboardController;
use App\Http\Controllers\Satpam\HistoryController;
use App\Http\Controllers\Satpam\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('satpam.dashboard');
});

Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('satpam.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('checkpoints/{checkpoint}/regenerate-qr', [CheckpointController::class, 'regenerateQr'])
            ->name('checkpoints.regenerate-qr');

        Route::resource('checkpoints', CheckpointController::class);

        Route::resource('satpams', SatpamController::class);

        Route::get('reports/patrol', [ReportController::class, 'index'])
            ->name('reports.patrol.index');

        Route::get('reports/patrol/pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.patrol.pdf');
    });

Route::middleware(['auth', 'role:satpam'])
    ->prefix('satpam')
    ->name('satpam.')
    ->group(function () {
        Route::get('dashboard', [SatpamDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('scan', [ScanController::class, 'index'])->name('scan.index');
        Route::post('scan/checkpoint', [ScanController::class, 'checkpoint'])->name('scan.checkpoint');
        Route::post('scan/store', [ScanController::class, 'store'])->name('scan.store');
        Route::get('scan/{qrToken}', [ScanController::class, 'direct'])->name('scan.direct');

        Route::get('history', [HistoryController::class, 'index'])->name('history.index');
    });

require __DIR__.'/auth.php';
