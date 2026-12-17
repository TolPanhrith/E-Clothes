<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Create relationships
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
