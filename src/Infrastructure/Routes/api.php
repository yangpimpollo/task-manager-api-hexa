<?php

use Illuminate\Support\Facades\Route;
use yangpimpollo\Infrastructure\Http\Controllers\GetHelloWorldController;

use yangpimpollo\Infrastructure\Http\Controllers\CreateTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\ListTasksController;
use yangpimpollo\Infrastructure\Http\Controllers\DeleteTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\CompleteTaskController;
use yangpimpollo\Infrastructure\Http\Controllers\UpdateTaskController;

Route::get('/hello', GetHelloWorldController::class);
Route::post('/tasks', CreateTaskController::class);
Route::get('/tasks', ListTasksController::class);
Route::delete('/tasks/{id}', DeleteTaskController::class);
Route::patch('/tasks/{id}/complete', CompleteTaskController::class);
Route::put('/tasks/{id}', UpdateTaskController::class);
