<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Route de test pour la création
Route::get('/test-create', function() {
    return view('categories.test-create');
})->name('categories.test.create');

Route::post('/test-create', [CategoryController::class, 'store'])->name('categories.test.store');
