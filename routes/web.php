<?php

use App\Http\Controllers\CharacterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CharacterController::class, 'index']);
Route::get('/characters/create', [CharacterController::class, 'create']);
Route::post('/characters', [CharacterController::class, 'store']);
Route::get('/characters/{id}/edit', [CharacterController::class, 'edit'])->name('characters.edit');
Route::put('/characters/{id}', [CharacterController::class, 'update'])->name('characters.update');
Route::delete('/characters/{id}', [CharacterController::class, 'destroy'])->name('characters.destroy');