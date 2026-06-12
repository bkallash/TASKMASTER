<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => 'auth'], function () {
    Route::get('/', [TaskController::class, 'today']);
    Route::get('/today', [TaskController::class, 'today'])->name('today');
    Route::get('/upcoming', [TaskController::class, 'upcoming'])->name('upcoming');

    Route::resource('/task', TaskController::class);

    Route::group(['prefix' => '/projects'], function () {
        Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
        Route::post('/', [ProjectController::class, 'store'])->name('projects.store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('projects.show');
        Route::put('/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    });

    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs');

    Route::get('/settings', [TaskController::class, 'settings'])->name('settings');
});
