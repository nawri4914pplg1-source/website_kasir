<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $foods = \App\Models\Category::where('name', 'Makanan')->first();
        $drinks = \App\Models\Category::where('name', 'Minuman')->first();

        \App\Models\Product::create([
            'code' => 'PRD001',
            'name' => 'Nasi Goreng Spesial',
            'slug' => 'nasi-goreng-spesial',
            'category_id' => $foods->id,
            'price' => 25000,
            'stock' => 50,
            'min_stock' => 10,
        ]);

        \App\Models\Product::create([
            'code' => 'PRD002',
            'name' => 'Ayam Bakar Madu',
            'slug' => 'ayam-bakar-madu',
            'category_id' => $foods->id,
            'price' => 35000,
            'stock' => 30,
            'min_stock' => 5,
        ]);

        \App\Models\Product::create([
            'code' => 'PRD003',
            'name' => 'Es Teh Manis',
            'slug' => 'es-teh-manis',
            'category_id' => $drinks->id,
            'price' => 5000,
            'stock' => 100,
            'min_stock' => 20,
        ]);

        \App\Models\Product::create([
            'code' => 'PRD004',
            'name' => 'Kopi Susu Gula Aren',
            'slug' => 'kopi-susu-gula-aren',
            'category_id' => $drinks->id,
            'price' => 18000,
            'stock' => 40,
            'min_stock' => 10,
        ]);
    }
}
