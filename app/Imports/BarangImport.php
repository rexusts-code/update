<?php

namespace App\Imports;

use App\Models\Barang;
use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BarangImport implements ToModel, WithHeadingRow
{
    private $importedCount = 0;

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function model(array $row)
    {
        // Convert all keys to lowercase to be safe
        $data = [];
        foreach ($row as $k => $v) {
            $data[strtolower(str_replace([' ', '_', '-'], '', $k))] = $v;
        }

        // Fallback mapping if keys don't match
        $values = array_values($row);
        
        $sku = $data['sku'] ?? $data['nomorsku'] ?? $data['kodebarang'] ?? $values[0] ?? null;
        $name = $data['nama'] ?? $data['namaproduk'] ?? $data['barang'] ?? $values[1] ?? null;
        $price = $data['harga'] ?? $data['hargasatuan'] ?? $data['hargajual'] ?? $values[2] ?? 0;
        $stock = $data['stok'] ?? $data['quantity'] ?? $data['qty'] ?? $data['jumlah'] ?? $values[3] ?? 0;

        // Skip if everything is empty
        if (empty($sku) && empty($name)) return null;
        
        // If name is empty but SKU exists, use SKU as name
        if (empty($name)) $name = $sku;
        // If SKU is empty but name exists, generate SKU
        if (empty($sku)) $sku = 'ITEM-' . time() . '-' . rand(100, 999);

        $item = Barang::updateOrCreate(
            ['sku' => $sku],
            [
                'name' => $name,
                'price' => (float)str_replace(['.', ','], '', $price),
                'category' => $data['kategori'] ?? 'Imported',
            ]
        );

        $stockNum = (int)str_replace(['.', ','], '', $stock);
        $item->increment('stock', $stockNum);
        $this->importedCount++;

        // Finance
        Transaksi::create([
            'item_id' => $item->id,
            'type' => 'expense',
            'quantity' => $stockNum,
            'total_price' => (float)str_replace(['.', ','], '', $price) * $stockNum,
            'transaction_date' => now(),
            'note' => 'Impor CSV/Excel Otomatis',
        ]);

        return $item;
    }
}
