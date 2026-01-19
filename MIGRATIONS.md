# Database Migrations Guide

Complete guide for managing database migrations in this Laravel project.

## 📋 Table of Contents

- [What are Migrations?](#what-are-migrations)
- [Existing Migrations](#existing-migrations)
- [Running Migrations](#running-migrations)
- [Creating New Migrations](#creating-new-migrations)
- [Modifying Migrations](#modifying-migrations)
- [Rolling Back Migrations](#rolling-back-migrations)
- [Migration Best Practices](#migration-best-practices)
- [Common Issues](#common-issues)

## 🎯 What are Migrations?

Migrations are like version control for your database. They allow you to:
- Define database schema in PHP code
- Share database structure with your team
- Track changes to your database over time
- Easily rollback changes if needed

## 📁 Existing Migrations

This project includes the following migrations:

### 1. Create Users Table
**File:** `0001_01_01_000000_create_users_table.php`

Creates the users table for authentication.

### 2. Create Cache Table
**File:** `0001_01_01_000001_create_cache_table.php`

Creates cache storage tables.

### 3. Create Jobs Table
**File:** `0001_01_01_000002_create_jobs_table.php`

Creates queue jobs tables for background processing.

### 4. Create Products Table ⭐
**File:** `2026_01_16_124719_create_products_table.php`

Creates the main products table with:

```php
Schema::create('products', function (Blueprint $table) {
    $table->bigIncrements('id');           // Primary key
    $table->string('name', 150)->index();  // Product name (indexed)
    $table->text('description')->nullable(); // Product description
    $table->timestamps();                   // created_at, updated_at
    $table->softDeletes();                 // deleted_at (soft deletes)
});
```

**Columns:**
- `id` - Auto-incrementing primary key
- `name` - Product name (max 150 characters, indexed for faster searches)
- `description` - Product description (nullable)
- `created_at` - Timestamp when record was created
- `updated_at` - Timestamp when record was last updated
- `deleted_at` - Timestamp when record was soft-deleted (null if active)

### 5. Create Personal Access Tokens Table
**File:** `2026_01_16_131616_create_personal_access_tokens_table.php`

Creates table for Laravel Sanctum API tokens.

## 🚀 Running Migrations

### First Time Setup

When you first clone the project:

```powershell
# Run all pending migrations
php artisan migrate
```

**Output:**
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table (45.67ms)
Migrating: 0001_01_01_000001_create_cache_table
Migrated:  0001_01_01_000001_create_cache_table (12.34ms)
...
Migrating: 2026_01_16_124719_create_products_table
Migrated:  2026_01_16_124719_create_products_table (23.45ms)
```

### Check Migration Status

```powershell
# See which migrations have run
php artisan migrate:status
```

**Output:**
```
Migration name ................................................. Batch / Status
0001_01_01_000000_create_users_table .............................. [1] Ran
0001_01_01_000001_create_cache_table .............................. [1] Ran
2026_01_16_124719_create_products_table ........................... [1] Ran
```

### Fresh Migration (Reset Database)

**⚠️ Warning: This deletes ALL data!**

```powershell
# Drop all tables and re-run migrations
php artisan migrate:fresh
```

Use this when:
- Starting development from scratch
- Database structure is corrupted
- You want a clean slate

### Fresh Migration with Seeders

```powershell
# Reset database and populate with sample data
php artisan migrate:fresh --seed
```

## 📝 Creating New Migrations

### Step 1: Generate Migration File

```powershell
# Create a new migration
php artisan make:migration create_categories_table
```

This creates a file like: `database/migrations/2026_01_19_123456_create_categories_table.php`

### Step 2: Define Table Structure

Open the generated file and edit the `up()` method:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

### Step 3: Run the Migration

```powershell
php artisan migrate
```

### Common Column Types

```php
// Primary Key
$table->bigIncrements('id');

// Strings
$table->string('name', 150);           // VARCHAR(150)
$table->text('description');           // TEXT
$table->char('code', 10);              // CHAR(10)

// Numbers
$table->integer('quantity');           // INTEGER
$table->bigInteger('views');           // BIGINT
$table->decimal('price', 8, 2);        // DECIMAL(8,2) - for money

// Booleans
$table->boolean('is_active')->default(true);

// Dates
$table->date('birth_date');            // DATE
$table->datetime('published_at');      // DATETIME
$table->timestamp('verified_at')->nullable();

// Special
$table->timestamps();                  // created_at, updated_at
$table->softDeletes();                 // deleted_at
$table->json('metadata');              // JSON column

// Foreign Keys
$table->foreignId('user_id')
    ->constrained()
    ->onDelete('cascade');
```

### Modifiers

```php
->nullable()                // Allow NULL values
->default('value')          // Set default value
->unique()                  // Add unique constraint
->index()                   // Add index for faster queries
->unsigned()                // Unsigned numbers only
->after('column')           // Position after specific column
```

## 🔄 Modifying Migrations

### Adding Columns to Existing Table

```powershell
# Create modification migration
php artisan make:migration add_price_to_products_table
```

Edit the migration:

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->decimal('price', 10, 2)->after('description')->nullable();
        $table->integer('stock')->default(0)->after('price');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['price', 'stock']);
    });
}
```

### Modifying Columns

First, install doctrine/dbal:

```powershell
composer require doctrine/dbal
```

Then create migration:

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('name', 200)->change(); // Increase length
        $table->text('description')->nullable(false)->change(); // Make required
    });
}
```

### Renaming Columns

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->renameColumn('name', 'product_name');
    });
}
```

### Dropping Columns

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['old_column', 'another_column']);
    });
}
```

## ⏮️ Rolling Back Migrations

### Rollback Last Batch

```powershell
# Undo the last migration batch
php artisan migrate:rollback
```

### Rollback Specific Steps

```powershell
# Rollback last 3 migration batches
php artisan migrate:rollback --step=3
```

### Rollback All Migrations

```powershell
# Undo all migrations
php artisan migrate:reset
```

### Rollback and Re-run

```powershell
# Rollback and re-run all migrations
php artisan migrate:refresh

# With seeding
php artisan migrate:refresh --seed
```

## ✅ Migration Best Practices

### 1. Never Modify Existing Migrations

❌ **Bad:**
```php
// Editing 2026_01_16_124719_create_products_table.php after it's been run
```

✅ **Good:**
```php
// Create new migration: 2026_01_19_add_price_to_products.php
```

**Why?** Once a migration has been run in production, modifying it can cause inconsistencies.

### 2. Always Define Down Method

```php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        // ...
    });
}

