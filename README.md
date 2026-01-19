# Laravel CRUD API - Product Management

A production-ready RESTful API built with Laravel 12, following SOLID principles and clean architecture patterns.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Running the Application](#running-the-application)
- [Testing the API](#testing-the-api)
- [Additional Documentation](#additional-documentation)

## ✨ Features

- **Complete CRUD Operations** - Create, Read, Update, Delete products
- **Soft Deletes** - Products are archived, not permanently deleted
- **Restore Functionality** - Recover soft-deleted products
- **Search & Filter** - Search products by name/description
- **Sorting** - Sort by name, created_at, updated_at
- **Pagination** - Efficient data loading with customizable page size
- **Clean Architecture** - Repository pattern, Service layer, SOLID principles
- **Comprehensive Documentation** - Every function commented with Input/Output/Logic
- **Error Handling** - Consistent error responses
- **API Resources** - Standardized JSON responses
- **Request Validation** - Form Request classes with custom messages

## 🛠️ Tech Stack

- **Framework:** Laravel 12
- **Language:** PHP 8.2
- **Database:** SQLite (easily switchable to MySQL/PostgreSQL)
- **Authentication:** Laravel Sanctum (ready to enable)
- **Testing:** Pest PHP
- **Build Tool:** Vite
- **Package Manager:** Composer & npm

## 📁 Project Structure

```
app/
├── Contracts/              # Interfaces (Dependency Inversion)
│   └── ProductRepositoryInterface.php
├── Repositories/           # Data Access Layer
│   └── ProductRepository.php
├── Services/               # Business Logic Layer
│   └── ProductService.php
├── Http/
│   ├── Controllers/Api/    # HTTP Request Handlers
│   │   └── ProductController.php
│   ├── Requests/           # Form Validation
│   │   ├── StoreProductRequest.php
│   │   └── UpdateProductRequest.php
│   └── Resources/          # API Response Transformers
│       ├── ProductResource.php
│       └── ProductCollection.php
├── Models/                 # Eloquent Models
│   └── Product.php
├── Helpers/                # Utility Classes
│   └── ApiResponse.php
└── Providers/              # Service Providers
    └── RepositoryServiceProvider.php

database/
└── migrations/             # Database Schema
    └── xxxx_create_products_table.php

routes/
└── api.php                 # API Route Definitions
```

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x
- **npm** or **yarn**
- **Git**

### Check Your Versions

```powershell
# Windows PowerShell
php -v
composer -V
node -v
npm -v
```

```bash
# Linux/Mac
php -v
composer -V
node -v
npm -v
```

## 🚀 Installation

### Step 1: Clone the Repository

```powershell
# If you haven't cloned yet
git clone <your-repo-url>
cd test-crud
```

### Step 2: Install PHP Dependencies

```powershell
composer install
```

This will install all Laravel packages and dependencies.

### Step 3: Install Node Dependencies

```powershell
npm install
```

This will install Vite and other frontend build tools.

### Step 4: Environment Setup

```powershell
# Copy the example environment file
Copy-Item .env.example .env

# Generate application key
php artisan key:generate
```

### Step 5: Database Setup

The project is configured to use SQLite by default. The database file should already exist at `database/database.sqlite`.

If not, create it:

```powershell
# Windows PowerShell
New-Item database/database.sqlite -ItemType File
```

```bash
# Linux/Mac
touch database/database.sqlite
```

### Step 6: Run Migrations

```powershell
php artisan migrate
```

This will create all necessary database tables. See [MIGRATIONS.md](./MIGRATIONS.md) for detailed migration guide.

### Step 7: Seed Database (Optional)

To populate with sample data:

```powershell
php artisan db:seed
```

## 🎯 Running the Application

### Development Mode

The easiest way to run all services together:

```powershell
composer dev
```

This command runs:
- Laravel development server (http://127.0.0.1:8000)
- Queue worker
- Vite development server

### Manual Start (Alternative)

If you prefer to run services separately:

```powershell
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Build frontend assets
npm run dev
```

The API will be available at: **http://127.0.0.1:8000/api**

### Production Mode

```powershell
# Build assets for production
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start with optimizations
php artisan serve
```

## 🧪 Testing the API

### Using cURL (PowerShell)

```powershell
# List all products
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products" -Method GET

# Create a product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products" `
  -Method POST `
  -ContentType "application/json" `
  -Body '{"name":"Laptop","description":"Gaming laptop"}'

# Get single product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" -Method GET

# Update product
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" `
  -Method PUT `
  -ContentType "application/json" `
  -Body '{"name":"Updated Laptop"}'

# Delete product (soft delete)
Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/products/1" -Method DELETE
```

### Using Postman

1. Import the API collection (if provided) or create requests manually
2. Set base URL: `http://127.0.0.1:8000/api`
3. Add header: `Accept: application/json`
4. Test all endpoints

See [API_DOCUMENTATION.md](./API_DOCUMENTATION.md) for complete API reference.

## 📖 Additional Documentation

- **[MIGRATIONS.md](./MIGRATIONS.md)** - Database migration guide
- **[API_DOCUMENTATION.md](./API_DOCUMENTATION.md)** - Complete API reference with examples
- **[DEVELOPMENT_GUIDE.md](./DEVELOPMENT_GUIDE.md)** - How to create your own CRUD APIs

## 🔧 Configuration

### Database Configuration

Edit `.env` to change database settings:

```env
DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite

# For MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=your_database
# DB_USERNAME=root
# DB_PASSWORD=
```

### Enable Authentication (Optional)

Uncomment the auth middleware in `routes/api.php`:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class);
    // ... other routes
});
```

Generate a test token:

```powershell
php artisan tinker
```

```php
$user = User::factory()->create();
$token = $user->createToken('api-token')->plainTextToken;
echo $token;
```

## 🐛 Troubleshooting

### Port Already in Use

```powershell
# Use a different port
php artisan serve --port=8001
```

### Database Connection Error

```powershell
# Check if database file exists
Test-Path database/database.sqlite

# Recreate if needed
php artisan migrate:fresh
```

### Clear Cache

```powershell
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📝 License

This project is open-sourced under the MIT license.

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📧 Support

For issues and questions, please open an issue on GitHub.

---

**Happy Coding! 🚀**
