<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Classic Rose Bouquet',
                'price' => 29.90,
                'description' => 'Timeless red roses — perfect for romantic moments.',
                'care_info' => 'Change water daily, cut stems diagonally, remove leaves below the waterline, avoid direct sun.',
                'image_path' => 'images/products/roses.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Spring Tulip Mix',
                'price' => 19.90,
                'description' => 'A colorful mix of fresh tulips to brighten the day.',
                'care_info' => 'Keep cool, use little water, cut stems straight. Tulips keep growing—leave space in the vase.',
                'image_path' => 'images/products/tulips.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Sunflower Bundle',
                'price' => 24.90,
                'description' => 'Bright sunflowers — a piece of summer at home.',
                'care_info' => 'Use plenty of clean water, re-trim stems, keep the vase clean, remove leaves below waterline.',
                'image_path' => 'images/products/sunflowers.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Elegant Orchid',
                'price' => 34.90,
                'description' => 'Elegant potted orchid — long-lasting and stylish.',
                'care_info' => 'Water about once per week, bright spot but no harsh direct sun, avoid standing water.',
                'image_path' => 'images/products/orchid.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Lily Dream',
                'price' => 27.90,
                'description' => 'Fragrant lilies for special occasions.',
                'care_info' => 'Remove pollen carefully, change water regularly, keep cool, remove leaves below waterline.',
                'image_path' => 'images/products/lilies.svg',
                'is_active' => true,
            ],
            [
                'name' => 'Boho Dried Flowers',
                'price' => 22.90,
                'description' => 'Boho dried flowers — sustainable and easy to care for.',
                'care_info' => 'Keep dry, avoid direct sunlight, dust gently. No water needed.',
                'image_path' => 'images/products/dried.svg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $data) {
            $slug = Str::slug($data['name']);

            Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'care_info' => $data['care_info'],
                    'price' => $data['price'],
                    'image_path' => $data['image_path'],
                    'is_active' => (bool) $data['is_active'],
                ]
            );
        }
    }
}