public function down(): void
{
    Schema::dropIfExists('products'); // Always provide rollback
}
```

### 3. Use Descriptive Names

❌ **Bad:** `php artisan make:migration update_table`

✅ **Good:** `php artisan make:migration add_price_and_stock_to_products_table`

### 4. Add Indexes for Foreign Keys

```php
$table->foreignId('category_id')
    ->constrained()           // Creates foreign key
    ->onDelete('cascade');    // Delete products when category is deleted
```

### 5. Use Soft Deletes When Appropriate

```php
$table->softDeletes(); // Adds deleted_at column
```

Then in your model:

```php
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
}
```

### 6. Order Migrations Correctly

Create migrations in the order they should run:
1. Users table
2. Categories table
3. Products table (depends on categories)
4. Product images table (depends on products)

## 🐛 Common Issues

### Issue 1: "SQLSTATE[HY000]: General error: 1 no such table"

**Cause:** Migration hasn't been run.

**Solution:**
```powershell
php artisan migrate
```

### Issue 2: "SQLSTATE[42S01]: Base table or view already exists"

**Cause:** Table already exists in database.

**Solution:**
```powershell
# Option 1: Rollback and re-run
php artisan migrate:rollback
php artisan migrate

# Option 2: Fresh start (⚠️ deletes data)
php artisan migrate:fresh
```

### Issue 3: "Nothing to migrate"

**Cause:** All migrations have already been run.

**Solution:**
```powershell
# Check status
php artisan migrate:status

# If you created a new migration, it should appear as "Pending"
```

### Issue 4: "Syntax error or access violation"

**Cause:** Invalid column definition or database permissions.

**Solution:**
- Check your migration syntax
- Ensure database file has write permissions
- Check Laravel logs: `storage/logs/laravel.log`

### Issue 5: Foreign Key Constraint Fails

**Cause:** Referenced table doesn't exist yet.

**Solution:**
- Ensure parent table migration runs first (check timestamp in filename)
- Or rename migration file to run in correct order

## 📚 Advanced Topics

### Database Transactions

Migrations run inside transactions automatically. If any part fails, everything rolls back.

### Squashing Migrations

For old projects with many migrations:

```powershell
php artisan schema:dump

# With SQLite
php artisan schema:dump --database=sqlite

# This creates a schema file to replace old migrations
```

### Multiple Database Connections

```php
Schema::connection('mysql')->create('products', function (Blueprint $table) {
    // ...
});
```

## 📖 Further Reading

- [Laravel Migration Documentation](https://laravel.com/docs/migrations)
- [Database Schema Builder](https://laravel.com/docs/schema-builder)
- [Eloquent ORM](https://laravel.com/docs/eloquent)

---

**Need Help?** Check the main [README.md](./README.md) or open an issue on GitHub.
