<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/all-users', function () {
    $user = Auth::user();
    dd($user);
})->middleware('auth');







Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// route for task 
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Task Management Routes
// Task Routes
Route::resource('tasks', TaskController::class);

// Assign Task (Admin)
Route::post('tasks/{id}/assign', [TaskController::class, 'assign'])->name('tasks.assign');
// Route for downloading the task file
Route::get('/tasks/{task}/download', [TaskController::class, 'downloadFile'])->name('tasks.download');

Route::post('/tasks/{task}/revise', [TaskController::class, 'revise'])->name('tasks.revise');
// Unassign Task (Admin)
Route::post('tasks/{id}/unassign', [TaskController::class, 'unassign'])->name('tasks.unassign');

// Accept Task (Developer)
Route::get('tasks/{id}/accept', [TaskController::class, 'accept'])->name('tasks.accept');

// Complete Task (Developer/SQA)
Route::get('tasks/{id}/complete', [TaskController::class, 'complete'])->name('tasks.complete');

// Request Deadline Extension (POC)
Route::post('tasks/{id}/request-extension', [TaskController::class, 'requestDeadlineExtension'])->name('tasks.request-extension');

// Approve Deadline Extension (POC)
Route::post('tasks/{id}/approve-extension', [TaskController::class, 'approveDeadlineExtension'])->name('tasks.approve-extension');

// Disapprove Deadline Extension (POC)
Route::post('tasks/{id}/disapprove-extension', [TaskController::class, 'disapproveDeadlineExtension'])->name('tasks.disapprove-extension');

// User Management Routes (only for Admin)
Route::resource('users', UserController::class)->middleware('can:admin');

Route::get('tasks/{taskId}/download/{revisionId?}', [TaskController::class, 'downloadFile'])->name('tasks.download');

// mark the notifications as read
Route::post('notifications/{id}/read', [TaskController::class, 'markAsRead']);


// Reports Routes (Placeholder)
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
