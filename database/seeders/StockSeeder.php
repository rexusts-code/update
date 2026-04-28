<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Gudang;
use App\Models\Merek;
use App\Models\Satuan;
use App\Models\Pemasok;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\OpnameStok;
use App\Models\Transaksi;
use App\Models\MetodePembayaran;
use App\Models\PesananPembelian;
use App\Models\Faktur;
use App\Models\Hutang;
use App\Models\Jurnal;
use App\Models\EntriJurnal;
use App\Models\Akun;
use Faker\Factory as Faker;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        Schema::disableForeignKeyConstraints();
        Gudang::truncate();
        Merek::truncate();
        Satuan::truncate();
        Pemasok::truncate();
        Pelanggan::truncate();
        Barang::truncate();
        OpnameStok::truncate();
        Transaksi::truncate();
        PesananPembelian::truncate();
        Faktur::truncate();
        Hutang::truncate();
        Jurnal::truncate();
        EntriJurnal::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Warehouses
        $warehouses = [];
        for ($i = 1; $i <= 200; $i++) {
            $warehouses[] = Gudang::create([
                'name' => 'Gudang ' . $faker->city(),
                'address' => $faker->address(),
                'contact_person' => $faker->name(),
                'is_active' => true,
            ]);
        }

        // 2. Brands (500 Indonesian viral brands - Fashion, Footwear, Apparel grouped by category)
        $categoryBrands = [
            'Pakaian' => [
                'Erigo', 'Roughneck 1991', 'Thanksinsomnia', 'Bloods', 'Dreambirds', 'Eiger', '3Second', 
                'Greenlight', 'Wadezig', 'Maternal Disaster', 'Sch', 'Cosmic', 'Peter Says Denim', 
                'Sunday Sunday Co', 'Damn! I Love Indonesia', 'Bottlesmoker', 'Kawah Team', 'Legit Apparel',
                'Public Disorder', 'Moxie', 'Noise Clothing', 'Vandal', 'Savage', 'Unkl 347', 'Young & Rich',
                'Mischief', 'Barbaric', 'Heartbreaker', 'Vicious', 'Brutal', 'Straight Answer', 'Deadly Sins',
                'Purgatory', 'Kill The Lights', 'Saints', 'Reckless', 'Outcast', 'Liar', 'Fallen Angel',
                'Midnight', 'Blacklist', 'Outsider', 'Rebellion', 'Anarchist', 'Nomad', 'Wanderer',
                'Rogue', 'Maverick', 'Renegade', 'Wildcard', 'Aces', 'Royal Flush', 'Full House',
                'Zoya', 'Ria Miranda', 'Diana Rikasari', 'Jenahara', 'Zaskia Mecca', 
                'Rabbani', 'Elzatta', 'Safiya', 'Kami', 'Batik Chic', 'Hijab Co',
                'Mukena ID', 'Gamis Co', 'Koko Wear', 'Sarung Co', 'Peci ID',
                'Batik Keris', 'Batik Danar Hadi', 'Batik Semar', 'Batik Plentong', 
                'Batik Solo', 'Batik Jogja', 'Batik Pekalongan', 'Batik Cirebon',
                'Batik Madura', 'Batik Lasem', 'Tenun Co', 'Ulos Batak', 'Ikat Sumba'
            ],
            'Sepatu' => [
                'Patrobas', 'Ventela', 'Pijak Bumi', 'Brodo', 'Navaro', 'Portee', 'Geoff Max', 
                'Compass', 'Aerostreet', 'Ortuseight', 'Forte', 'By The Way', 'Nine West Indonesia',
                'Erigo Footwear', 'Housle', 'Pantofel', 'Marten', 'Forth', 'Tread', 'Grip',
                'Stride', 'Pace', 'Velocity', 'Dash', 'Sprint', 'Marathon', 'Track', 'Trail'
            ],
            'Sendal' => [
                'Swallow', 'Eiger Sandals', 'Flipper', 'Sandal Jepit Kekinian', 'Sapatu', 'Gojek Sandals',
                'Bali Sandals', 'Java Sandals', 'Sumatra Sandals', 'Papua Sandals', 'Lokal Sandals',
                'Pantai Sandals', 'Gunung Sandals', 'Kota Sandals', 'Desa Sandals', 'Pasar Sandals'
            ],
            'Celana' => [
                'Unkl 347 Denim', 'Savage Denim', 'Oldblue Co', 'Warp & Weft', 'Sage Denim', 
                'Indigo Skin', 'Blue Blood', 'Denim Head', 'Raw Denim Co', 'Selvedge ID',
                'Kansai Denim', 'Nusantara Denim', 'Garuda Denim', 'Rajawali Denim'
            ],
            'Jaket' => [
                'Airplane Jacket', 'Nomad Jacket', 'Wanderer Coat', 'Explorer Jacket', 'Voyager Jacket',
                'Pilot Jaket', 'Captain Coat', 'Commander Jacket', 'General Coat', 'Admiral Jacket',
                'Ranger Jacket', 'Scout Coat', 'Guardian Jacket', 'Sentinel Coat', 'Paladin Jacket'
            ],
            'Aksesoris' => [
                'Eiger', 'Consina', 'Arei', 'Bodypack', 'Polo', 'Cardinal', 'Tanabata', 
                'Loca Apparel', 'Tote Bag Co', 'Ransel ID', 'Sling Bag Indo', 'Backpacker',
                'Urban Carrier', 'City Hauler', 'Street Pouch', 'Campus Bag', 'Travel Mate',
                'Sportindo', 'Olahraga Co', 'Fitness ID', 'Gym Wear Indo', 'Active Gear',
                'Jersey Co', 'Running Man', 'Soccer ID', 'Basket Indo', 'Badminton Co'
            ]
        ];

        // Ensure total brands reach 500
        $totalBrands = 0;
        foreach ($categoryBrands as $cat => $brandNames) {
            $totalBrands += count($brandNames);
        }
        $cats = array_keys($categoryBrands);
        while ($totalBrands < 500) {
            foreach ($cats as $cat) {
                if ($totalBrands >= 500) break;
                $categoryBrands[$cat][] = 'Brand Lokal ' . ($totalBrands + 1);
                $totalBrands++;
            }
        }

        $brandModels = [];
        $brands = [];
        foreach ($categoryBrands as $cat => $brandNames) {
            foreach ($brandNames as $brandName) {
                $merek = Merek::firstOrCreate(['name' => $brandName]);
                $brandModels[$cat][] = $merek;
                $brands[] = $merek;
            }
        }

        // 3. Units
        $units = [];
        $unitNames = ['pcs', 'lusin', 'kodi', 'box', 'pack', 'set', 'pasang', 'roll', 'lembar', 'meter'];
        for ($i = 1; $i <= 200; $i++) {
            $name = $faker->randomElement($unitNames);
            $units[] = Satuan::create([
                'name' => ucfirst($name) . ' ' . $i,
                'short_name' => $name,
            ]);
        }

        // 4. Suppliers
        $suppliers = [];
        for ($i = 1; $i <= 200; $i++) {
            $suppliers[] = Pemasok::create([
                'name' => 'Supplier ' . $faker->company(),
                'email' => $faker->companyEmail(),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->address(),
            ]);
        }

        // 5. Customers
        $customers = [];
        for ($i = 1; $i <= 200; $i++) {
            $customers[] = Pelanggan::create([
                'name' => $faker->name(),
                'email' => $faker->email(),
                'phone' => $faker->phoneNumber(),
                'address' => $faker->address(),
            ]);
        }

        // 6. Items (Viral Clothes, Shoes, Sandals, Pants & Accessories in Indonesia)
        $items = [];
        $categories = [
            'Pakaian' => [
                'Kaos Polos Oversize', 'Kaos Distro', 'Kaos Sablon', 'Kaos Oblong', 'Kaos Raglan',
                'Hoodie Zipper Boxy', 'Hoodie Pullover', 'Hoodie Premium', 'Sweater Rajut', 'Crewneck',
                'Kemeja Flanel Vintage', 'Kemeja Polos', 'Kemeja Kotak-kotak', 'Kemeja Oxford',
                'Celana Cargo Pants', 'Celana Chino', 'Celana Jeans', 'Celana Slim Fit', 'Celana Kulot',
                'Jaket Coach Windbreaker', 'Jaket Varsity', 'Jaket Denim', 'Jaket Bomber', 'Jaket Parka',
                'Rompi Vest', 'Daster', 'Gamis', 'Koko', 'Sarung', 'Batik'
            ],
            'Sepatu' => [
                'Sneakers Canvas', 'Sneakers Leather', 'Sneakers Retro', 'Running Shoes', 'Training Shoes',
                'Slip On Casual', 'Boots Kulit', 'Boots Kanvas', 'Loafers Formal', 'Loafers Casual',
                'Sepatu Pantofel', 'Sepatu Kulit', 'Sepatu Kerja', 'Sepatu Sekolah', 'Sepatu Gunung',
                'Sepatu Safety', 'Sepatu Futsal', 'Sepatu Bola', 'Sepatu Basket', 'Sepatu Badminton'
            ],
            'Sendal' => [
                'Sendal Jepit', 'Sendal Swallow', 'Sendal Eiger', 'Sendal Gunung', 'Sendal Pantai',
                'Sendal Rumah', 'Sendal Santai', 'Sendal Kulit', 'Sendal Wanita', 'Sendal Pria',
                'Sendal Anak', 'Sendal Couple', 'Sendal Slip On', 'Sendal Slide', 'Sendal Sport'
            ],
            'Celana' => [
                'Celana Jeans Pria', 'Celana Jeans Wanita', 'Celana Chino Pria', 'Celana Chino Wanita',
                'Celana Cargo Pria', 'Celana Cargo Wanita', 'Celana Kulot', 'Celana Pallazo',
                'Celana Pendek', 'Celana Training', 'Celana Olahraga', 'Celana Yoga', 'Celana Lipit',
                'Celana Kargo', 'Celana Kerja', 'Celana Formal', 'Celana Santai', 'Celana Levis'
            ],
            'Jaket' => [
                'Jaket Jeans', 'Jaket Kulit', 'Jaket Hoodie', 'Jaket Varsity', 'Jaket Bomber',
                'Jaket Parka', 'Jaket Windbreaker', 'Jaket Denim', 'Jaket Coach', 'Jaket Alpha',
                'Jaket Harley', 'Jaket Motor', 'Jaket Trail', 'Jaket Trekking', 'Jaket Mountaineering'
            ],
            'Aksesoris' => [
                'Topi Baseball', 'Topi Bucket', 'Topi Snapback', 'Topi Beanie', 'Topi Cap',
                'Kacamata Hitam', 'Kacamata Baca', 'Kacamata Sport', 'Tas Ransel', 'Tas Selempang',
                'Tas Tote', 'Tas Pinggang', 'Sabuk Kulit', 'Sabuk Kanvas', 'Dompet Kulit',
                'Jam Tangan Sporty', 'Jam Tangan Casual', 'Jam Tangan Formal', 'Gelang', 'Kalung'
            ]
        ];
        
        $colors = ['Hitam', 'Putih', 'Navy', 'Maroon', 'Sage Green', 'Beige', 'Charcoal', 'Mocca', 'Olive', 'Lilac', 
                   'Coklat', 'Abu-abu', 'Krem', 'Biru Muda', 'Biru Tua', 'Merah', 'Kuning', 'Hijau', 'Orange', 'Ungu'];
        $sizes = ['S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'All Size', 'Free Size'];

        for ($i = 1; $i <= 500; $i++) {
            $category = $faker->randomElement(array_keys($categories));
            $productType = $faker->randomElement($categories[$category]);
            $color = $faker->randomElement($colors);
            $size = $faker->randomElement($sizes);
            
            // Pick a brand appropriate for the category
            $brandModel = $faker->randomElement($brandModels[$category]);
            $brandName = $brandModel->name;
            
            $itemName = "$productType $brandName " . ($faker->boolean(70) ? "$color " : "") . "(" . ($faker->boolean(80) ? "$size)" : "Original)");

            $items[] = Barang::create([
                'name' => $itemName,
                'sku' => 'SKU-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'category' => $category,
                'price' => $faker->randomFloat(2, 50000, 1000000),
                'cost_price' => $faker->randomFloat(2, 25000, 500000),
                'stock' => $faker->numberBetween(10, 1000),
                'description' => "Produk fashion viral asli Indonesia: $itemName. Kualitas terbaik dengan harga terjangkau.",
                'warehouse_id' => $faker->randomElement($warehouses)->id,
                'brand_id' => $brandModel->id,
                'unit_id' => $faker->randomElement($units)->id,
                'min_stock' => $faker->numberBetween(5, 100),
            ]);
        }

        // 7. StockOpnames
        for ($i = 1; $i <= 200; $i++) {
            $item = $faker->randomElement($items);
            $systemQty = $item->stock;
            $physicalQty = $faker->numberBetween(max(0, $systemQty - 50), $systemQty + 50);
            $variance = $physicalQty - $systemQty;

            OpnameStok::create([
                'item_id' => $item->id,
                'system_qty' => $systemQty,
                'physical_qty' => $physicalQty,
                'variance' => $variance,
                'note' => 'Opname stok ' . $item->name,
                'opname_date' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }

        // 8. Transactions
        for ($i = 1; $i <= 200; $i++) {
            $item = $faker->randomElement($items);
            $type = $faker->randomElement(['income', 'expense']);
            $quantity = $faker->numberBetween(1, 100);
            $price = $type === 'income' ? $item->price : $item->cost_price;
            $totalPrice = $price * $quantity;

            Transaksi::create([
                'reference' => 'TRX-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'item_id' => $item->id,
                'type' => $type,
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'discount' => $faker->randomFloat(2, 0, $totalPrice * 0.15),
                'payment_method' => $faker->randomElement(['Tunai', 'Non Tunai']),
                'amount_received' => $totalPrice + $faker->randomFloat(2, 0, 100000),
                'transaction_date' => $faker->dateTimeBetween('-1 month', 'now'),
                'note' => ($type === 'income' ? 'Penjualan ' : 'Pembelian ') . $item->name,
                'customer_id' => $type === 'income' ? $faker->randomElement($customers)->id : null,
                'supplier_id' => $type === 'expense' ? $faker->randomElement($suppliers)->id : null,
            ]);
        }

        if (\App\Models\MetodePembayaran::count() == 0) {
            MetodePembayaran::create([
                'name' => 'Tunai',
                'type' => 'cash',
                'is_active' => true,
            ]);
            MetodePembayaran::create([
                'name' => 'Non Tunai',
                'type' => 'qris',
                'is_active' => true,
            ]);
            MetodePembayaran::create([
                'name' => 'Transfer Bank',
                'type' => 'transfer',
                'is_active' => true,
            ]);
            MetodePembayaran::create([
                'name' => 'E-Wallet',
                'type' => 'digital',
                'is_active' => true,
            ]);
        }

        // 10. PurchaseOrders
        for ($i = 1; $i <= 200; $i++) {
            $item = $faker->randomElement($items);
            $supplier = $faker->randomElement($suppliers);
            $quantity = $faker->numberBetween(50, 500);
            $totalAmount = $item->cost_price * $quantity;

            PesananPembelian::create([
                'po_number' => 'PO-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'supplier_id' => $supplier->id,
                'item_id' => $item->id,
                'quantity' => $quantity,
                'order_date' => $faker->dateTimeBetween('-1 month', 'now'),
                'status' => $faker->randomElement(['Pending', 'Approved', 'Received', 'Cancelled']),
                'total_amount' => $totalAmount,
            ]);
        }

        // 11. Invoices
        for ($i = 1; $i <= 200; $i++) {
            $subtotal = $faker->randomFloat(2, 100000, 5000000);
            $tax = $subtotal * 0.11;
            $total = $subtotal + $tax;

            Faktur::create([
                'invoice_number' => 'INV-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'type' => $faker->randomElement(['Sale', 'Purchase']),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'payment_status' => $faker->randomElement(['Paid', 'Unpaid', 'Partial']),
            ]);
        }

        // 12. Debts
        for ($i = 1; $i <= 200; $i++) {
            $amount = $faker->randomFloat(2, 500000, 10000000);
            $paidAmount = $faker->randomFloat(2, 0, $amount);
            $status = $paidAmount >= $amount ? 'Paid' : ($paidAmount > 0 ? 'Partial' : 'Unpaid');

            Hutang::create([
                'type' => $faker->randomElement(['Receivable', 'Payable']),
                'subject_name' => $faker->name(),
                'amount' => $amount,
                'paid_amount' => $paidAmount,
                'due_date' => $faker->dateTimeBetween('now', '+3 months'),
                'status' => $status,
                'note' => 'Transaksi hutang piutang #' . $i,
            ]);
        }

        // 13. Journals
        $journals = [];
        for ($i = 1; $i <= 200; $i++) {
            $journals[] = Jurnal::create([
                'date' => $faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
                'description' => 'Jurnal transaksi ke-' . $i,
                'reference' => 'JRN-' . str_pad($i, 6, '0', STR_PAD_LEFT),
            ]);
        }

        // 14. JournalEntries
        $accounts = Akun::all();
        if ($accounts->count() >= 2) {
            for ($i = 1; $i <= 200; $i++) {
                $journal = $faker->randomElement($journals);
                $account1 = $faker->randomElement($accounts);
                $amount = $faker->randomFloat(2, 50000, 2000000);

                EntriJurnal::create([
                    'journal_id' => $journal->id,
                    'account_id' => $account1->id,
                    'debit' => $amount,
                    'credit' => 0,
                ]);
            }
        }
    }
}
