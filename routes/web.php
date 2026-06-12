<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\AiProviderController;
use Illuminate\Support\Facades\Route;

// Redirect root to generate page
Route::get('/', function () {
    return redirect()->route('generate');
});

// Auth protected blog routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Blog Post Routes
    Route::get('/generate', [BlogPostController::class, 'index'])->name('generate');
    Route::post('/generate', [BlogPostController::class, 'generate'])->name('generate.post');
    Route::get('/saved', [BlogPostController::class, 'saved'])->name('saved');
    Route::get('/posts/{id}', [BlogPostController::class, 'show'])->name('posts.show');
    Route::delete('/posts/{id}', [BlogPostController::class, 'destroy'])->name('posts.destroy');

    // AI Provider Routes
    Route::get('/providers', [AiProviderController::class, 'index'])->name('providers.index');
    Route::get('/providers/create', [AiProviderController::class, 'create'])->name('providers.create');
    Route::post('/providers', [AiProviderController::class, 'store'])->name('providers.store');
    Route::get('/providers/{id}/edit', [AiProviderController::class, 'edit'])->name('providers.edit');
    Route::patch('/providers/{id}', [AiProviderController::class, 'update'])->name('providers.update');
    Route::delete('/providers/{id}', [AiProviderController::class, 'destroy'])->name('providers.destroy');
    Route::patch('/providers/{id}/toggle', [AiProviderController::class, 'toggle'])->name('providers.toggle');

    // Profile Routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Dashboard (can redirect to generate instead)
Route::get('/dashboard', function () {
    return redirect()->route('generate');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
