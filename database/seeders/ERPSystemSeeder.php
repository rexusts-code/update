<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class ERPSystemSeeder extends Seeder
{
    public function run(): void
    {
        // Warehouse
        Warehouse::create(['name' => 'Gudang Utama', 'address' => 'Jakarta Pusat', 'contact_person' => 'Budi']);
        Warehouse::create(['name' => 'Cabang Bandung', 'address' => 'Bandung Kota', 'contact_person' => 'Ani']);

        // Brands
        Brand::create(['name' => 'Apple']);
        Brand::create(['name' => 'Samsung']);
        Brand::create(['name' => 'ASUS']);
        Brand::create(['name' => 'Logitech']);

        // Units
        Unit::create(['name' => 'Pcs', 'short_name' => 'pcs']);
        Unit::create(['name' => 'Unit', 'short_name' => 'unit']);
        Unit::create(['name' => 'Box', 'short_name' => 'box']);
        Unit::create(['name' => 'Kilogram', 'short_name' => 'kg']);
    }
}
