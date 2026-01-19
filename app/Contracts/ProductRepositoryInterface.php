<?php

namespace App\Contracts;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Repository Interface
 * 
 * Purpose: Define the contract for product data operations
 * This follows the Dependency Inversion Principle (SOLID)
 * Controllers depend on this interface, not concrete implementation
 */
interface ProductRepositoryInterface
{
    /**
     * Get all products with optional filters
     * 
     * @param array $filters - Search, sort, and pagination parameters
     * @return LengthAwarePaginator - Paginated product collection
     */
    public function getAllProducts(array $filters): LengthAwarePaginator;

    /**
     * Find a product by ID
     * 
     * @param int $id - Product identifier
     * @return Product|null - Product model or null if not found
     */
    public function findById(int $id): ?Product;

    /**
     * Create a new product
     * 
     * @param array $data - Product attributes [name, description]
     * @return Product - Newly created product model
     */
    public function create(array $data): Product;

    /**
     * Update an existing product
     * 
     * @param Product $product - Product model to update
     * @param array $data - Updated attributes
     * @return Product - Updated product model
     */
    public function update(Product $product, array $data): Product;

    /**
     * Soft delete a product
     * 
     * @param Product $product - Product model to delete
     * @return bool - True if deletion successful
     */
    public function delete(Product $product): bool;

    /**
     * Get all trashed products
     * 
     * @return Collection - Collection of soft-deleted products
     */
    public function getTrashed(): Collection;

    /**
     * Restore a soft-deleted product
     * 
     * @param int $id - Product identifier
     * @return Product - Restored product model
     */
    public function restore(int $id): Product;

    /**
     * Permanently delete a product
     * 
     * @param int $id - Product identifier
     * @return bool - True if permanent deletion successful
     */
    public function forceDelete(int $id): bool;
}
