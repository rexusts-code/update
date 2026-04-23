<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = ['name', 'address', 'contact_person', 'is_active'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
