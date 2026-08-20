<?php

use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskListController;
use Illuminate\Support\Facades\Route;

Route::prefix('task-lists')->group(function(){
    Route::get('/',[TaskListController::class,'index'])->name('api.task-lists.index');
    Route::post('/',[TaskListController::class,'store'])->name('api.task-list.store');
    Route::get('/{id}',[TaskListController::class,'show'])->name('api.task-list.show');
    Route::put('/{id}',[TaskListController::class,'update'])->name('api.task-list.update');
    Route::delete('/{id}',[TaskListController::class,'destroy'])->name('api.task-list.destroy'); 
});

Route::prefix('tasks')->group(function () {
    Route::get('/list/{taskListId}', [TaskController::class, 'index'])->name('api.tasks.index');
    Route::post('/',[TaskController::class, 'store'])->name('api.tasks.store');
    Route::get('/{id}',[TaskController::class, 'show'])->name('api.tasks.show');
    Route::put('/{id}',[TaskController::class,'update'])->name('api.tasks.update');
    Route::get('/{id}',[TaskController::class, 'delete'])->name('api.tasks.delete');
});