<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

/**
 * API Routes
 * 
 * Purpose: Define all API endpoints
 * All routes are automatically prefixed with /api
 * 
 * Available Endpoints:
 * 
 * Public Routes (no authentication required):
 * - GET    /api/products           - List all products
 * - POST   /api/products           - Create new product
 * - GET    /api/products/{id}      - Get single product
 * - PUT    /api/products/{id}      - Update product
 * - DELETE /api/products/{id}      - Soft delete product
 * - GET    /api/products/trashed   - List trashed products
 * - POST   /api/products/{id}/restore - Restore trashed product
 * - DELETE /api/products/{id}/force   - Permanently delete product
 */

// Product CRUD routes (currently public - remove auth for testing)
Route::apiResource('products', ProductController::class);

// Additional product routes for soft delete management
Route::prefix('products')->group(function () {
    Route::get('trashed', [ProductController::class, 'trashed']); // List trashed
    Route::post('{id}/restore', [ProductController::class, 'restore']); // Restore
    Route::delete('{id}/force', [ProductController::class, 'forceDestroy']); // Force delete
});

/**
 * Protected Routes Example (uncomment to enable authentication)
 * 
 * To use authentication:
 * 1. Generate user with: php artisan tinker
 *    $user = User::factory()->create();
 *    $token = $user->createToken('api-token')->plainTextToken;
 * 2. Add header to requests: Authorization: Bearer {token}
 */
// Route::middleware('auth:sanctum')->group(function () {
//     Route::apiResource('products', ProductController::class);
//     Route::prefix('products')->group(function () {
//         Route::get('trashed', [ProductController::class, 'trashed']);
//         Route::post('{id}/restore', [ProductController::class, 'restore']);
//         Route::delete('{id}/force', [ProductController::class, 'forceDestroy']);
//     });
// });
