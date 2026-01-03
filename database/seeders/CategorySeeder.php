<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Parent Categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => Str::slug('Electronics'),
            'parent_id' => null,
        ]);

        $fashion = Category::create([
            'name' => 'Fashion',
            'slug' => Str::slug('Fashion'),
            'parent_id' => null,
        ]);

        // Child Categories
        Category::insert([
            [
                'name' => 'Mobiles',
                'slug' => Str::slug('Mobiles'),
                'parent_id' => $electronics->id,
            ],
            [
                'name' => 'Laptops',
                'slug' => Str::slug('Laptops'),
                'parent_id' => $electronics->id,
            ],
            [
                'name' => 'Men Clothing',
                'slug' => Str::slug('Men Clothing'),
                'parent_id' => $fashion->id,
            ],
            [
                'name' => 'Women Clothing',
                'slug' => Str::slug('Women Clothing'),
                'parent_id' => $fashion->id,
            ],
        ]);
    }
}
