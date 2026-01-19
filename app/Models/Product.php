<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Product Model
 * 
 * Purpose: Represent a product entity in the application
 * 
 * Database Table: products
 * 
 * Attributes:
 * - id (bigint): Primary key, auto-increment
 * - name (string, 150): Product name
 * - description (text, nullable): Product description
 * - created_at (timestamp): Record creation time
 * - updated_at (timestamp): Last update time
 * - deleted_at (timestamp, nullable): Soft delete timestamp
 * 
 * Features:
 * - SoftDeletes: Products are not permanently deleted, just marked as deleted
 * - HasFactory: Enables model factories for testing/seeding
 */
class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable
     * 
     * These fields can be filled using create() or fill() methods
     * Security: Only listed fields can be mass-assigned to prevent vulnerabilities
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * The attributes that should be cast
     * 
     * Automatically cast attributes to specific types
     * 
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization
     * 
     * These fields won't be included in JSON/array output
     * Useful for sensitive data
     * 
     * @var array<int, string>
     */
    protected $hidden = [
        // Add any fields you want to hide from API responses
        // Example: 'internal_notes', 'cost_price'
    ];
}

