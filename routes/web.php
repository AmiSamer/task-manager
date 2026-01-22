<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;

Route::resource('projects', ProjectController::class)->only(['store']);

Route::get('/', [TaskController::class, 'index'])->name('tasks.index');
Route::resource('tasks', TaskController::class)->except(['index', 'show']);
Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');


