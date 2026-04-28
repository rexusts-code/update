<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Akun;
use Faker\Factory as Faker;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Akun::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $faker = Faker::create();
        $categories = ['Asset', 'Liability', 'Equity', 'Revenue', 'Expense'];

        for ($i = 1; $i <= 200; $i++) {
            Akun::create([
                'code' => 'ACC-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name' => $faker->company() . ' Account',
                'category' => $faker->randomElement($categories),
                'initial_balance' => $faker->randomFloat(2, 0, 100000),
            ]);
        }
    }
}
