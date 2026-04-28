<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananPembelian extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = ['po_number', 'supplier_id', 'item_id', 'quantity', 'order_date', 'status', 'total_amount'];

    public function supplier()
    {
        return $this->belongsTo(Pemasok::class);
    }

    public function item()
    {
        return $this->belongsTo(Barang::class);
    }
}
