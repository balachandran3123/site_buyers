<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Product::insert([
            [
                'category_id' => 1,
                'name' => 'iPhone 14 Pro',
                'slug' => Str::slug('iPhone 14 Pro'),
                'description' => 'Apple iPhone 14 Pro with A16 Bionic chip.',
                'price' => 120000,
                'sale_price' => 115000,
                'sku' => 'IP14PRO001',
                'status' => 1,
            ],
            [
                'category_id' => 1,
                'name' => 'Samsung Galaxy S23',
                'slug' => Str::slug('Samsung Galaxy S23'),
                'description' => 'Samsung flagship smartphone with AMOLED display.',
                'price' => 90000,
                'sale_price' => 85000,
                'sku' => 'SGS23001',
                'status' => 1,
            ],
            [
                'category_id' => 2,
                'name' => 'Dell Inspiron Laptop',
                'slug' => Str::slug('Dell Inspiron Laptop'),
                'description' => 'Powerful laptop for office and personal use.',
                'price' => 65000,
                'sale_price' => 62000,
                'sku' => 'DELLINSP01',
                'status' => 1,
            ],
            [
                'category_id' => 3,
                'name' => 'Men Casual Shirt',
                'slug' => Str::slug('Men Casual Shirt'),
                'description' => 'Cotton slim fit casual shirt.',
                'price' => 1499,
                'sale_price' => 1299,
                'sku' => 'MENSHIRT01',
                'status' => 1,
            ],
            [
                'category_id' => 4,
                'name' => 'Women Kurti',
                'slug' => Str::slug('Women Kurti'),
                'description' => 'Stylish cotton kurti for women.',
                'price' => 1999,
                'sale_price' => 1699,
                'sku' => 'WOMKURTI01',
                'status' => 1,
            ],
        ]);
}
}
