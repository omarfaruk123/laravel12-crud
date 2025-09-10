<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop',
                'description' => 'High-performance gaming laptop',
                'price' => 1200.00,
                'stock' => 50,
                'category' => 'Electronics',
                'status' => 'active',
            ],
            [
                'name' => 'Smartphone',
                'description' => 'Latest Android smartphone',
                'price' => 800.00,
                'stock' => 100,
                'category' => 'Electronics',
                'status' => 'active',
            ],
            [
                'name' => 'Coffee Mug',
                'description' => 'Ceramic coffee mug',
                'price' => 15.99,
                'stock' => 200,
                'category' => 'Home',
                'status' => 'active',
            ],
            [
                'name' => 'Office Chair',
                'description' => 'Ergonomic office chair',
                'price' => 250.00,
                'stock' => 25,
                'category' => 'Furniture',
                'status' => 'active',
            ],
            [
                'name' => 'Running Shoes',
                'description' => 'Athletic running shoes',
                'price' => 120.00,
                'stock' => 75,
                'category' => 'Sports',
                'status' => 'active',
            ],
            [
                'name' => 'Wireless Headphones',
                'description' => 'Noise-canceling wireless headphones',
                'price' => 200.00,
                'stock' => 5,
                'category' => 'Electronics',
                'status' => 'active',
            ],
            [
                'name' => 'Desk Lamp',
                'description' => 'LED desk lamp with adjustable brightness',
                'price' => 45.00,
                'stock' => 30,
                'category' => 'Home',
                'status' => 'inactive',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
