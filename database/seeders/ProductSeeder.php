<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15',
                'price' => 999,
                'category' => 'Electronics',
                'discription' => 'Latest Apple smartphone.',
                'image' => 'https://picsum.photos/seed/iphone/400/300',
            ],
            [
                'name' => 'Red Magic 9 Pro',
                'price' => 1300,
                'category' => 'Electronics',
                'discription' => 'Powerful gaming smartphone.',
                'image' => 'https://picsum.photos/seed/redmagic/400/300',
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'price' => 899,
                'category' => 'Electronics',
                'discription' => 'Premium Samsung smartphone.',
                'image' => 'https://picsum.photos/seed/samsung/400/300',
            ],
            [
                'name' => 'MacBook Air M3',
                'price' => 1299,
                'category' => 'Electronics',
                'discription' => 'Lightweight Apple laptop.',
                'image' => 'https://picsum.photos/seed/macbook/400/300',
            ],
            [
                'name' => 'T-Shirt',
                'price' => 20,
                'category' => 'Clothing',
                'discription' => 'Comfortable cotton t-shirt.',
                'image' => 'https://picsum.photos/seed/shirt/400/300',
            ],
            [
                'name' => 'Nike Air Max',
                'price' => 120,
                'category' => 'Shoes',
                'discription' => 'Comfortable everyday running shoes.',
                'image' => 'https://picsum.photos/seed/nike/400/300',
            ],
            [
                'name' => 'Leather Backpack',
                'price' => 75,
                'category' => 'Accessories',
                'discription' => 'Stylish backpack for everyday use.',
                'image' => 'https://picsum.photos/seed/bag/400/300',
            ],
            [
                'name' => 'Laravel Book',
                'price' => 35,
                'category' => 'Books',
                'discription' => 'A beginner guide to Laravel.',
                'image' => 'https://picsum.photos/seed/laravel/400/300',
            ],
            [
                'name' => 'Wireless Headphones',
                'price' => 89,
                'category' => 'Electronics',
                'discription' => 'Wireless headphones with clear sound.',
                'image' => 'https://picsum.photos/seed/headphones/400/300',
            ],
            [
                'name' => 'Smart Watch',
                'price' => 150,
                'category' => 'Electronics',
                'discription' => 'Smart watch with fitness tracking.',
                'image' => 'https://picsum.photos/seed/watch/400/300',
            ],
            [
                'name' => 'Office Chair',
                'price' => 180,
                'category' => 'Furniture',
                'discription' => 'Comfortable ergonomic office chair.',
                'image' => 'https://picsum.photos/seed/chair/400/300',
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 65,
                'category' => 'Accessories',
                'discription' => 'Mechanical keyboard for programming and gaming.',
                'image' => 'https://picsum.photos/seed/keyboard/400/300',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}