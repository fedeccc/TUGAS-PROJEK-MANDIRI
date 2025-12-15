<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Gaming ASUS ROG',
                'brand' => 'ASUS',
                'price' => 15000000,
                'stock' => 10,
            ],
            [
                'name' => 'Smartphone Samsung Galaxy S23',
                'brand' => 'Samsung',
                'price' => 12000000,
                'stock' => 25,
            ],
            [
                'name' => 'Headphone Sony WH-1000XM4',
                'brand' => 'Sony',
                'price' => 4500000,
                'stock' => 15,
            ],
            [
                'name' => 'Mouse Logitech MX Master 3',
                'brand' => 'Logitech',
                'price' => 1200000,
                'stock' => 30,
            ],
            [
                'name' => 'Keyboard Mechanical RGB',
                'brand' => 'Razer',
                'price' => 2500000,
                'stock' => 20,
            ],
            [
                'name' => 'Monitor 27" 4K UHD',
                'brand' => 'LG',
                'price' => 5500000,
                'stock' => 12,
            ],
            [
                'name' => 'SSD NVMe 1TB',
                'brand' => 'Samsung',
                'price' => 1800000,
                'stock' => 40,
            ],
            [
                'name' => 'Router WiFi 6',
                'brand' => 'TP-Link',
                'price' => 800000,
                'stock' => 35,
            ],
            [
                'name' => 'Webcam 4K',
                'brand' => 'Logitech',
                'price' => 750000,
                'stock' => 28,
            ],
            [
                'name' => 'Power Bank 20000mAh',
                'brand' => 'Xiaomi',
                'price' => 350000,
                'stock' => 50,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Additional random products using factory
        Product::factory()->count(40)->create();
    }
}
