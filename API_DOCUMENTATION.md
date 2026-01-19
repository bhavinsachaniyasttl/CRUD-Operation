# API Documentation

Complete reference for all API endpoints in the Product Management system.

## 📋 Table of Contents

- [Base URL](#base-url)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Error Handling](#error-handling)
- [Endpoints](#endpoints)
  - [List Products](#1-list-products)
  - [Get Single Product](#2-get-single-product)
  - [Create Product](#3-create-product)
  - [Update Product](#4-update-product)
  - [Delete Product](#5-delete-product-soft-delete)
  - [List Trashed Products](#6-list-trashed-products)
  - [Restore Product](#7-restore-product)
  - [Force Delete Product](#8-force-delete-product)

## 🌐 Base URL

```
http://127.0.0.1:8000/api
```

All endpoints are prefixed with `/api`.

## 🔐 Authentication

Currently, authentication is **disabled** for easier testing. All endpoints are publicly accessible.

### To Enable Authentication

1. Uncomment the auth middleware in `routes/api.php`
2. Generate a user and token:

```powershell
php artisan tinker
```

```php
$user = User::factory()->create();
$token = $user->createToken('api-token')->plainTextToken;
echo $token;
exit
```

3. Add header to all requests:

```
Authorization: Bearer {your-token-here}
```

## 📦 Response Format

All API responses follow a consistent JSON structure:

### Success Response

```json
{
    "status": true,
    "message": "Success message here",
    "data": {
        // Response data
    }
}
```

### Error Response

```json
{
    "status": false,
    "message": "Error message here",
    "errors": {
        // Validation errors or error details
    }
}
```

### Paginated Response

```json
{
    "status": true,
    "message": "Products fetched successfully",
    "data": {
        "data": [
            // Array of products
        ],
        "meta": {
            "total": 50,
            "per_page": 10,
            "current_page": 1,
            "last_page": 5,
            "from": 1,
            "to": 10
        },
        "links": {
            "first": "http://127.0.0.1:8000/api/products?page=1",
            "last": "http://127.0.0.1:8000/api/products?page=5",
            "prev": null,
            "next": "http://127.0.0.1:8000/api/products?page=2"
        }
    }
}
```

## ❌ Error Handling

### HTTP Status Codes

- `200` - OK (Success)
- `201` - Created (Resource successfully created)
- `400` - Bad Request (Validation error)
- `404` - Not Found (Resource doesn't exist)
- `422` - Unprocessable Entity (Validation failed)
- `500` - Internal Server Error

### Validation Errors

```json
{
    "status": false,
    "message": "Validation failed",
    "errors": {
        "name": [
            "Product name is required"
        ],
        "description": [
            "Description must be a string"
        ]
    }
}
```

## 📍 Endpoints

### 1. List Products

Get a paginated list of all products with optional filtering and sorting.

**Endpoint:** `GET /api/products`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `search` | string | No | - | Search term for name/description |
| `sort_by` | string | No | `created_at` | Column to sort by (`name`, `created_at`, `updated_at`) |
| `order` | string | No | `desc` | Sort direction (`asc`, `desc`) |
| `per_page` | integer | No | `10` | Number of items per page |
| `page` | integer | No | `1` | Page number |

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products?search=laptop&sort_by=name&order=asc&per_page=5" -Method GET
```

```bash
# Linux/Mac
curl -X GET "http://127.0.0.1:8000/api/products?search=laptop&sort_by=name&order=asc&per_page=5"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Products fetched successfully",
    "data": {
        "data": [
            {
                "id": 1,
                "name": "Gaming Laptop",
                "description": "High-performance gaming laptop",
                "created_at": "2026-01-19T10:30:00.000000Z",
                "updated_at": "2026-01-19T10:30:00.000000Z"
            },
            {
                "id": 2,
                "name": "Business Laptop",
                "description": "Professional laptop for work",
                "created_at": "2026-01-19T11:00:00.000000Z",
                "updated_at": "2026-01-19T11:00:00.000000Z"
            }
        ],
        "meta": {
            "total": 2,
            "per_page": 5,
            "current_page": 1,
            "last_page": 1,
            "from": 1,
            "to": 2
        },
        "links": {
            "first": "http://127.0.0.1:8000/api/products?page=1",
            "last": "http://127.0.0.1:8000/api/products?page=1",
            "prev": null,
            "next": null
        }
    }
}
```

---

### 2. Get Single Product

Retrieve details of a specific product by ID.

**Endpoint:** `GET /api/products/{id}`

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | Product ID |

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" -Method GET
```

```bash
# Linux/Mac
curl -X GET "http://127.0.0.1:8000/api/products/1"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Product fetched successfully",
    "data": {
        "id": 1,
        "name": "Gaming Laptop",
        "description": "High-performance gaming laptop with RTX 4090",
        "created_at": "2026-01-19T10:30:00.000000Z",
        "updated_at": "2026-01-19T10:30:00.000000Z"
    }
}
```

**Error Response (404):**

```json
{
    "status": false,
    "message": "Product with ID 999 not found",
    "errors": null
}
```

---

### 3. Create Product

Create a new product.

**Endpoint:** `POST /api/products`

**Request Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

| Field | Type | Required | Constraints | Description |
|-------|------|----------|-------------|-------------|
| `name` | string | Yes | Max 150 characters | Product name |
| `description` | string | No | - | Product description |

**Example Request:**

```powershell
# Windows PowerShell
$body = @{
    name = "Gaming Laptop"
    description = "High-performance laptop for gaming"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products" `
    -Method POST `
    -ContentType "application/json" `
    -Body $body
```

```bash
# Linux/Mac
curl -X POST "http://127.0.0.1:8000/api/products" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Gaming Laptop",
    "description": "High-performance laptop for gaming"
  }'
```

**Example Response (201):**

```json
{
    "status": true,
    "message": "Product created successfully",
    "data": {
        "id": 1,
        "name": "Gaming Laptop",
        "description": "High-performance laptop for gaming",
        "created_at": "2026-01-19T10:30:00.000000Z",
        "updated_at": "2026-01-19T10:30:00.000000Z"
    }
}
```

**Validation Error Response (422):**

```json
{
    "status": false,
    "message": "Validation failed",
    "errors": {
        "name": [
            "Product name is required"
        ]
    }
}
```

---

### 4. Update Product

Update an existing product. You can send only the fields you want to update.

**Endpoint:** `PUT /api/products/{id}` or `PATCH /api/products/{id}`

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | Product ID to update |

**Request Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Request Body:**

| Field | Type | Required | Constraints | Description |
|-------|------|----------|-------------|-------------|
| `name` | string | No | Max 150 characters | Updated product name |
| `description` | string | No | - | Updated product description |

**Example Request:**

```powershell
# Windows PowerShell
$body = @{
    name = "Updated Gaming Laptop"
    description = "Updated description"
} | ConvertTo-Json

Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" `
    -Method PUT `
    -ContentType "application/json" `
    -Body $body
```

```bash
# Linux/Mac
curl -X PUT "http://127.0.0.1:8000/api/products/1" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Updated Gaming Laptop"
  }'
```

**Example Response:**

```json
{
    "status": true,
    "message": "Product updated successfully",
    "data": {
        "id": 1,
        "name": "Updated Gaming Laptop",
        "description": "High-performance laptop for gaming",
        "created_at": "2026-01-19T10:30:00.000000Z",
        "updated_at": "2026-01-19T12:00:00.000000Z"
    }
}
```

---

### 5. Delete Product (Soft Delete)

Soft delete a product. The product is not permanently removed, just marked as deleted.

**Endpoint:** `DELETE /api/products/{id}`

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | Product ID to delete |

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" -Method DELETE
```

```bash
# Linux/Mac
curl -X DELETE "http://127.0.0.1:8000/api/products/1"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Product deleted successfully",
    "data": null
}
```

**What Happens:**
- Product is marked with `deleted_at` timestamp
- Product won't appear in normal queries
- Product can be restored later
- Product still exists in database

---

### 6. List Trashed Products

Get all soft-deleted products.

**Endpoint:** `GET /api/products/trashed`

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/trashed" -Method GET
```

```bash
# Linux/Mac
curl -X GET "http://127.0.0.1:8000/api/products/trashed"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Trashed products fetched successfully",
    "data": [
        {
            "id": 1,
            "name": "Gaming Laptop",
            "description": "High-performance laptop",
            "created_at": "2026-01-19T10:30:00.000000Z",
            "updated_at": "2026-01-19T12:00:00.000000Z",
            "deleted_at": "2026-01-19T14:00:00.000000Z"
        }
    ]
}
```

---

### 7. Restore Product

Restore a soft-deleted product back to active state.

**Endpoint:** `POST /api/products/{id}/restore`

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | Product ID to restore |

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1/restore" -Method POST
```

```bash
# Linux/Mac
curl -X POST "http://127.0.0.1:8000/api/products/1/restore"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Product restored successfully",
    "data": {
        "id": 1,
        "name": "Gaming Laptop",
        "description": "High-performance laptop",
        "created_at": "2026-01-19T10:30:00.000000Z",
        "updated_at": "2026-01-19T12:00:00.000000Z"
    }
}
```

**What Happens:**
- `deleted_at` timestamp is cleared
- Product appears in normal queries again
- Product is fully active

---

### 8. Force Delete Product

Permanently delete a product from the database. **This action is irreversible!**

**Endpoint:** `DELETE /api/products/{id}/force`

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | Product ID to permanently delete |

**Example Request:**

```powershell
# Windows PowerShell
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1/force" -Method DELETE
```

```bash
# Linux/Mac
curl -X DELETE "http://127.0.0.1:8000/api/products/1/force"
```

**Example Response:**

```json
{
    "status": true,
    "message": "Product permanently deleted",
    "data": null
}
```

**⚠️ Warning:**
- This completely removes the record from the database
- Cannot be undone
- Use only when absolutely necessary

---

## 🧪 Testing Workflow

### Complete CRUD Test Flow

```powershell
# 1. Create a product
$body = @{ name = "Test Product"; description = "Test Description" } | ConvertTo-Json
$response = Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products" -Method POST -ContentType "application/json" -Body $body
$product = ($response.Content | ConvertFrom-Json).data
$productId = $product.id

# 2. Get all products
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products" -Method GET

# 3. Get single product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/$productId" -Method GET

# 4. Update product
$updateBody = @{ name = "Updated Product" } | ConvertTo-Json
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/$productId" -Method PUT -ContentType "application/json" -Body $updateBody

# 5. Soft delete product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/$productId" -Method DELETE

# 6. List trashed products
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/trashed" -Method GET

# 7. Restore product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/$productId/restore" -Method POST

# 8. Force delete product (permanent)
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/$productId/force" -Method DELETE
```

## 📚 Additional Resources

- [Main README](./README.md) - Setup and installation
- [Migrations Guide](./MIGRATIONS.md) - Database management
- [Development Guide](./DEVELOPMENT_GUIDE.md) - Create your own APIs

---

**Questions?** Open an issue on GitHub or check the Laravel documentation.
