<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // Create kasir user
        User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
            'role' => 'kasir'
        ]);
    
        // Create categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic products'],
            ['name' => 'Clothing', 'description' => 'Fashion items'],
            ['name' => 'Food', 'description' => 'Food and beverages'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create products
        $products = [
            ['name' => 'Smartphone', 'price' => 5000000, 'stock' => 10, 'category_id' => 1],
            ['name' => 'Laptop', 'price' => 10000000, 'stock' => 5, 'category_id' => 1],
            ['name' => 'T-Shirt', 'price' => 150000, 'stock' => 50, 'category_id' => 2],
            ['name' => 'Jeans', 'price' => 300000, 'stock' => 30, 'category_id' => 2],
            ['name' => 'Coffee', 'price' => 25000, 'stock' => 100, 'category_id' => 3],
            ['name' => 'Snack', 'price' => 10000, 'stock' => 200, 'category_id' => 3],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
