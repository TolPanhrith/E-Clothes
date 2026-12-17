<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $eClothes = Category::where('name', 'E-Clothes')->first();
        $shirts = Category::where('name', 'Shirts')->first();
        $accessories = Category::where('name', 'Accessories')->first();

        // E-Clothes
        Product::updateOrCreate(
            ['title' => 'T-Shirt'],
            [
                'description' => 'A comfortable cotton T-shirt',
                'price' => 15.99,
                'image' => 'https://i.pinimg.com/736x/50/3d/ef/503defa2fb31ceb9bd9cc0b622b584a0.jpg',
                'category_id' => $eClothes->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Hoodie'],
            [
                'description' => 'A warm casual hoodie',
                'price' => 29.99,
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?q=80&w=800&auto=format&fit=crop',
                'category_id' => $eClothes->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Jeans'],
            [
                'description' => 'Classic blue jeans',
                'price' => 39.99,
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=800&auto=format&fit=crop',
                'category_id' => $eClothes->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Jacket'],
            [
                'description' => 'Stylish casual jacket',
                'price' => 49.99,
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?q=80&w=800&auto=format&fit=crop',
                'category_id' => $eClothes->id,
            ]
        );

        // Shirts
        Product::updateOrCreate(
            ['title' => 'Running Shoes'],
            [
                'description' => 'Lightweight running shoes',
                'price' => 59.99,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=800&auto=format&fit=crop',
                'category_id' => $shirts->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Sneakers'],
            [
                'description' => 'Comfortable everyday sneakers',
                'price' => 45.99,
                'image' => 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?q=80&w=800&auto=format&fit=crop',
                'category_id' => $shirts->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Sandals'],
            [
                'description' => 'Simple casual sandals',
                'price' => 19.99,
                'image' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?q=80&w=800&auto=format&fit=crop',
                'category_id' => $shirts->id,
            ]
        );

        // Accessories
        Product::updateOrCreate(
            ['title' => 'Cap'],
            [
                'description' => 'Classic cotton cap',
                'price' => 12.99,
                'image' => 'https://images.unsplash.com/photo-1521369909029-2afed882baee?q=80&w=800&auto=format&fit=crop',
                'category_id' => $accessories->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Backpack'],
            [
                'description' => 'Durable everyday backpack',
                'price' => 34.99,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=800&auto=format&fit=crop',
                'category_id' => $accessories->id,
            ]
        );

        Product::updateOrCreate(
            ['title' => 'Watch'],
            [
                'description' => 'Modern casual watch',
                'price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=800&auto=format&fit=crop',
                'category_id' => $accessories->id,
            ]
        );
    }
}
