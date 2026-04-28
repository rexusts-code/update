<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BarangExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Barang::with(['warehouse', 'brand', 'unit'])->get();
    }

    public function headings(): array
    {
        return [
            'SKU',
            'Nama Barang',
            'Kategori',
            'Merek',
            'Gudang',
            'Harga Satuan',
            'Stok',
            'Satuan',
            'Min Stok',
        ];
    }

    public function map($item): array
    {
        return [
            $item->sku,
            $item->name,
            $item->category,
            $item->brand->name ?? '-',
            $item->warehouse->name ?? '-',
            $item->price,
            $item->stock,
            $item->unit->name ?? '-',
            $item->min_stock,
        ];
    }
}
