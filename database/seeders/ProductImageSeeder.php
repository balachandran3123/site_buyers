<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductImage;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        ProductImage::insert([
            [
                'product_id' => 1,
                'image_url' => 'products/iphone-14-front.jpg',
                'is_primary' => 1,
            ],
            [
                'product_id' => 1,
                'image_url' => 'products/iphone-14-back.jpg',
                'is_primary' => 0,
            ],
            [
                'product_id' => 2,
                'image_url' => 'products/samsung-s23-front.jpg',
                'is_primary' => 1,
            ],
            [
                'product_id' => 2,
                'image_url' => 'products/samsung-s23-back.jpg',
                'is_primary' => 0,
            ],
            [
                'product_id' => 3,
                'image_url' => 'products/dell-laptop.jpg',
                'is_primary' => 1,
            ],
        ]);
    }
}
