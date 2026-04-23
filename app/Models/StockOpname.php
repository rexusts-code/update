<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $fillable = ['item_id', 'system_qty', 'physical_qty', 'variance', 'note', 'opname_date'];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
