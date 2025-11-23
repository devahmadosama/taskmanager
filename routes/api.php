<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/register', [UserController::class, 'register'])->name('user.register');
Route::post('/login', [UserController::class, 'login'])->name('user.login');
Route::post('/logout', [UserController::class, 'logout'])->name('user.logout')->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {


    Route::prefix('tasks')->group(function () {

        Route::get('', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('', [TaskController::class, 'store'])->name('tasks.store');
        Route::put('/{id}', [TaskController::class, 'update'])->name('tasks.update');
        Route::get('/{id}', [TaskController::class, 'show'])->name('tasks.show');
        Route::delete('/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    }); // End of tasks prefix group


    Route::prefix('profile')->group(function () {

        Route::post('', [ProfileController::class, 'store'])->name('profile.store');
        Route::get('/{id}', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/{id}', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/{id}', [ProfileController::class, 'destroy'])->name('profile.destroy');
    }); // End of profile prefix group

    Route::prefix('task')->group(function () {;
        Route::get('/{id}/user', [TaskController::class, 'getTaskUser'])->name('task.user');
        Route::post('/{id}/categories', [TaskController::class, 'assignCategories'])->name('task.assignCategories');
        Route::get('/{id}/categories', [TaskController::class, 'getTaskCategories'])->name('task.categories');
        Route::post('/{id}/tags', [TaskController::class, 'assignTags'])->name('task.assignTags');
        Route::get('/{id}/tags', [TaskController::class, 'getTaskTags'])->name('task.tags');
    });

    Route::get('/user/{id}/profile', [UserController::class, 'getProfile'])->name('user.profile');
    Route::get('/user/{id}/tasks', [UserController::class, 'getTasks'])->name('user.tasks');


    Route::get('/category/{id}/tasks', [CategoryController::class, 'getCategoryTasks'])->name('category.tasks');
}); // End of auth:sanctum middleware group
