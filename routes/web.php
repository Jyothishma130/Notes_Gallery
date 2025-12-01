<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlbumController; //  Add this line

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Breeze dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Auth-protected routes
Route::middleware('auth')->group(function () {

    // Notes CRUD
    Route::resource('notes', NoteController::class);

    // Albums CRUD (only specific actions)
    Route::resource('albums', AlbumController::class)->only(['index', 'create', 'store', 'destroy']);

    // Photos (index, create, store, delete)
    Route::resource('photos', PhotoController::class)
        ->except(['show', 'edit', 'update']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
