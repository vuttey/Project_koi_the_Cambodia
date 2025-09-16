<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['category_name' => 'Drink'],
            ['category_name' => 'Snack'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}