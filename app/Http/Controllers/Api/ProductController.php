<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\ProductService;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;

/**
 * Product API Controller
 * 
 * Purpose: Handle HTTP requests for product CRUD operations
 * This follows Single Responsibility - only handles HTTP layer concerns
 * Business logic is delegated to ProductService
 * 
 * All endpoints follow RESTful conventions:
 * - GET /api/products - List all products
 * - POST /api/products - Create new product
 * - GET /api/products/{id} - Get single product
 * - PUT/PATCH /api/products/{id} - Update product
 * - DELETE /api/products/{id} - Delete product
 * - GET /api/products/trashed - List deleted products
 * - POST /api/products/{id}/restore - Restore deleted product
 * - DELETE /api/products/{id}/force - Permanently delete product
 */
class ProductController extends Controller
{
    /**
     * Constructor with dependency injection
     * 
     * Input: ProductService - Service layer instance
     * This follows Dependency Inversion Principle
     */
    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * Display a listing of products
     * 
     * Endpoint: GET /api/products
     * 
     * Input (Query Parameters):
     * - search (string, optional): Search term for name/description
     * - sort_by (string, optional): Column to sort (name, created_at) - default: created_at
     * - order (string, optional): Sort direction (asc, desc) - default: desc
     * - per_page (int, optional): Items per page - default: 10
     * 
     * Output: JSON response with paginated products
     * {
     *   "status": true,
     *   "message": "Products fetched successfully",
     *   "data": {
     *     "data": [...products],
     *     "meta": {...pagination},
     *     "links": {...pagination links}
     *   }
     * }
     * 
     * Logic:
     * 1. Extract and validate query parameters
     * 2. Pass to service layer
     * 3. Transform with ProductCollection resource
     * 4. Return standardized response
     */
    public function index(Request $request): JsonResponse
    {
        // Extract filters from request
        $filters = [
            'search' => $request->string('search')->toString(),
            'sort_by' => $request->get('sort_by', 'created_at'),
            'order' => $request->get('order', 'desc'),
            'per_page' => $request->integer('per_page', 10),
        ];

        // Fetch products via service layer
        $products = $this->productService->getAllProducts($filters);

        // Transform and return response
        return ApiResponse::success(
            new ProductCollection($products),
            'Products fetched successfully'
        );
    }

    /**
     * Display a single product
     * 
     * Endpoint: GET /api/products/{id}
     * 
     * Input: $id (int) - Product identifier from URL
     * 
     * Output: JSON response with product details
     * {
     *   "status": true,
     *   "message": "Product fetched successfully",
     *   "data": {...product}
     * }
     * 
     * Logic:
     * 1. Fetch product from service
     * 2. Transform with ProductResource
     * 3. Return response (404 if not found)
     */
    public function show(int $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);

        return ApiResponse::success(
            new ProductResource($product),
            'Product fetched successfully'
        );
    }

    /**
     * Store a newly created product
     * 
     * Endpoint: POST /api/products
     * 
     * Input (Request Body):
     * - name (string, required, max: 150): Product name
     * - description (string, optional): Product description
     * 
     * Output: JSON response with created product (201 status)
     * {
     *   "status": true,
     *   "message": "Product created successfully",
     *   "data": {...product}
     * }
     * 
     * Logic:
     * 1. Validate request via StoreProductRequest
     * 2. Create product via service
     * 3. Transform and return with 201 status
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        // Get validated data
        $validatedData = $request->validated();

        // Create product via service
        $product = $this->productService->createProduct($validatedData);

        // Return success response with 201 status
        return ApiResponse::success(
            new ProductResource($product),
            'Product created successfully',
            201
        );
    }

    /**
     * Update an existing product
     * 
     * Endpoint: PUT/PATCH /api/products/{id}
     * 
     * Input:
     * - $id (int) - Product identifier from URL
     * - Request Body:
     *   - name (string, optional, max: 150): Updated product name
     *   - description (string, optional): Updated description
     * 
     * Output: JSON response with updated product
     * {
     *   "status": true,
     *   "message": "Product updated successfully",
     *   "data": {...product}
     * }
     * 
     * Logic:
     * 1. Validate request via UpdateProductRequest
     * 2. Update product via service
     * 3. Transform and return response
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        // Get validated data
        $validatedData = $request->validated();

        // Update product via service
        $product = $this->productService->updateProduct($id, $validatedData);

        // Return success response
        return ApiResponse::success(
            new ProductResource($product),
            'Product updated successfully'
        );
    }

    /**
     * Soft delete a product
     * 
     * Endpoint: DELETE /api/products/{id}
     * 
     * Input: $id (int) - Product identifier from URL
     * 
     * Output: JSON response confirming deletion
     * {
     *   "status": true,
     *   "message": "Product deleted successfully",
     *   "data": null
     * }
     * 
     * Logic:
     * 1. Soft delete via service (sets deleted_at timestamp)
     * 2. Product can be restored later
     * 3. Return success response
     */
    public function destroy(int $id): JsonResponse
    {
        // Soft delete the product
        $this->productService->deleteProduct($id);

        // Return success response
        return ApiResponse::success(
            null,
            'Product deleted successfully'
        );
    }

    /**
     * Get all trashed (soft-deleted) products
     * 
     * Endpoint: GET /api/products/trashed
     * 
     * Input: None
     * 
     * Output: JSON response with trashed products
     * {
     *   "status": true,
     *   "message": "Trashed products fetched successfully",
     *   "data": [...products]
     * }
     * 
     * Logic:
     * 1. Fetch trashed products from service
     * 2. Transform with ProductResource collection
     * 3. Return response
     */
    public function trashed(): JsonResponse
    {
        $products = $this->productService->getTrashedProducts();

        return ApiResponse::success(
            ProductResource::collection($products),
            'Trashed products fetched successfully'
        );
    }

    /**
     * Restore a soft-deleted product
     * 
     * Endpoint: POST /api/products/{id}/restore
     * 
     * Input: $id (int) - Product identifier from URL
     * 
     * Output: JSON response with restored product
     * {
     *   "status": true,
     *   "message": "Product restored successfully",
     *   "data": {...product}
     * }
     * 
     * Logic:
     * 1. Restore product via service (clears deleted_at)
     * 2. Product becomes active again
     * 3. Return success response
     */
    public function restore(int $id): JsonResponse
    {
        $product = $this->productService->restoreProduct($id);

        return ApiResponse::success(
            new ProductResource($product),
            'Product restored successfully'
        );
    }

    /**
     * Permanently delete a product
     * 
     * Endpoint: DELETE /api/products/{id}/force
     * 
     * Input: $id (int) - Product identifier from URL
     * 
     * Output: JSON response confirming permanent deletion
     * {
     *   "status": true,
     *   "message": "Product permanently deleted",
     *   "data": null
     * }
     * 
     * Logic:
     * 1. Force delete via service (removes from database)
     * 2. This action is irreversible
     * 3. Return success response
     * 
     * Warning: This permanently removes the record. Use with caution!
     */
    public function forceDestroy(int $id): JsonResponse
    {
        $this->productService->forceDeleteProduct($id);

        return ApiResponse::success(
            null,
            'Product permanently deleted'
        );
    }
}
