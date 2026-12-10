
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PoetryController;

Route::get('/', [PoetryController::class, 'index'])->name('home');

Route::get('/poet/{slug}', [PoetryController::class, 'showPoet'])
    ->name('poet.show');

Route::get('/book/{slug}', [PoetryController::class, 'showBook'])
    ->name('book.show');

Route::get('/poem/{slug}', [PoetryController::class, 'showPoem'])
    ->name('poem.show');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile.edit');

require __DIR__.'/auth.php';
