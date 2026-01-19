<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

/**
 * API Response Helper
 * 
 * Purpose: Provide consistent JSON response format across all API endpoints
 * This ensures all responses follow the same structure
 * 
 * Success Response Format:
 * {
 *   "status": true,
 *   "message": "Success message",
 *   "data": {...}
 * }
 * 
 * Error Response Format:
 * {
 *   "status": false,
 *   "message": "Error message",
 *   "errors": {...}
 * }
 */
class ApiResponse
{
    /**
     * Success response helper
     * 
     * Input:
     * - $data (mixed): Response payload (array, object, null)
     * - $message (string): Success message for client
     * - $code (int): HTTP status code (default: 200)
     * 
     * Output: JsonResponse with status, message, and data
     * 
     * Logic:
     * Creates a standardized success response structure
     * Used for all successful API operations
     * 
     * Example:
     * return ApiResponse::success($product, 'Product created', 201);
     */
    public static function success(
        mixed $data,
        string $message = 'Success',
        int $code = 200
    ): JsonResponse {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    /**
     * Error response helper
     * 
     * Input:
     * - $message (string): Error message for client
     * - $errors (mixed): Detailed error information (validation errors, etc.)
     * - $code (int): HTTP status code (default: 400)
     * 
     * Output: JsonResponse with status, message, and errors
     * 
     * Logic:
     * Creates a standardized error response structure
     * Used for validation errors, not found errors, etc.
     * 
     * Example:
     * return ApiResponse::error('Validation failed', $errors, 422);
     */
    public static function error(
        string $message,
        mixed $errors = null,
        int $code = 400
    ): JsonResponse {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }
}

