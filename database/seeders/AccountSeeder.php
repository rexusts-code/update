<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            // ASSETS (1xxx)
            ['code' => '1-1000', 'name' => 'Kas Utama', 'category' => 'Asset'],
            ['code' => '1-1100', 'name' => 'Bank BCA', 'category' => 'Asset'],
            ['code' => '1-1200', 'name' => 'Piutang Usaha', 'category' => 'Asset'],
            ['code' => '1-1300', 'name' => 'Persediaan Barang', 'category' => 'Asset'],
            ['code' => '1-2000', 'name' => 'Aset Tetap', 'category' => 'Asset'],

            // LIABILITIES (2xxx)
            ['code' => '2-1000', 'name' => 'Hutang Usaha', 'category' => 'Liability'],
            ['code' => '2-1100', 'name' => 'Hutang Bank', 'category' => 'Liability'],

            // EQUITY (3xxx)
            ['code' => '3-1000', 'name' => 'Modal Pemilik', 'category' => 'Equity'],
            ['code' => '3-2000', 'name' => 'Laba Ditahan', 'category' => 'Equity'],

            // REVENUE (4xxx)
            ['code' => '4-1000', 'name' => 'Pendapatan Penjualan', 'category' => 'Revenue'],
            ['code' => '4-2000', 'name' => 'Pendapatan Lain-lain', 'category' => 'Revenue'],

            // EXPENSES (5xxx)
            ['code' => '5-1000', 'name' => 'Harga Pokok Penjualan (HPP)', 'category' => 'Expense'],
            ['code' => '5-2000', 'name' => 'Biaya Gaji', 'category' => 'Expense'],
            ['code' => '5-3000', 'name' => 'Biaya Sewa', 'category' => 'Expense'],
            ['code' => '5-4000', 'name' => 'Biaya Operasional', 'category' => 'Expense'],
            ['code' => '5-5000', 'name' => 'Biaya Lain-lain', 'category' => 'Expense'],
        ];

        foreach ($accounts as $account) {
            \App\Models\Account::updateOrCreate(['code' => $account['code']], $account);
        }
    }
}
