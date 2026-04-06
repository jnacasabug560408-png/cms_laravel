<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Health & Wellness', 'slug' => 'health-wellness'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Business', 'slug' => 'business'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
            ['name' => 'Travel', 'slug' => 'travel'],
            ['name' => 'Food & Recipes', 'slug' => 'food-recipes'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Personal Finance', 'slug' => 'finance'],
            ['name' => 'Art & Design', 'slug' => 'art-design'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}