<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $table = 'warehouses';

    protected $fillable = ['name', 'address', 'contact_person', 'is_active'];

    public function items()
    {
        return $this->hasMany(Barang::class);
    }
}
