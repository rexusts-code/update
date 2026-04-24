<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Item;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClothingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure Master Data exists
        $warehouse = Warehouse::firstOrCreate(['name' => 'Gudang Pusat'], ['address' => 'Jakarta']);
        $unit = Unit::firstOrCreate(['name' => 'Pcs'], ['short_name' => 'Pcs']);
        
        $brands = ['Cottonology', 'Roughneck', 'Erigo', 'Uniqlo', 'H&M', 'Zara', 'Pull&Bear'];
        foreach ($brands as $brandName) {
            Brand::firstOrCreate(['name' => $brandName]);
        }
        $brandIds = Brand::pluck('id')->toArray();

        $categories = ['Kaos', 'Kemeja', 'Jaket', 'Celana', 'Hoodie', 'Polo'];
        $colors = ['Hitam', 'Putih', 'Biru Navy', 'Merah Maroon', 'Hijau Army', 'Abu-abu', 'Cokelat'];
        $sizes = ['S', 'M', 'L', 'XL', 'XXL'];

        // 2. Generate 100 items
        for ($i = 1; $i <= 100; $i++) {
            $category = $categories[array_rand($categories)];
            $color = $colors[array_rand($colors)];
            $size = $sizes[array_rand($sizes)];
            $brand = $brands[array_rand($brands)];
            
            $name = "{$category} {$brand} Premium {$color} [Size {$size}]";
            $sku = strtoupper(substr($category, 0, 2)) . "-" . Str::random(6) . "-" . $size;

            Item::create([
                'name' => $name,
                'sku' => $sku,
                'category' => $category,
                'price' => rand(75, 450) * 1000,
                'stock' => rand(10, 200),
                'description' => "Koleksi pakaian premium dari {$brand}. Bahan berkualitas tinggi, nyaman dipakai untuk sehari-hari. Warna {$color} yang elegan.",
                'warehouse_id' => $warehouse->id,
                'brand_id' => $brandIds[array_rand($brandIds)],
                'unit_id' => $unit->id,
                'min_stock' => rand(5, 15),
            ]);
        }
    }
}
