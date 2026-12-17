<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Category::create([
        //     'name'=> 'E-Clothes'
        // ]);
        // Category::create([
        //     'name'=> 'Shirts'
        // ]);
        // Category::create([
        //     'name'=> 'Accessories'
        // ]);

        Category::updateOrCreate(
            ['name' => 'E-Clothes'],
            ['name' => 'E-Clothes']
        );

        Category::updateOrCreate(
            ['name' => 'Shirts'],
            ['name' => 'Shirts']
        );
        Category::updateOrCreate(
            ['name' => 'Accessories'],
            ['name' => 'Accessories']
        );
    }
}
