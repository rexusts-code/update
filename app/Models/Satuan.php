<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $table = 'units';

    protected $fillable = ['name', 'short_name'];
}
