<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Work', 'Personal', 'Urgent', 'Low Priority', 'Home', 'Fitness', 'Shopping', 'Travel'];
        foreach ($categories as $categoryName) {
            Category::create(['name' => $categoryName]);
        }
    }
}
