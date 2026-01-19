<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\ProductRepositoryInterface;
use App\Repositories\ProductRepository;

/**
 * Repository Service Provider
 * 
 * Purpose: Bind repository interfaces to concrete implementations
 * This enables Dependency Injection throughout the application
 * Follows Dependency Inversion Principle (SOLID)
 * 
 * How it works:
 * 1. Register bindings in the service container
 * 2. When a class requests ProductRepositoryInterface, Laravel injects ProductRepository
 * 3. Makes it easy to swap implementations (e.g., for testing or different data sources)
 */
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services
     * 
     * Input: None
     * Output: void
     * 
     * Logic:
     * Bind interfaces to concrete implementations
     * Using singleton ensures same instance is used throughout request lifecycle
     */
    public function register(): void
    {
        // Bind ProductRepositoryInterface to ProductRepository
        // When any class type-hints ProductRepositoryInterface,
        // Laravel will automatically inject an instance of ProductRepository
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        // Add more repository bindings here as your application grows
        // $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        // $this->app->bind(OrderRepositoryInterface::class, OrderRepository::class);
    }

    /**
     * Bootstrap services
     * 
     * Input: None
     * Output: void
     * 
     * Logic: Run any bootstrapping code after all services are registered
     */
    public function bootstrap(): void
    {
        // Bootstrap code can go here
    }
}
