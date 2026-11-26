<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FlipPlay REST API  (prefix otomatis: /api)
|--------------------------------------------------------------------------
*/

// CRUD Media: index, show, store, update, destroy
// ->parameters() dinyatakan eksplisit agar wildcard tetap {media}
// (Laravel bisa mengubah kata "media" menjadi "medium" saat singularisasi).
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// CRUD Pengguna
Route::apiResource('users', UserController::class);

// Custom action: koleksi media milik pengguna (relasi many-to-many)
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
