<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            []
        ];
        foreach ($products as [$cat, $name, $desc, $price, $stock, $image]){
            Product::create([
                'category_id' => Category::where('name', $cat)->first()->id,
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'stock' => $stock,
                'image' => $image
            ]);
        }
    }
}
