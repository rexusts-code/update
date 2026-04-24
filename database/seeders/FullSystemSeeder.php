<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Models\Invoice;
use App\Models\Debt;
use App\Models\StockOpname;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class FullSystemSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Users
        User::updateOrCreate(['email' => 'admin@admin.com'], [
            'name' => 'Main Admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        User::updateOrCreate(['email' => 'manager@inventory.com'], [
            'name' => 'Manager Toko',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);
        User::updateOrCreate(['email' => 'cashier@inventory.com'], [
            'name' => 'Kasir Utama',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'email_verified_at' => now(),
        ]);

        // 2. Master Data
        $warehouses = [];
        $locs = ['Jakarta', 'Bandung', 'Surabaya', 'Medan'];
        foreach($locs as $loc) {
            $warehouses[] = Warehouse::create([
                'name' => "Gudang {$loc}",
                'address' => $faker->address,
                'contact_person' => $faker->name,
            ]);
        }

        $units = [];
        $unitData = [['name' => 'Pcs', 'short' => 'pcs'], ['name' => 'Lusin', 'short' => 'lsn'], ['name' => 'Box', 'short' => 'box']];
        foreach($unitData as $u) {
            $units[] = Unit::create(['name' => $u['name'], 'short_name' => $u['short']]);
        }

        $brands = [];
        $brandNames = ['Cottonology', 'Roughneck', 'Erigo', 'Uniqlo', 'H&M', 'Zara', 'Eiger', 'Consina'];
        foreach($brandNames as $b) {
            $brands[] = Brand::create(['name' => $b]);
        }

        // 3. Partners
        $suppliers = [];
        for($i=0; $i<10; $i++) {
            $suppliers[] = Supplier::create([
                'name' => $faker->company,
                'email' => $faker->companyEmail,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
            ]);
        }

        $customers = [];
        for($i=0; $i<20; $i++) {
            $customers[] = Customer::create([
                'name' => $faker->name,
                'email' => $faker->email,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
            ]);
        }

        // 4. Items (100 items)
        $items = [];
        $categories = ['Kaos', 'Kemeja', 'Jaket', 'Celana', 'Hoodie', 'Polo', 'Topi', 'Tas'];
        for ($i = 0; $i < 100; $i++) {
            $cat = $categories[array_rand($categories)];
            $items[] = Item::create([
                'name' => $cat . " " . $brands[array_rand($brands)]->name . " " . $faker->word,
                'sku' => strtoupper(Str::random(10)),
                'category' => $cat,
                'price' => rand(50, 500) * 1000,
                'stock' => rand(20, 300),
                'description' => $faker->sentence,
                'warehouse_id' => $warehouses[array_rand($warehouses)]->id,
                'brand_id' => $brands[array_rand($brands)]->id,
                'unit_id' => $units[array_rand($units)]->id,
                'min_stock' => rand(5, 20),
            ]);
        }

        // 5. Transactions (History)
        // Add some Income (Sales)
        for($i=0; $i<50; $i++) {
            $item = $items[array_rand($items)];
            $qty = rand(1, 10);
            Transaction::create([
                'item_id' => $item->id,
                'type' => 'income',
                'quantity' => $qty,
                'total_price' => $item->price * $qty,
                'transaction_date' => $faker->dateTimeBetween('-6 months', 'now'),
                'note' => 'Penjualan Retail',
            ]);
        }

        // Add some Expenses (Purchase)
        for($i=0; $i<30; $i++) {
            $item = $items[array_rand($items)];
            $qty = rand(10, 50);
            Transaction::create([
                'item_id' => $item->id,
                'type' => 'expense',
                'quantity' => $qty,
                'total_price' => ($item->price * 0.7) * $qty,
                'transaction_date' => $faker->dateTimeBetween('-6 months', 'now'),
                'note' => 'Pembelian Stok Baru',
            ]);
        }

        // 6. Purchase Orders
        for($i=0; $i<10; $i++) {
            $item = $items[array_rand($items)];
            PurchaseOrder::create([
                'supplier_id' => $suppliers[array_rand($suppliers)]->id,
                'item_id' => $item->id,
                'po_number' => 'PO-' . date('Ymd') . '-' . Str::random(4),
                'quantity' => rand(50, 100),
                'total_amount' => $item->price * 0.6 * 50,
                'status' => ['pending', 'received', 'cancelled'][rand(0,2)],
                'order_date' => now(),
            ]);
        }

        // 7. Invoices (History)
        for($i=0; $i<15; $i++) {
            $total = rand(100, 2000) * 1000;
            Invoice::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . Str::random(4),
                'type' => 'sales',
                'subtotal' => $total,
                'tax' => $total * 0.1,
                'total' => $total * 1.1,
                'payment_status' => ['unpaid', 'paid'][rand(0,1)],
            ]);
        }

        // 8. Debts (Hutang & Piutang)
        for($i=0; $i<10; $i++) {
            Debt::create([
                'type' => ['payable', 'receivable'][rand(0,1)],
                'subject_name' => $faker->name,
                'amount' => rand(500, 5000) * 1000,
                'paid_amount' => 0,
                'due_date' => now()->addDays(30),
                'status' => 'unpaid',
                'note' => 'Pinjaman modal usaha',
            ]);
        }

        // 9. Stock Opnames
        for($i=0; $i<10; $i++) {
            $item = $items[array_rand($items)];
            $phys = $item->stock + rand(-5, 5);
            StockOpname::create([
                'item_id' => $item->id,
                'system_qty' => $item->stock,
                'physical_qty' => $phys,
                'variance' => $phys - $item->stock,
                'note' => 'Pengecekan rutin bulanan',
                'opname_date' => now(),
            ]);
        }
    }
}
