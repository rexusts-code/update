<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    protected $table = 'suppliers';

    protected $fillable = ['name', 'email', 'phone', 'address'];
}
