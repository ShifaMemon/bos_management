<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TaskController;

Route::get('test_api', [AuthController::class, 'test']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('projects', ProjectController::class)->only([
        "store",
        "show",
    ]);

    Route::post('/projects/{project}/tasks', [TaskController::class, 'store']);
    // Route::get('projects/{projectId}', [ProjectController::class, 'retrieveProjectWithTasks']);

    // Route::post('projects', [ProjectController::class, 'create']);
});
