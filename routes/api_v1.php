<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\PoetryController;
use App\Http\Controllers\Api\V1\PoetController;
use App\Http\Controllers\Api\V1\ArticleController;

/**
 * Public APIs
 */

Route::get('/poetries', [
    PoetryController::class,
    'index'
]);

Route::get('/poetries/{slug}', [
    PoetryController::class,
    'show'
]);

Route::get('/poets', [
    PoetController::class,
    'index'
]);

Route::get('/poets/{slug}', [
    PoetController::class,
    'show'
]);

Route::get('/articles', [
    ArticleController::class,
    'index'
]);

Route::get('/articles/{slug}', [
    ArticleController::class,
    'show'
]);