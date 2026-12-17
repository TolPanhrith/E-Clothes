<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    // start with a method to get all products with their categories
    public function index()
    {
        return Product::with('category')->get();
    }

    // then a method to get a single product with its category
    public function show(Product $product)
    {
        return $product->load('category');
    }
}
