<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use App\Models\AdminInsight;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->group(function () {
        // Admin dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Users Management
        Route::get('/users', [AdminController::class, 'listUsers'])->name('admin.users');
        Route::get('/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
        Route::post('/user/{id}/update', [AdminController::class, 'updateUser'])->name('admin.user.update');
        Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');

        // Groups Management
        Route::get('/groups', [AdminController::class, 'listGroups'])->name('admin.groups');
        Route::get('/group/{id}/edit', [AdminController::class, 'editGroup'])->name('admin.group.edit');
        Route::post('/group/{id}/update', [AdminController::class, 'updateGroup'])->name('admin.group.update');
        Route::delete('/groups/{id}', [AdminController::class, 'deleteGroup'])->name('admin.group.delete');

        // Remove user from group
        Route::delete('/group/{groupId}/user/{userId}', [AdminController::class, 'removeUserFromGroup'])->name('admin.group.user.remove');

        // Admin activity logs (MongoDB)
        Route::get('/logs', [AdminController::class, 'viewLogs'])->name('admin.logs');

        // Tasks in groups
        Route::get('/group/{groupId}/tasks', [AdminController::class, 'listGroupTasks'])->name('admin.group.tasks');
        Route::get('/task/{taskId}/edit', [AdminController::class, 'editTask'])->name('admin.task.edit');
        Route::post('/task/{taskId}/update', [AdminController::class, 'updateTask'])->name('admin.task.update');
        Route::delete('/task/{taskId}', [AdminController::class, 'deleteTask'])->name('admin.task.delete');

        // Comments for tasks
        Route::get('/group/{groupId}/task/{taskId}/comments', [AdminController::class, 'viewTaskComments'])->name('admin.group.task.comments');

        // Delete a comment
        Route::delete('/comment/{commentId}', [AdminController::class, 'deleteComment'])->name('admin.comment.delete');

    });

/*
|--------------------------------------------------------------------------
| Comments Route
|--------------------------------------------------------------------------
*/
Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tasks
    Route::resource('tasks', TaskController::class);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete'); // ✅ ADDED
    Route::get('/progress', [TaskController::class, 'progress'])->name('tasks.progress');

    // AI Features
    Route::get('/generate-study-plan', [AiController::class, 'generate'])->name('ai.generate');
    Route::post('/import-tasks-from-ai', [AiController::class, 'import'])->name('ai.import');

    // Groups
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups/store', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/join', [GroupController::class, 'joinForm'])->name('groups.join.form');
    Route::post('/groups/join', [GroupController::class, 'join'])->name('groups.join');
    Route::get('/groups/{group}/tasks', [GroupController::class, 'tasks'])->name('groups.tasks');
    Route::get('/groups/{group}/tasks/create', [GroupController::class, 'createTask'])->name('groups.tasks.create');
    Route::post('/groups/{group}/tasks', [GroupController::class, 'storeTask'])->name('groups.tasks.store');

    // Insights
    Route::get('/insights', [InsightsController::class, 'index'])->name('insights.index');
});

/*
|--------------------------------------------------------------------------
| Test Route for MongoDB
|--------------------------------------------------------------------------
*/
Route::get('/mongo-test', function () {
    $insight = AdminInsight::create([
        'key' => 'test_stat',
        'value' => 'Working!'
    ]);

    return AdminInsight::all();
});

require __DIR__.'/auth.php';
