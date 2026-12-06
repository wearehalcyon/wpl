<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OptionController;
use App\Http\Controllers\Admin\PluginController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TaxonomyController;
use App\Http\Controllers\Admin\ThemeController;
use Illuminate\Support\Facades\Route;

// WordPress Login Routes
Route::get('/wp-login.php', [AuthController::class, 'showLogin']);
Route::get('/wp-admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/wp-admin/login', [AuthController::class, 'login'])->name('wp.login.submit');

// Authenticated WP-Admin Routes
Route::prefix('wp-admin')->middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('wp.logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('wp.admin.dashboard');
    Route::get('/index.php', [DashboardController::class, 'index'])->name('wp.admin.index');
    Route::post('/quick-draft', [DashboardController::class, 'quickDraft'])->name('wp.admin.quick-draft');

    // Posts & Pages
    Route::get('/edit.php', [PostController::class, 'index'])->name('wp.admin.posts.index');
    Route::post('/edit.php/bulk', [PostController::class, 'bulk'])->name('wp.admin.posts.bulk');
    Route::post('/edit.php/quick-edit/{post}', [PostController::class, 'quickEdit'])->name('wp.admin.posts.quick-edit');

    Route::get('/post-new.php', [PostController::class, 'create'])->name('wp.admin.posts.create');
    Route::get('/post.php', [PostController::class, 'edit'])->name('wp.admin.posts.edit');
    Route::post('/post.php', [PostController::class, 'store'])->name('wp.admin.posts.store');
    Route::put('/post.php/{post}', [PostController::class, 'update'])->name('wp.admin.posts.update');
    Route::post('/post.php/{post}/trash', [PostController::class, 'trash'])->name('wp.admin.posts.trash');
    Route::post('/post.php/{post}/restore', [PostController::class, 'restore'])->name('wp.admin.posts.restore');
    Route::delete('/post.php/{post}', [PostController::class, 'destroy'])->name('wp.admin.posts.destroy');

    // Categories & Tags
    Route::get('/edit-tags.php', [TaxonomyController::class, 'index'])->name('wp.admin.taxonomies.index');
    Route::post('/edit-tags.php', [TaxonomyController::class, 'store'])->name('wp.admin.taxonomies.store');
    Route::delete('/edit-tags.php/{termTaxonomy}', [TaxonomyController::class, 'destroy'])->name('wp.admin.taxonomies.destroy');

    // Media Library
    Route::get('/upload.php', [MediaController::class, 'index'])->name('wp.admin.media.index');
    Route::post('/upload.php', [MediaController::class, 'store'])->name('wp.admin.media.store');
    Route::delete('/upload.php/{post}', [MediaController::class, 'destroy'])->name('wp.admin.media.destroy');

    // Plugins
    Route::get('/plugins.php', [PluginController::class, 'index'])->name('wp.admin.plugins.index');
    Route::post('/plugins.php/activate', [PluginController::class, 'activate'])->name('wp.admin.plugins.activate');
    Route::post('/plugins.php/deactivate', [PluginController::class, 'deactivate'])->name('wp.admin.plugins.deactivate');
    Route::post('/plugins.php/upload', [PluginController::class, 'upload'])->name('wp.admin.plugins.upload');

    // Themes (Appearance)
    Route::get('/themes.php', [ThemeController::class, 'index'])->name('wp.admin.themes.index');
    Route::post('/themes.php/activate', [ThemeController::class, 'activate'])->name('wp.admin.themes.activate');

    // Settings
    Route::get('/options-general.php', [OptionController::class, 'index'])->name('wp.admin.options.general');
    Route::post('/options-general.php', [OptionController::class, 'update'])->name('wp.admin.options.general.update');
});
