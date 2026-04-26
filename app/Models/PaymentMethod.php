<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name', 'type', 'provider', 'account_number', 'account_name', 'image_path', 'is_active'];
}
