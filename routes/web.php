<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;


Route::resource('/task', TaskController::class);

Route::get('/projects', function (): View {
    return view('dashboard.project.index');
})->name('projects.index');

Route::get('/projects/create', function (): View {
    return view('dashboard.project.create');
})->name('projects.create');

Route::get('/projects/{project}', function (string $project): View {
    return view('dashboard.project.show', ['project' => $project]);
})->name('projects.show');

Route::get('/today', [TaskController::class, 'today'])->name('today');

Route::get('/upcoming', [TaskController::class, 'upcoming'])->name('upcoming');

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
