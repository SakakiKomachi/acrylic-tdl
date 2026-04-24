<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index']);
Route::resource('tasks', TaskController::class)->except(['create', 'show', 'edit', 'index']);

Route::post('/notes', [TaskController::class, 'storeNote'])->name('notes.store');
Route::delete('/notes/{note}', [TaskController::class, 'destroyNote'])->name('notes.destroy');
Route::patch('/notes/{note}/pin', [TaskController::class, 'togglePin'])->name('notes.pin');
