<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'item_id',
        'customer_id',
        'supplier_id',
        'type',
        'quantity',
        'total_price',
        'transaction_date',
        'note',
        'payment_method',
        'amount_received',
        'discount',
        'reference',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Barang::class);
    }

    public function customer()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Pemasok::class);
    }
}
