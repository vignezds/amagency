<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Grocery', 'sort_order' => 1],
            ['category_name' => 'Snacks & Beverages', 'sort_order' => 2],
            ['category_name' => 'Personal Care', 'sort_order' => 3],
            ['category_name' => 'Household', 'sort_order' => 4],
            ['category_name' => 'Baby Care', 'sort_order' => 5],
            ['category_name' => 'Stationery', 'sort_order' => 6],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['category_name' => $category['category_name']],
                [
                    'slug' => Str::slug($category['category_name']),
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
