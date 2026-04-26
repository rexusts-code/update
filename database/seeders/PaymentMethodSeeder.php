<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            ['name' => 'Tunai / Cash', 'type' => 'cash', 'provider' => 'CASH'],
            ['name' => 'QRIS Seluruh Indonesia', 'type' => 'qris', 'provider' => 'QRIS'],
            ['name' => 'Gopay', 'type' => 'ewallet', 'provider' => 'GOPAY'],
            ['name' => 'OVO', 'type' => 'ewallet', 'provider' => 'OVO'],
            ['name' => 'Dana', 'type' => 'ewallet', 'provider' => 'DANA'],
            ['name' => 'Transfer Bank BCA', 'type' => 'bank', 'provider' => 'BCA', 'account_number' => '1234567890', 'account_name' => 'TOKO KITA'],
            ['name' => 'Transfer Bank Mandiri', 'type' => 'bank', 'provider' => 'MANDIRI', 'account_number' => '0987654321', 'account_name' => 'TOKO KITA'],
        ];

        foreach ($methods as $method) {
            \App\Models\PaymentMethod::updateOrCreate(['name' => $method['name']], $method);
        }
    }
}
