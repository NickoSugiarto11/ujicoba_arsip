<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ROUTE AUTH BREEZE
// pastikan file routes/auth.php sudah ada!
require __DIR__ . '/auth.php';

// ROUTE PROTEKSI LOGIN
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Categories CRUD
    Route::resource('categories', CategoryController::class);

    // Documents CRUD
    Route::resource('documents', DocumentController::class)->except(['edit', 'update']);

    // Download document
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
});
