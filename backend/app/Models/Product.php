<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'category_id',
    ];

    protected $casts = [
        'price' => 'float',
    ];

    // a product belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
// One category can have many products.
