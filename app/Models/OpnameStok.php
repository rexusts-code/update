<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpnameStok extends Model
{
    protected $table = 'stock_opnames';

    protected $fillable = ['item_id', 'system_qty', 'physical_qty', 'variance', 'note', 'opname_date'];

    public function item()
    {
        return $this->belongsTo(Barang::class);
    }
}
