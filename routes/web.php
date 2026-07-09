<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/medications', function () {
    return view('medications');
})->middleware(['auth', 'verified'])->name('medications');

Route::get('/medications/create', function () {
    return view('medications-create');
})->middleware(['auth', 'verified'])->name('medications.create');

Route::get('/medications/edit', function () {
    return view('medications-create', ['isEdit' => true]);
})->middleware(['auth', 'verified'])->name('medications.edit');

Route::get('/appointments', function () {
    return view('appointments');
})->middleware(['auth', 'verified'])->name('appointments');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
