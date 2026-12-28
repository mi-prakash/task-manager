<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskOrderController;
use Illuminate\Support\Facades\Route;

/**
 * Web Routes 
 */ 

Route::redirect('/', '/tasks');

// Register the reorder route before the resource routes.
Route::patch('/tasks/reorder', TaskOrderController::class)
    ->name('tasks.reorder');

Route::resource('tasks', TaskController::class)
    ->except(['show']);
