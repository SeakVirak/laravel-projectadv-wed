<?php

use App\Http\Controllers\BacklogItemsController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Authentication (guest only, except logout).
Route::get('/login', [SessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [SessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Projects (authenticated).
Route::middleware(['auth'])->group(function () {
    Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectsController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectsController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectsController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectsController::class, 'edit'])->name('projects.edit');
    Route::patch('/projects/{project}', [ProjectsController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/activate', [ProjectsController::class, 'activate'])->name('projects.activate');

    // Backlog (authenticated).
    Route::get('/projects/{project}/backlog', [BacklogItemsController::class, 'index'])->name('backlog.index');
    Route::get('/projects/{project}/backlog/create', [BacklogItemsController::class, 'create'])->name('backlog.create');
    Route::post('/projects/{project}/backlog', [BacklogItemsController::class, 'store'])->name('backlog.store');
    Route::get('/projects/{project}/backlog/{backlogItem}', [BacklogItemsController::class, 'show'])->name('backlog.show');
    Route::get('/projects/{project}/backlog/{backlogItem}/edit', [BacklogItemsController::class, 'edit'])->name('backlog.edit');
    Route::patch('/projects/{project}/backlog/{backlogItem}', [BacklogItemsController::class, 'update'])->name('backlog.update');
    Route::delete('/projects/{project}/backlog/{backlogItem}', [BacklogItemsController::class, 'destroy'])->name('backlog.destroy');
    Route::post('/projects/{project}/backlog/reorder', [BacklogItemsController::class, 'reorder'])->name('backlog.reorder');
    Route::post('/projects/{project}/backlog/{backlogItem}/move', [BacklogItemsController::class, 'move'])->name('backlog.move');
    Route::post('/projects/{project}/backlog/{backlogItem}/block', [BacklogItemsController::class, 'block'])->name('backlog.block');
    Route::post('/projects/{project}/backlog/{backlogItem}/unblock', [BacklogItemsController::class, 'unblock'])->name('backlog.unblock');

    // Board (authenticated).
    Route::get('/projects/{project}/board', [BoardController::class, 'index'])->name('board.index');
});
