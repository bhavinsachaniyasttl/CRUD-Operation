<?php

namespace App\Services;

use App\Models\Product;
use App\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Service Layer
 * 
 * Purpose: Handle business logic for product operations
 * This follows Single Responsibility Principle (SOLID)
 * Separates business logic from controllers and data access
 */
class ProductService
{
    /**
     * Constructor with dependency injection
     * 
     * Input: ProductRepositoryInterface - Abstraction of data layer
     * This follows Dependency Inversion Principle - depend on interface, not concrete class
     */
    public function __construct(
        private ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Get all products with filters
     * 
     * Input: $filters (array) - Query parameters for filtering/sorting
     * Output: LengthAwarePaginator - Paginated product list
     * 
     * Logic:
     * Delegates to repository layer - service can add business rules if needed
     */
    public function getAllProducts(array $filters): LengthAwarePaginator
    {
        return $this->productRepository->getAllProducts($filters);
    }

    /**
     * Get a single product by ID
     * 
     * Input: $id (int) - Product identifier
     * Output: Product - Product model
     * 
     * Logic:
     * 1. Fetch from repository
     * 2. Throw exception if not found (handled by exception handler)
     */
    public function getProductById(int $id): Product
    {
        $product = $this->productRepository->findById($id);
        
        if (!$product) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                "Product with ID {$id} not found"
            );
        }

        return $product;
    }

    /**
     * Create a new product
     * 
     * Input: $data (array) - Validated product data
     * Output: Product - Newly created product
     * 
     * Logic:
     * 1. Validate business rules (if any)
     * 2. Create via repository
     * 3. Could trigger events/notifications here
     */
    public function createProduct(array $data): Product
    {
        // Business logic can go here (e.g., slug generation, image processing)
        // For now, we just create the product
        
        return $this->productRepository->create($data);
    }

    /**
     * Update an existing product
     * 
     * Input:
     * - $id (int) - Product identifier
     * - $data (array) - Validated update data
     * 
     * Output: Product - Updated product
     * 
     * Logic:
     * 1. Find product (throws exception if not found)
     * 2. Apply business rules if any
     * 3. Update via repository
     */
    public function updateProduct(int $id, array $data): Product
    {
        $product = $this->getProductById($id);
        
        // Business logic can be added here
        
        return $this->productRepository->update($product, $data);
    }

    /**
     * Soft delete a product
     * 
     * Input: $id (int) - Product identifier
     * Output: bool - Success status
     * 
     * Logic:
     * 1. Find product
     * 2. Check business rules (e.g., can't delete if has orders)
     * 3. Soft delete via repository
     */
    public function deleteProduct(int $id): bool
    {
        $product = $this->getProductById($id);
        
        // Business logic: e.g., check if product can be deleted
        // if ($product->orders()->exists()) {
        //     throw new \Exception("Cannot delete product with existing orders");
        // }
        
        return $this->productRepository->delete($product);
    }

    /**
     * Get all trashed products
     * 
     * Input: None
     * Output: Collection - Soft-deleted products
     * Logic: Retrieve from repository
     */
    public function getTrashedProducts(): Collection
    {
        return $this->productRepository->getTrashed();
    }

    /**
     * Restore a soft-deleted product
     * 
     * Input: $id (int) - Product identifier
     * Output: Product - Restored product
     * 
     * Logic:
     * 1. Find in trash
     * 2. Restore via repository
     */
    public function restoreProduct(int $id): Product
    {
        return $this->productRepository->restore($id);
    }

    /**
     * Permanently delete a product
     * 
     * Input: $id (int) - Product identifier
     * Output: bool - Success status
     * 
     * Logic:
     * Force delete removes from database permanently
     * Use with caution!
     */
    public function forceDeleteProduct(int $id): bool
    {
        return $this->productRepository->forceDelete($id);
    }
}
