<?php

use App\Http\Controllers\InstallerController;
use Illuminate\Support\Facades\Route;

Route::prefix('wp-admin')->group(function (): void {
    Route::get('/install.php', [InstallerController::class, 'index'])->name('wp.install');
    Route::post('/install.php/database', [InstallerController::class, 'saveDatabase'])->name('wp.install.database');
    Route::post('/install.php/migrate', [InstallerController::class, 'runMigrations'])->name('wp.install.migrate');
    Route::post('/install.php/setup', [InstallerController::class, 'completeSetup'])->name('wp.install.setup');
});
