<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\Product::factory(10)->create();

         \App\Models\Product::factory(5)->create([
            'product_name' => 'Gastroprazol',
            'brand' => 'prazol',
            'price' => 500,
            'stock' => 80,
            'status' => 'activo',
            'image' => 'http://test.com:8000/images-products/gastroprazol.png'
         ]);
         \App\Models\Product::factory(5)->create([
            'product_name' => 'Amoxi-tabs',
            'brand' => 'Amoxi',
            'price' => 300,
            'stock' => 50,
            'status' => 'activo',
            'image' => 'http://test.com:8000/images-products/amoxi-tabs.jpeg'
         ]);
         \App\Models\Product::factory(5)->create([
            'product_name' => 'Collar',
            'brand' => 'collarin bin',
            'price' => 100,
            'stock' => 30,
            'status' => 'activo',
            'image' => 'http://test.com:8000/images-products/collar.jpg'
         ]);
         \App\Models\Product::factory(5)->create([
            'product_name' => 'Balsamo Blanco',
            'brand' => 'Balsamius',
            'price' => 800,
            'stock' => 10,
            'status' => 'activo',
            'image' => 'http://test.com:8000/images-products/balsamo-blanco.jpg'
         ]);
    }
}
