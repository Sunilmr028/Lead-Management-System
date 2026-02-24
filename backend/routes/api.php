<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    LeadController,
    CampaignController,
    RoleController,
    ApiKeyController,
    DashboardController,
    UserController
};
use App\Http\Controllers\Api\PublicLeadController;

// Public API (no auth required)
Route::post('/public/leads', [PublicLeadController::class, 'store']);

// Authentication
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Leads
    Route::get('/leads', [LeadController::class, 'index'])->middleware('permission:view-leads');
    Route::post('/leads', [LeadController::class, 'store'])->middleware('permission:create-leads');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->middleware('permission:view-leads');
    Route::put('/leads/{lead}', [LeadController::class, 'update'])->middleware('permission:edit-leads');
    Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->middleware('permission:delete-leads');
    Route::post('/leads/{lead}/assign', [LeadController::class, 'assign'])->middleware('permission:assign-leads');
    
    // Campaigns
    Route::apiResource('campaigns', CampaignController::class)->middleware('permission:view-campaigns');
    Route::post('/campaigns/{campaign}/assign-users', [CampaignController::class, 'assignUsers'])->middleware('permission:assign-campaigns');
    
    // Users
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:view-users');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:manage-users');
    Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:view-users');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:manage-users');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:manage-users');
    
    // Roles & Permissions
    Route::middleware(['permission:manage-roles'])->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::get('/permissions', [RoleController::class, 'permissions']);
    });
    
    // API Keys
    Route::middleware(['permission:manage-api-keys'])->group(function () {
        Route::get('/api-keys', [ApiKeyController::class, 'index']);
        Route::post('/api-keys', [ApiKeyController::class, 'store']);
        Route::delete('/api-keys/{apiKey}', [ApiKeyController::class, 'destroy']);
        Route::patch('/api-keys/{apiKey}/toggle', [ApiKeyController::class, 'toggle']);
    });
});
