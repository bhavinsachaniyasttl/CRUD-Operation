<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Product API Resource
 * 
 * Purpose: Transform product model into consistent JSON response
 * This follows Interface Segregation Principle - clients receive only what they need
 * Provides a consistent API contract regardless of internal model changes
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array
     * 
     * Input:
     * - $request (Request) - HTTP request object
     * 
     * Output: array - Formatted product data
     * 
     * Logic:
     * 1. Map internal model attributes to API format
     * 2. Format dates consistently
     * 3. Hide sensitive data
     * 4. Add computed fields if needed
     * 
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Include deleted_at only if product is trashed
            'deleted_at' => $this->when(
                $this->deleted_at !== null,
                $this->deleted_at?->toISOString()
            ),
        ];
    }
}
