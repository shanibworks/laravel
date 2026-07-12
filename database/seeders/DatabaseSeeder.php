<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'phone' => '1111111111',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        // Regular user
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'phone' => '2222222222',
                'role' => User::ROLE_USER,
                'is_active' => true,
            ]
        );

        // Categories
        $electronics = Category::updateOrCreate(
            ['slug' => 'electronics'],
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $clothing = Category::updateOrCreate(
            ['slug' => 'clothing'],
            [
                'name' => 'Clothing',
                'description' => 'Apparel and fashion',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $phones = Category::updateOrCreate(
            ['slug' => 'phones'],
            [
                'name' => 'Phones',
                'description' => 'Mobile phones and accessories',
                'parent_id' => $electronics->id,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        // Products
        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'Latest Apple iPhone with A17 Pro chip',
                'short_description' => 'Premium smartphone',
                'price' => 999.00,
                'compare_price' => 1099.00,
                'sku' => 'IPH15PRO',
                'stock_quantity' => 50,
                'category_id' => $phones->id,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'Flagship Android smartphone',
                'short_description' => 'Powerful Android phone',
                'price' => 899.00,
                'compare_price' => 999.00,
                'sku' => 'SGS24',
                'stock_quantity' => 40,
                'category_id' => $phones->id,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'Noise-cancelling wireless headphones',
                'short_description' => 'Premium audio experience',
                'price' => 199.00,
                'compare_price' => 249.00,
                'sku' => 'WH001',
                'stock_quantity' => 100,
                'category_id' => $electronics->id,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Cotton T-Shirt',
                'slug' => 'cotton-t-shirt',
                'description' => 'Comfortable 100% cotton t-shirt',
                'short_description' => 'Everyday essential',
                'price' => 29.99,
                'compare_price' => 39.99,
                'sku' => 'CTS001',
                'stock_quantity' => 200,
                'category_id' => $clothing->id,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => 'Denim Jeans',
                'slug' => 'denim-jeans',
                'description' => 'Classic fit denim jeans',
                'short_description' => 'Timeless style',
                'price' => 59.99,
                'compare_price' => 79.99,
                'sku' => 'DJ001',
                'stock_quantity' => 150,
                'category_id' => $clothing->id,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(
                ['slug' => $productData['slug']],
                $productData
            );
        }

        // Address for demo user
        Address::updateOrCreate(
            [
                'user_id' => $user->id,
                'label' => 'Home',
            ],
            [
                'full_name' => 'Demo User',
                'phone' => '2222222222',
                'address_line1' => '123 Main Street',
                'address_line2' => 'Apt 4B',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10001',
                'country' => 'US',
                'is_default' => true,
            ]
        );

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Admin: admin@example.com / password123');
        $this->command->info('User:  user@example.com / password123');
    }
}
