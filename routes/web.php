<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Content static assets (Themes & Uploads)
Route::get('/content/themes/{theme}/{path}', [FrontendController::class, 'themeAsset'])
    ->where('path', '.*')
    ->name('wp.content.theme');

Route::get('/content/uploads/{path}', [FrontendController::class, 'uploadAsset'])
    ->where('path', '.*')
    ->name('wp.content.upload');

// Frontend WordPress Routes
Route::get('/', [FrontendController::class, 'index'])->name('wp.home');

Route::get('/category/{slug}', fn (string $slug) => app(FrontendController::class)->taxonomy('category', $slug))
    ->name('wp.category');

Route::get('/tag/{slug}', fn (string $slug) => app(FrontendController::class)->taxonomy('tag', $slug))
    ->name('wp.tag');

// Catch-all single post / page permalink route (must stay last)
Route::get('/{slug}', [FrontendController::class, 'show'])
    ->where('slug', '^(?!wp-admin|wp-login\.php|content|up|build)[A-Za-z0-9._-]+$')
    ->name('wp.single');
