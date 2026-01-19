<?php

namespace App\Repositories;

use App\Models\Product;
use App\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Product Repository Implementation
 * 
 * Purpose: Handle all database operations for products
 * This follows Single Responsibility Principle - only handles data access
 * Implements the ProductRepositoryInterface for loose coupling
 */
class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Get all products with filters (search, sort, pagination)
     * 
     * Input:
     * - $filters['search'] (string|null): Search term for name/description
     * - $filters['sort_by'] (string): Column to sort by (name, created_at)
     * - $filters['order'] (string): Sort direction (asc, desc)
     * - $filters['per_page'] (int): Items per page
     * 
     * Output: LengthAwarePaginator - Paginated products with metadata
     * 
     * Logic:
     * 1. Start with base query
     * 2. Apply search filter if provided
     * 3. Apply sorting with whitelist validation
     * 4. Return paginated results
     */
    public function getAllProducts(array $filters): LengthAwarePaginator
    {
        // Extract filters with defaults
        $search = $filters['search'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $order = $filters['order'] ?? 'desc';
        $perPage = $filters['per_page'] ?? 10;

        // Allowed sortable columns (security: prevent SQL injection)
        $allowedSorts = ['name', 'created_at', 'updated_at'];

        // Build query
        $query = Product::query();

        // Apply search filter on name and description
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply sorting (only if column is whitelisted)
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $order);
        }

        // Return paginated results
        return $query->paginate($perPage);
    }

    /**
     * Find product by ID
     * 
     * Input: $id (int) - Product identifier
     * Output: Product|null - Product model or null
     * Logic: Simple eloquent find operation
     */
    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    /**
     * Create a new product
     * 
     * Input: $data (array) - ['name' => string, 'description' => string|null]
     * Output: Product - Newly created product model
     * Logic: Mass assignment using Eloquent create method
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    /**
     * Update existing product
     * 
     * Input:
     * - $product (Product) - Product model to update
     * - $data (array) - Updated attributes
     * 
     * Output: Product - Updated product model
     * 
     * Logic:
     * 1. Update model with new data
     * 2. Refresh to get latest state from database
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh();
    }

    /**
     * Soft delete a product
     * 
     * Input: $product (Product) - Product to delete
     * Output: bool - True if successful
     * Logic: Use Laravel's soft delete (sets deleted_at timestamp)
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Get all soft-deleted products
     * 
     * Input: None
     * Output: Collection - All trashed products
     * Logic: Query only soft-deleted records using onlyTrashed scope
     */
    public function getTrashed(): Collection
    {
        return Product::onlyTrashed()->get();
    }

    /**
     * Restore a soft-deleted product
     * 
     * Input: $id (int) - Product identifier
     * Output: Product - Restored product model
     * 
     * Logic:
     * 1. Find product in trash
     * 2. Restore it (clears deleted_at)
     * 3. Return refreshed model
     */
    public function restore(int $id): Product
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return $product->refresh();
    }

    /**
     * Permanently delete a product
     * 
     * Input: $id (int) - Product identifier
     * Output: bool - True if successful
     * Logic: Force delete removes record from database permanently
     */
    public function forceDelete(int $id): bool
    {
        $product = Product::withTrashed()->findOrFail($id);
        return $product->forceDelete();
    }
}
