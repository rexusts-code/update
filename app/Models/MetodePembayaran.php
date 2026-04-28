<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodePembayaran extends Model
{
    protected $table = 'payment_methods';

    protected $fillable = ['name', 'type', 'provider', 'account_number', 'account_name', 'image_path', 'is_active'];
}
