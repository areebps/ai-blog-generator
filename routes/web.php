<?php

use App\Http\Controllers\AiProviderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogPostController;

Route::get('/', [BlogPostController::class, 'index'])->name('home');
Route::post('/generate', [BlogPostController::class, 'generate'])->name('generate');
Route::get('/saved', [BlogPostController::class, 'saved'])->name('saved');
Route::get('/saved/{id}', [BlogPostController::class, 'show'])->name('show');
Route::delete('/saved/{id}', [BlogPostController::class, 'destroy'])->name('destroy');

Route::resource('providers', AiProviderController::class);
Route::patch('/providers/{aiProvider}/toggle', [AiProviderController::class, 'toggle'])->name('providers.toggle');
