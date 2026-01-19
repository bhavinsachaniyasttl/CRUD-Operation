# Development Guide - Creating Your Own CRUD APIs

Learn how to create new CRUD APIs following SOLID principles and clean architecture patterns.

## 📋 Table of Contents

- [Architecture Overview](#architecture-overview)
- [SOLID Principles Applied](#solid-principles-applied)
- [Project Layers](#project-layers)
- [Step-by-Step Guide](#step-by-step-guide)
  - [Example: Creating a Category API](#example-creating-a-category-api)
- [Code Templates](#code-templates)
- [Best Practices](#best-practices)
- [Common Patterns](#common-patterns)
- [Testing Your API](#testing-your-api)

## 🏗️ Architecture Overview

This project follows a **layered architecture** pattern:

```
HTTP Request
    ↓
Controller (HTTP Layer)
    ↓
Service (Business Logic Layer)
    ↓
Repository (Data Access Layer)
    ↓
Model (Database)
```

**Benefits:**
- **Separation of Concerns** - Each layer has a single responsibility
- **Testability** - Easy to mock and test individual layers
- **Maintainability** - Changes in one layer don't affect others
- **Flexibility** - Easy to swap implementations (e.g., change database)

## 💎 SOLID Principles Applied

### S - Single Responsibility Principle

Each class has one job:
- **Controller** - Handle HTTP requests/responses
- **Service** - Business logic
- **Repository** - Database operations
- **FormRequest** - Validation
- **Resource** - Response transformation

### O - Open/Closed Principle

Classes are open for extension, closed for modification:
- Use interfaces for contracts
- Extend base classes without changing them
- Add new features without breaking existing code

### L - Liskov Substitution Principle

Interfaces can be replaced with implementations:
- `ProductRepositoryInterface` can be substituted with any implementation
- Makes testing easier (mock implementations)

### I - Interface Segregation Principle

Small, focused interfaces:
- Repository interface defines only data operations
- Service handles only business logic

### D - Dependency Inversion Principle

Depend on abstractions, not concretions:
- Services depend on `RepositoryInterface`, not concrete `Repository`
- Laravel's Service Container handles dependency injection

## 📚 Project Layers

### 1. Model Layer (`app/Models/`)

**Purpose:** Represent database tables as PHP objects

**Responsibilities:**
- Define table structure
- Handle relationships
- Define attribute casting
- Manage soft deletes

### 2. Repository Layer (`app/Repositories/`)

**Purpose:** Abstract database operations

**Responsibilities:**
- CRUD operations
- Query building
- Data retrieval logic
- No business logic

### 3. Service Layer (`app/Services/`)

**Purpose:** Implement business logic

**Responsibilities:**
- Business rules
- Data validation (beyond HTTP validation)
- Coordinate multiple repositories
- Transaction management
- Event dispatching

### 4. Controller Layer (`app/Http/Controllers/`)

**Purpose:** Handle HTTP requests

**Responsibilities:**
- Extract request data
- Call appropriate service methods
- Transform responses
- Return HTTP responses
- No business logic

### 5. Request Layer (`app/Http/Requests/`)

**Purpose:** Validate incoming data

**Responsibilities:**
- Define validation rules
- Custom error messages
- Authorization checks

### 6. Resource Layer (`app/Http/Resources/`)

**Purpose:** Transform data for API responses

**Responsibilities:**
- Format data consistently
- Hide sensitive fields
- Add computed fields
- Structure pagination

## 🚀 Step-by-Step Guide

### Example: Creating a Category API

Let's create a complete CRUD API for categories that follows the same pattern as products.

---

### **Step 1: Create Migration**

```powershell
php artisan make:migration create_categories_table
```

Edit `database/migrations/xxxx_create_categories_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique()->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
```

Run migration:

```powershell
php artisan migrate
```

---

### **Step 2: Create Model**

```powershell
php artisan make:model Category
```

Edit `app/Models/Category.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

/**
 * Category Model
 * 
 * Represents product categories in the system
 */
class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Boot method - Auto-generate slug from name
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * Relationships
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
```

---

### **Step 3: Create Repository Interface**

Create `app/Contracts/CategoryRepositoryInterface.php`:

```php
<?php

namespace App\Contracts;

use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CategoryRepositoryInterface
{
    public function getAllCategories(array $filters): LengthAwarePaginator;
    public function findById(int $id): ?Category;
    public function create(array $data): Category;
    public function update(Category $category, array $data): Category;
    public function delete(Category $category): bool;
    public function getTrashed(): Collection;
    public function restore(int $id): Category;
    public function forceDelete(int $id): bool;
}
```

---

### **Step 4: Create Repository Implementation**

Create `app/Repositories/CategoryRepository.php`:

```php
<?php

namespace App\Repositories;

use App\Models\Category;
use App\Contracts\CategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Category Repository
 * 
 * Handles all database operations for categories
 */
class CategoryRepository implements CategoryRepositoryInterface
{
    public function getAllCategories(array $filters): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $order = $filters['order'] ?? 'desc';
        $perPage = $filters['per_page'] ?? 10;
        $isActive = $filters['is_active'] ?? null;

        $allowedSorts = ['name', 'created_at', 'updated_at'];

        $query = Category::query();

        // Filter by search
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by active status
        if ($isActive !== null) {
            $query->where('is_active', $isActive);
        }

        // Apply sorting
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $order);
        }

        return $query->paginate($perPage);
    }

    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->refresh();
    }

    public function delete(Category $category): bool
    {
        return $category->delete();
    }

    public function getTrashed(): Collection
    {
        return Category::onlyTrashed()->get();
    }

    public function restore(int $id): Category
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();
        return $category->refresh();
    }

    public function forceDelete(int $id): bool
    {
        $category = Category::withTrashed()->findOrFail($id);
        return $category->forceDelete();
    }
}
```

---

### **Step 5: Create Service**

Create `app/Services/CategoryService.php`:

```php
<?php

namespace App\Services;

use App\Models\Category;
use App\Contracts\CategoryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Category Service
 * 
 * Handles business logic for category operations
 */
class CategoryService
{
    public function __construct(
        private CategoryRepositoryInterface $categoryRepository
    ) {}

    public function getAllCategories(array $filters): LengthAwarePaginator
    {
        return $this->categoryRepository->getAllCategories($filters);
    }

    public function getCategoryById(int $id): Category
    {
        $category = $this->categoryRepository->findById($id);
        
        if (!$category) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                "Category with ID {$id} not found"
            );
        }

        return $category;
    }

    public function createCategory(array $data): Category
    {
        // Business logic: Check for duplicate slugs
        // Additional validation or data transformation can go here
        
        return $this->categoryRepository->create($data);
    }

    public function updateCategory(int $id, array $data): Category
    {
        $category = $this->getCategoryById($id);
        
        // Business logic can be added here
        
        return $this->categoryRepository->update($category, $data);
    }

    public function deleteCategory(int $id): bool
    {
        $category = $this->getCategoryById($id);
        
        // Business rule: Prevent deletion if category has products
        if ($category->products()->exists()) {
            throw new \Exception(
                "Cannot delete category with existing products. Remove products first."
            );
        }
        
        return $this->categoryRepository->delete($category);
    }

    public function getTrashedCategories(): Collection
    {
        return $this->categoryRepository->getTrashed();
    }

    public function restoreCategory(int $id): Category
    {
        return $this->categoryRepository->restore($id);
    }

    public function forceDeleteCategory(int $id): bool
    {
        return $this->categoryRepository->forceDelete($id);
    }
}
```

---

### **Step 6: Create Form Requests**

```powershell
php artisan make:request StoreCategoryRequest
php artisan make:request UpdateCategoryRequest
```

Edit `app/Http/Requests/StoreCategoryRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:categories,name',
            'slug' => 'nullable|string|max:100|unique:categories,slug',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Category name is required',
            'name.unique' => 'Category name already exists',
        ];
    }
}
```

Edit `app/Http/Requests/UpdateCategoryRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category');
        
        return [
            'name' => "sometimes|string|max:100|unique:categories,name,{$categoryId}",
            'slug' => "sometimes|string|max:100|unique:categories,slug,{$categoryId}",
            'description' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
```

---

### **Step 7: Create API Resources**

```powershell
php artisan make:resource CategoryResource
php artisan make:resource CategoryCollection
```

Edit `app/Http/Resources/CategoryResource.php`:

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'products_count' => $this->when(
                $this->relationLoaded('products'),
                $this->products->count()
            ),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when(
                $this->deleted_at !== null,
                $this->deleted_at?->toISOString()
            ),
        ];
    }
}
```

Edit `app/Http/Resources/CategoryCollection.php`:

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => CategoryResource::collection($this->collection),
            'meta' => [
                'total' => $this->total(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
            ],
        ];
    }
}
```

---

### **Step 8: Create Controller**

```powershell
php artisan make:controller Api/CategoryController --api
```

Edit `app/Http/Controllers/Api/CategoryController.php`:

```php
<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\CategoryService;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryCollection;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $categoryService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'sort_by' => $request->get('sort_by', 'created_at'),
            'order' => $request->get('order', 'desc'),
            'per_page' => $request->integer('per_page', 10),
            'is_active' => $request->get('is_active'),
        ];

        $categories = $this->categoryService->getAllCategories($filters);

        return ApiResponse::success(
            new CategoryCollection($categories),
            'Categories fetched successfully'
        );
    }

    public function show(int $id): JsonResponse
    {
        $category = $this->categoryService->getCategoryById($id);

        return ApiResponse::success(
            new CategoryResource($category),
            'Category fetched successfully'
        );
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->createCategory($request->validated());

        return ApiResponse::success(
            new CategoryResource($category),
            'Category created successfully',
            201
        );
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $category = $this->categoryService->updateCategory($id, $request->validated());

        return ApiResponse::success(
            new CategoryResource($category),
            'Category updated successfully'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->categoryService->deleteCategory($id);

        return ApiResponse::success(null, 'Category deleted successfully');
    }

    // Additional methods for soft deletes
    public function trashed(): JsonResponse
    {
        $categories = $this->categoryService->getTrashedCategories();
        return ApiResponse::success(CategoryResource::collection($categories), 'Trashed categories fetched');
    }

    public function restore(int $id): JsonResponse
    {
        $category = $this->categoryService->restoreCategory($id);
        return ApiResponse::success(new CategoryResource($category), 'Category restored');
    }

    public function forceDestroy(int $id): JsonResponse
    {
        $this->categoryService->forceDeleteCategory($id);
        return ApiResponse::success(null, 'Category permanently deleted');
    }
}
```

---

### **Step 9: Register Repository Binding**

Edit `app/Providers/RepositoryServiceProvider.php`:

```php
public function register(): void
{
    $this->app->bind(
        ProductRepositoryInterface::class,
        ProductRepository::class
    );

    // Add new binding
    $this->app->bind(
        \App\Contracts\CategoryRepositoryInterface::class,
        \App\Repositories\CategoryRepository::class
    );
}
```

---

### **Step 10: Add Routes**

Edit `routes/api.php`:

```php
use App\Http\Controllers\Api\CategoryController;

// Category routes
Route::apiResource('categories', CategoryController::class);

Route::prefix('categories')->group(function () {
    Route::get('trashed', [CategoryController::class, 'trashed']);
    Route::post('{id}/restore', [CategoryController::class, 'restore']);
    Route::delete('{id}/force', [CategoryController::class, 'forceDestroy']);
});
```

---

### **Step 11: Test Your API**

```powershell
# Create category
$body = @{
    name = "Electronics"
    description = "Electronic products"
    is_active = $true
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/categories" `
    -Method POST `
    -ContentType "application/json" `
    -Body $body

# List categories
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/categories" -Method GET

# Update category
$updateBody = @{ name = "Consumer Electronics" } | ConvertTo-Json
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/categories/1" `
    -Method PUT `
    -ContentType "application/json" `
    -Body $updateBody

# Delete category
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/categories/1" -Method DELETE
```

---

## 📝 Code Templates

### Quick Template Checklist

For each new resource, create:

- [ ] Migration file
- [ ] Model
- [ ] Repository Interface (`Contracts/`)
- [ ] Repository Implementation (`Repositories/`)
- [ ] Service (`Services/`)
- [ ] Form Requests (Store & Update)
- [ ] API Resources (Resource & Collection)
- [ ] Controller
- [ ] Repository binding in `RepositoryServiceProvider`
- [ ] Routes in `api.php`

## ✅ Best Practices

### 1. Always Comment Your Code

```php
/**
 * Method description
 * 
 * Input: Parameter descriptions
 * Output: Return value description
 * Logic: Brief explanation of what the method does
 */
```

### 2. Use Type Hints

```php
public function getCategory(int $id): Category
{
    // ...
}
```

### 3. Handle Exceptions

```php
if (!$resource) {
    throw new ModelNotFoundException("Resource not found");
}
```

### 4. Validate Everything

```php
// Use Form Requests for validation
public function store(StoreResourceRequest $request)
{
    $validated = $request->validated();
}
```

### 5. Use Transactions for Complex Operations

```php
use Illuminate\Support\Facades\DB;

DB::transaction(function () {
    // Multiple database operations
});
```

### 6. Keep Controllers Thin

❌ **Bad:**
```php
public function store(Request $request)
{
    // Validation
    // Business logic
    // Database operations
    // Email sending
    // File uploads
}
```

✅ **Good:**
```php
public function store(StoreRequest $request)
{
    $resource = $this->service->create($request->validated());
    return ApiResponse::success($resource, 'Created', 201);
}
```

## 🧪 Testing Your API

### Manual Testing Checklist

For each endpoint:

- [ ] Test with valid data
- [ ] Test with invalid data (validation)
- [ ] Test with missing data
- [ ] Test with non-existent ID (404)
- [ ] Test pagination
- [ ] Test search/filtering
- [ ] Test sorting

### Automated Testing (Pest PHP)

Create `tests/Feature/CategoryTest.php`:

```php
<?php

use App\Models\Category;

test('can create category', function () {
    $response = $this->postJson('/api/categories', [
        'name' => 'Test Category',
        'description' => 'Test Description',
    ]);

    $response->assertStatus(201)
        ->assertJson([
            'status' => true,
            'message' => 'Category created successfully',
        ]);

    $this->assertDatabaseHas('categories', [
        'name' => 'Test Category',
    ]);
});

test('can list categories', function () {
    Category::factory()->count(5)->create();

    $response = $this->getJson('/api/categories');

    $response->assertStatus(200)
        ->assertJsonStructure([
            'status',
            'message',
            'data' => [
                'data' => [
                    '*' => ['id', 'name', 'slug'],
                ],
                'meta',
            ],
        ]);
});
```

Run tests:

```powershell
php artisan test
```

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [SOLID Principles Explained](https://www.digitalocean.com/community/conceptual_articles/s-o-l-i-d-the-first-five-principles-of-object-oriented-design)
- [Repository Pattern](https://designpatternsphp.readthedocs.io/en/latest/More/Repository/README.html)
- [API Resource Documentation](https://laravel.com/docs/eloquent-resources)

## 🎯 Next Steps

1. **Add Relationships** - Link products to categories
2. **Add Authorization** - Implement role-based access control
3. **Add Caching** - Cache frequent queries
4. **Add Rate Limiting** - Protect against abuse
5. **Add Logging** - Track API usage
6. **Add Events** - Trigger actions on CRUD operations
7. **Write Tests** - Automated test coverage

---

**Happy Coding! 🚀** You now have all the tools to create professional CRUD APIs following industry best practices.
