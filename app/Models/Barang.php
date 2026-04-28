<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'items';

    protected $fillable = [
        'name',
        'sku',
        'category',
        'price',
        'cost_price',
        'stock',
        'description',
        'warehouse_id',
        'brand_id',
        'unit_id',
        'min_stock',
        'image',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Gudang::class);
    }

    public function brand()
    {
        return $this->belongsTo(Merek::class);
    }

    public function unit()
    {
        return $this->belongsTo(Satuan::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaksi::class);
    }
}
