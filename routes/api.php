<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Isolated User Management Starter)
|--------------------------------------------------------------------------
*/

// Public Routes (No Authentication Required)
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes (Sanctum Authenticated)
Route::middleware('auth:sanctum')->group(function () {
    // Auth management & User Profile
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
    });

    // System User Management
    Route::prefix('users')->group(function () {
        Route::get('/lookups', [UserController::class, 'lookups']);
        Route::patch('/{user}/toggle-status', [UserController::class, 'toggleStatus']);
    });
    Route::apiResource('users', UserController::class)->names('api.users');

    // Companies & Branches Management
    Route::prefix('companies')->group(function () {
        Route::patch('/{company}/toggle-status', [CompanyController::class, 'toggleStatus']);
        Route::get('/{company}/branches', [BranchController::class, 'getByCompany']);
    });
    Route::apiResource('companies', CompanyController::class)->names('api.companies');

    Route::prefix('branches')->group(function () {
        Route::patch('/{branch}/toggle-status', [BranchController::class, 'toggleStatus']);
        Route::get('/by-company/{companyId?}', [BranchController::class, 'getByCompany']);
    });
    Route::apiResource('branches', BranchController::class)->names('api.branches');

    // Role & Permission Management
    Route::apiResource('roles', RoleController::class)->names('api.roles');
    Route::prefix('permissions')->group(function () {
        Route::get('/', [PermissionController::class, 'index']);
        Route::post('/', [PermissionController::class, 'store']);
        Route::delete('/{permission}', [PermissionController::class, 'destroy']);
    });

    // Task Management
    Route::middleware(['role:Super Admin|Company Admin|Supervisor'])->group(function () {
        Route::prefix('tasks')->group(function () {
            Route::get('/lookups', [TaskController::class, 'lookups']);
            Route::patch('/{task}/status', [TaskController::class, 'updateStatus']);
        });
        Route::apiResource('tasks', TaskController::class)->names('api.tasks');
    });
});
