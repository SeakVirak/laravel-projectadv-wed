<?php

use App\Http\Controllers\AttentionFeedController;
use App\Http\Controllers\BacklogItemsController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\BugReportsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SprintsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->seesAllProjects()) {
        $projects = \App\Models\Project::latest()->get();
    } else {
        $projects = $user->projects()->latest()->get();
    }

    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    return view('dashboard', compact('projects', 'greeting'));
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

    // Sprints (authenticated).
    Route::get('/projects/{project}/sprints', [SprintsController::class, 'index'])->name('sprints.index');
    Route::get('/projects/{project}/sprints/create', [SprintsController::class, 'create'])->name('sprints.create');
    Route::post('/projects/{project}/sprints', [SprintsController::class, 'store'])->name('sprints.store');
    Route::get('/projects/{project}/sprints/{sprint}', [SprintsController::class, 'show'])->name('sprints.show');
    Route::get('/projects/{project}/sprints/{sprint}/edit', [SprintsController::class, 'edit'])->name('sprints.edit');
    Route::patch('/projects/{project}/sprints/{sprint}', [SprintsController::class, 'update'])->name('sprints.update');
    Route::post('/projects/{project}/sprints/{sprint}/start', [SprintsController::class, 'start'])->name('sprints.start');
    Route::post('/projects/{project}/sprints/{sprint}/complete', [SprintsController::class, 'complete'])->name('sprints.complete');
    Route::delete('/projects/{project}/sprints/{sprint}', [SprintsController::class, 'destroy'])->name('sprints.destroy');
    Route::post('/projects/{project}/sprints/{sprint}/add-item', [SprintsController::class, 'addItem'])->name('sprints.add-item');
    Route::delete('/projects/{project}/sprints/{sprint}/remove-item/{backlogItem}', [SprintsController::class, 'removeItem'])->name('sprints.remove-item');

    // Bug reports (authenticated).
    Route::get('/projects/{project}/bugs', [BugReportsController::class, 'index'])->name('bugs.index');
    Route::get('/projects/{project}/bugs/create', [BugReportsController::class, 'create'])->name('bugs.create');
    Route::post('/projects/{project}/bugs', [BugReportsController::class, 'store'])->name('bugs.store');
    Route::get('/projects/{project}/bugs/{bug}', [BugReportsController::class, 'show'])->name('bugs.show');
    Route::get('/projects/{project}/bugs/{bug}/edit', [BugReportsController::class, 'edit'])->name('bugs.edit');
    Route::patch('/projects/{project}/bugs/{bug}', [BugReportsController::class, 'update'])->name('bugs.update');
    Route::delete('/projects/{project}/bugs/{bug}', [BugReportsController::class, 'destroy'])->name('bugs.destroy');

    // Attention feed (authenticated).
    Route::get('/attention-feed', [AttentionFeedController::class, 'index'])->name('attention-feed.index');
});
