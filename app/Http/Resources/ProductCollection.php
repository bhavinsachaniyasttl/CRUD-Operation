<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Product Collection Resource
 * 
 * Purpose: Transform paginated product collection with metadata
 * Provides consistent structure for list endpoints
 */
class ProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array
     * 
     * Input: $request (Request) - HTTP request
     * Output: array - Collection data with pagination metadata
     * 
     * Logic:
     * 1. Wrap products in ProductResource
     * 2. Include pagination metadata
     * 3. Add any collection-level computed data
     * 
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => ProductResource::collection($this->collection),
            'meta' => [
                'total' => $this->total(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
            ],
            'links' => [
                'first' => $this->url(1),
                'last' => $this->url($this->lastPage()),
                'prev' => $this->previousPageUrl(),
                'next' => $this->nextPageUrl(),
            ],
        ];
    }
}
