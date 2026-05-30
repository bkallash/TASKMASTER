<?php

use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::resource('/task', TaskController::class);
Route::get('/today', [TaskController::class, 'today'])->name('today');
Route::get('/upcoming', [TaskController::class, 'upcoming'])->name('upcoming');

Route::group(['prefix' => '/projects'], function () {
    Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::delete('/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});


Route::get('/logs', function (): View {
    return view('dashboard.placeholder', [
        'title' => 'LOGS',
        'summary' => 'SYSTEM ACTIVITY AND EVENT STREAM',
    ]);
})->name('logs');

Route::get('/settings', function (): View {
    return view('dashboard.placeholder', [
        'title' => 'SETTINGS',
        'summary' => 'SYSTEM CONFIGURATION AND USER PREFERENCES',
    ]);
})->name('settings');
