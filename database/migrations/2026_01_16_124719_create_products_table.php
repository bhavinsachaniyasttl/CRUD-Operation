<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Purpose: Create the products table
     * 
     * Input: None
     * Output: void
     * 
     * Logic:
     * Creates table with following columns:
     * - id: Primary key (auto-increment)
     * - name: Product name (indexed for faster searches)
     * - description: Product description (nullable)
     * - created_at, updated_at: Timestamps
     * - deleted_at: Soft delete timestamp (nullable)
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 150)->index(); // Indexed for search performance
            $table->text('description')->nullable(); // Added description field
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     * 
     * Purpose: Rollback the migration
     * 
     * Input: None
     * Output: void
     * 
     * Logic: Drop the products table if it exists
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
